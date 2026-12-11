<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class GeoLocationService
{
    /**
     * @return array{country: string, region: ?string, city: string}
     */
    public static function resolve(Request $request): array
    {
        $headerCountry = $request->header('CF-IPCountry') ?? $request->header('X-Vercel-IP-Country');
        $headerCity = $request->header('CF-IPCity') ?? $request->header('X-Vercel-IP-City');
        $headerRegion = $request->header('CF-Region') ?? $request->header('X-Vercel-IP-Country-Region');

        if ($headerCountry || $headerCity) {
            return [
                'country' => $headerCountry ? urldecode($headerCountry) : 'Unknown',
                'region' => $headerRegion ? urldecode($headerRegion) : null,
                'city' => $headerCity ? urldecode($headerCity) : 'Unknown',
            ];
        }

        $ip = $request->ip();
        if (! $ip || in_array($ip, ['127.0.0.1', '::1'], true) || ! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            return [
                'country' => 'Local / Dev',
                'region' => null,
                'city' => 'Localhost',
            ];
        }

        return Cache::remember('geo_ip_' . md5($ip), now()->addHours(24), function () use ($ip) {
            try {
                $resp = Http::timeout(1.5)->get("http://ip-api.com/json/{$ip}", [
                    'fields' => 'status,country,regionName,city',
                ]);

                if ($resp->ok() && $resp->json('status') === 'success') {
                    return [
                        'country' => $resp->json('country') ?: 'Unknown',
                        'region' => $resp->json('regionName'),
                        'city' => $resp->json('city') ?: 'Unknown',
                    ];
                }
            } catch (\Throwable $e) {
                // Fail silently if offline or rate-limited
            }

            return [
                'country' => 'Unknown',
                'region' => null,
                'city' => 'Unknown',
            ];
        });
    }
}

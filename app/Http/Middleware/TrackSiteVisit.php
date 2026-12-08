<?php

namespace App\Http\Middleware;

use App\Models\Campus;
use App\Models\SiteVisit;
use App\Services\GeoLocationService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackSiteVisit
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (
            $request->isMethod('GET')
            && ! $request->is('admin*', 'api*', 'sitemap.xml', 'up')
            && ! $request->expectsJson()
            && $response->getStatusCode() < 400
        ) {
            try {
                $campusId = Campus::where('slug', 'vellore')->value('id');
                $geo = GeoLocationService::resolve($request);
                $sessionId = $request->hasSession() ? $request->session()->getId() : md5(($request->ip() ?? '0') . ($request->userAgent() ?? ''));

                SiteVisit::create([
                    'campus_id' => $campusId,
                    'session_id' => $sessionId,
                    'path' => '/' . ltrim($request->path(), '/'),
                    'ip_address' => $request->ip(),
                    'country' => $geo['country'],
                    'region' => $geo['region'],
                    'city' => $geo['city'],
                    'visited_at' => now(),
                ]);
            } catch (\Throwable $e) {
                // Never break page rendering if analytics logging fails
            }
        }

        return $response;
    }
}

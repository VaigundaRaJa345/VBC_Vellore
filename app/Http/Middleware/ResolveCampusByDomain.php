<?php

namespace App\Http\Middleware;

use App\Models\Campus;
use App\Services\CampusContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveCampusByDomain
{
    public function handle(Request $request, Closure $next): Response
    {
        CampusContext::clear();

        try {
            $campus = null;

            // Optional ?campus=<slug> preview query for testing any campus on demo URLs
            if ($slug = $request->query('campus')) {
                $campus = Campus::where('slug', $slug)->where('is_active', true)->first();
            }

            if (! $campus) {
                $host = strtolower(preg_replace('/^www\./', '', $request->getHost()));
                $campus = Campus::where('is_active', true)
                    ->whereNotNull('domain')
                    ->get()
                    ->first(function (Campus $c) use ($host) {
                        $campusHost = parse_url($c->domain, PHP_URL_HOST) ?: $c->domain;
                        $campusHost = strtolower(preg_replace('/^www\./', '', (string) $campusHost));

                        return $campusHost !== '' && $campusHost === $host;
                    });
            }

            if (! $campus) {
                $campus = Campus::where('slug', 'vellore')->first() ?? Campus::first();
            }

            CampusContext::set($campus);
        } catch (\Throwable $e) {
            // Leave fallback resolution to CampusContext::current()
        }

        return $next($request);
    }
}

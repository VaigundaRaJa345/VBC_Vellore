<?php

namespace App\Http\Middleware;

use App\Models\Campus;
use App\Services\CampusContext;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
                $campus = Campus::where('slug', $slug)->first();
            }

            if (! $campus) {
                $host = strtolower(preg_replace('/^www\./', '', $request->getHost()));
                $campus = Campus::whereNotNull('domain')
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

            // Enforce Super Admin ON/OFF switch on public pages (Super Admin can still preview)
            if (
                $campus
                && ! $campus->is_active
                && ! $request->is('admin*', 'api*', 'up')
                && ! Auth::user()?->isSuperAdmin()
            ) {
                return response()->view('pages.campus-offline', ['campus' => $campus], 503);
            }
        } catch (\Throwable $e) {
            // Leave fallback resolution to CampusContext::current()
        }

        return $next($request);
    }
}

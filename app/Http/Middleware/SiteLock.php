<?php

namespace App\Http\Middleware;

use App\Support\SiteLock as Lock;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Staat het slot aan, dan krijgt elke bezoeker de binnenkort-pagina. Beheer en ingelogd blijven altijd open. */
class SiteLock
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Lock::on() || $request->is('beheer', 'beheer/*', 'up') || $request->user()) {
            return $next($request);
        }

        return response()->view('site.locked', [], 200)->header('X-Robots-Tag', 'noindex');
    }
}

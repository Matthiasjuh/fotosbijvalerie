<?php

namespace App\Http\Middleware;

use App\Models\PageView;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Telt een bezoek aan een openbare pagina. Een fout hier mag de pagina nooit breken. */
class CountVisit
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->isMethod('GET')
            && $response->getStatusCode() === 200
            && ! $request->is('beheer', 'beheer/*', 'up', 'storage/*')
            && ! $request->user()
            && ! in_array(strtolower((string) $request->header('Purpose', $request->header('Sec-Purpose', ''))), ['prefetch', 'preview'], true)
            && ! PageView::isBot($request->userAgent())) {
            try {
                PageView::record($request);
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return $response;
    }
}

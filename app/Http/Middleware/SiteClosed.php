<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * This product is discontinued. While config('closure.closed') is on, every address answers 410 Gone with the closure notice
 * (JSON for API callers), so nobody can sign in, register or reset a password. Only the health check still answers.
 * No data is touched; switching SITE_CLOSED off brings the site back as it was.
 */
class SiteClosed
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! config('closure.closed') || $request->is('up')) {
            return $next($request);
        }

        $headers = ['X-Robots-Tag' => 'noindex, nofollow', 'Cache-Control' => 'no-store'];

        if ($request->is('api/*') || $request->expectsJson()) {
            return response()->json(['error' => 'closed', 'message' => config('app.name').' has closed.'], 410, $headers);
        }

        return response()->view('closed', [], 410, $headers);
    }
}

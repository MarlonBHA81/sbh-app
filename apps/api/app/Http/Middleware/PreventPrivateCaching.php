<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * API responses are per-user (session cookie / bearer token) and per-profile
 * (X-Profile-Id). Forbid any shared or browser cache from storing them, and
 * declare what they vary on, so a service worker, browser or CDN can never
 * replay one user's response to another (audit CB-1).
 *
 * A route that deliberately sets `Cache-Control: public` keeps its own policy.
 */
class PreventPrivateCaching
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $response->headers->hasCacheControlDirective('public')) {
            $response->headers->set('Cache-Control', 'private, no-store, max-age=0');
        }

        $response->setVary(['Cookie', 'Authorization', 'X-Profile-Id'], replace: false);

        return $response;
    }
}

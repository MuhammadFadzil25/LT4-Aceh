<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class KunciPratinjauMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $expected = (string) config('app.preview_password', '');

        if ($expected === '') {
            return $next($request);
        }

        if ($request->routeIs('pratinjau.*') || $request->is('akses-pratinjau') || $request->is('up')) {
            return $next($request);
        }

        $expectedHash = hash('sha256', $expected);
        $sessionHash = (string) $request->session()->get('lt4_preview_access_hash', '');

        if ($sessionHash !== '' && hash_equals($expectedHash, $sessionHash)) {
            return $next($request);
        }

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => false,
                'message' => 'Akses pratinjau memerlukan kata sandi.',
                'data' => null,
                'errors' => null,
            ], 403);
        }

        if ($request->isMethod('GET')) {
            $request->session()->put('url.intended', $request->fullUrl());
        }

        return redirect()->route('pratinjau.form');
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsurePasswordChanged
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if ($user && ! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Akun Anda sedang dinonaktifkan oleh Koordinator Kwarda / Admin IT.',
            ]);
        }

        if ($user && $user->must_change_password) {
            if (! $request->routeIs('profile.*', 'logout')) {
                return redirect()
                    ->route('profile.edit', ['tab' => 'sandi'])
                    ->with('error', 'Demi keamanan, Anda wajib mengganti kata sandi sementara sebelum mengakses dashboard.');
            }
        }

        return $next($request);
    }
}

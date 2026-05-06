<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class TwoFactorMiddleware
{
    /**
     * Handle an incoming request.
     * Ensures users who have 2FA enabled have verified their OTP for the current session.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if ($user && $user->two_factor_enabled && !$request->session()->has('2fa_verified')) {
            // Exclude the 2FA challenge routes to avoid infinite redirection
            if (!$request->is('2fa/*') && !$request->is('logout')) {
                return redirect()->route('2fa.challenge');
            }
        }

        return $next($request);
    }
}

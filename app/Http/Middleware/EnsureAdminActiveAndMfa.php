<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminActiveAndMfa
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if ($user === null) {
            return redirect()->route('admin.login');
        }

        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')->withErrors([
                'email' => 'This administrative account is suspended.',
            ]);
        }

        if ($user->mfa_enabled && $request->session()->get('admin_mfa_verified_user_id') !== $user->id) {
            if (! $request->routeIs('admin.mfa.*') && ! $request->routeIs('admin.logout')) {
                return redirect()->route('admin.mfa.challenge');
            }
        }

        return $next($request);
    }
}

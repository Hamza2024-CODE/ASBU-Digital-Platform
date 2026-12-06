<?php

namespace App\Http\Middleware;

use App\Domain\Shared\Support\LocaleRegistry;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $routeLocale = $request->route('locale');

        if (is_string($routeLocale)) {
            if (! LocaleRegistry::isSupported($routeLocale)) {
                abort(404);
            }
            App::setLocale($routeLocale);
            if ($request->hasSession()) {
                $request->session()->put('locale', $routeLocale);
            }
        } else {
            $sessionLocale = $request->hasSession() ? $request->session()->get('locale') : null;
            App::setLocale(LocaleRegistry::normalize(is_string($sessionLocale) ? $sessionLocale : null));
        }

        return $next($request);
    }
}

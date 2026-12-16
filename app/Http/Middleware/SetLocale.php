<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $supportedLocales = array_keys(config('site.languages'));
        $requestedLocale = $request->query('lang');

        if (is_string($requestedLocale) && in_array($requestedLocale, $supportedLocales, true)) {
            App::setLocale($requestedLocale);

            return redirect('/')
                ->withCookie(cookie('site_locale', $requestedLocale, 60 * 24 * 365));
        }

        $cookieLocale = $request->cookie('site_locale');
        $locale = is_string($cookieLocale) && in_array($cookieLocale, $supportedLocales, true)
            ? $cookieLocale
            : ($request->getPreferredLanguage($supportedLocales) ?? config('site.default_locale'));

        App::setLocale($locale);

        return $next($request);
    }
}

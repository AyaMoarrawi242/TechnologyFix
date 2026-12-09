<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Melbedran\Multira\Facades\Multira;
use Symfony\Component\HttpFoundation\Response;

class ApplyMultiraSessionLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Multira::shouldIgnoreUrl($request->getPathInfo())) {
            return $next($request);
        }

        $locale = $request->session()->get(Multira::sessionKey());

        if (is_string($locale) && Multira::checkLocaleInSupportedLocales($locale)) {
            Multira::setLocale($locale);
        }

        return $next($request);
    }
}

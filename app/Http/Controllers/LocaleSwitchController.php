<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Melbedran\Multira\Facades\Multira;

class LocaleSwitchController extends Controller
{
    public function __invoke(string $locale): RedirectResponse
    {
        if (! Multira::checkLocaleInSupportedLocales($locale)) {
            abort(404);
        }

        session([Multira::sessionKey() => $locale]);
        Multira::setLocale($locale);

        $previous = url()->previous();
        $path = parse_url($previous, PHP_URL_PATH);

        if (is_string($path) && Multira::shouldIgnoreUrl($path)) {
            return redirect()->to(Multira::getNonLocalizedURL($previous));
        }

        return redirect()->to(Multira::getLocalizedURL($locale, $previous ?: '/'));
    }
}
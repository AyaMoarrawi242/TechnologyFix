<?php

namespace App\Providers;

use App\Models\Admin;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Melbedran\Multira\Facades\Multira;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Admin panel is full-access; staff (web User) uses roles/abilities.
        Gate::before(function ($user, $ability) {
            if ($user instanceof Admin) {
                return true;
            }

            return null;
        });

        View::prependNamespace('multira', resource_path('views/vendor/multira'));

        if ($this->app->runningInConsole()) {
            return;
        }

        $segment = request()->segment(1);
        $localeFromUrl = is_string($segment)
            ? Multira::getInversedLocaleFromMapping($segment)
            : null;

        if ($localeFromUrl && Multira::checkLocaleInSupportedLocales($localeFromUrl)) {
            Multira::setLocale($localeFromUrl);

            return;
        }

        // $sessionLocale = session(Multira::sessionKey());

        // if (is_string($sessionLocale) && Multira::checkLocaleInSupportedLocales($sessionLocale)) {
        //     Multira::setLocale($sessionLocale);
        // }
    }
}

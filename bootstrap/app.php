<?php

use App\Http\Middleware\ApplyMultiraSessionLocale;
use App\Http\Middleware\PreventDuplicateSubmission;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectGuestsTo(fn() => route('login'));

        $middleware->redirectUsersTo(function (Request $request) {
            if (Auth::guard('admin')->check()) {
                return route('admin.dashboard');
            }

            if (Auth::guard('web')->check()) {
                return route('user.dashboard');
            }

            return route('home');
        });

        // Route middleware used as canAbility:ability.code (Blade directive is separate).
        $middleware->alias([
            'canAbility' => \Illuminate\Auth\Middleware\Authorize::class,
        ]);

        $middleware->web(append: [
            ApplyMultiraSessionLocale::class,
            PreventDuplicateSubmission::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

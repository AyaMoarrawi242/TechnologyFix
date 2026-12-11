<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class PreventDuplicateSubmission
{
    public function handle(Request $request, Closure $next): Response
    {
        $route = $request->route()?->getName();

        if (!in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true)
            || !is_string($route)
            || !preg_match('/^(admin|user)\..+\.(store|update|destroy)$/', $route)
            || $route === 'user.login.store'
            || !$request->hasSession()) {
            return $next($request);
        }

        $guard = str_starts_with($route, 'admin.') ? 'admin' : 'web';
        $user = auth($guard)->user();

        if (!$user) {
            return $next($request);
        }

        // نخزن بصمة الطلب فقط، وليس محتواه (قد يحتوي على كلمة مرور).
        $data = $request->input();
        unset($data['_token'], $data['_method']);

        if ($request->allFiles()) {
            return $next($request);
        }
        // Fingerprint by user + route + payload (not session id — it can change between posts).
        $key = 'tf-submit:' . hash_hmac('sha256', serialize([
            $guard,
            $user->getAuthIdentifier(),
            $route,
            $request->method(),
            $data,
        ]), (string) config('app.key'));

        // Use the app cache store (database in prod, array in tests via phpunit.xml).
        $cache = Cache::store();
        $lock = $cache->lock($key . ':lock', 120);

        if (!$lock->get()) {
            abort(409, __('website.common.submission_in_progress'));
        }

        try {
            $location = $cache->get($key);

            if (is_string($location)) {
                return redirect()->to($location);
            }

            $response = $next($request);

            // Remember successful redirects so an identical retry is treated as already done.
            // Skip when validation/errors exist so the user can fix and resubmit.
            if ($response->isRedirection()
                && $response->headers->has('Location')
                && ! $request->session()->has('errors')) {
                $cache->put($key, $response->headers->get('Location'), 30);
            }

            return $response;
        } finally {
            $lock->release();
        }
    }
}

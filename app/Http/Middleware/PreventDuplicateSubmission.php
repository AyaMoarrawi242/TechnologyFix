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
        $key = 'tf-submit:' . hash_hmac('sha256', serialize([
            $request->session()->getId(),
            $guard,
            $user->getAuthIdentifier(),
            $route,
            $request->method(),
            $request->path(),
            $data,
        ]), (string) config('app.key'));

        // أقفال مشتركة بين الطلبات باستخدام جدول cache_locks الموجود.
        $cache = Cache::store('database');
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

            // لا نمنع إعادة الإرسال عند حدوث أخطاء التحقق أو فشل العملية.
            if ($response->isRedirection()
                && $response->headers->has('Location')
                && $request->session()->has('success')
                && !$request->session()->has('errors')) {
                $cache->put($key, $response->headers->get('Location'), 30);
            }

            return $response;
        } finally {
            $lock->release();
        }
    }
}

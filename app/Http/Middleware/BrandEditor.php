<?php

namespace App\Http\Middleware;

use App\Support\AccessActor;
use App\Support\BrandActor;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BrandEditor
{
    public function handle(Request $request, Closure $next): Response
    {
        if (AccessActor::current()) {
            if (AccessActor::canBrand('edit')) {
                return $next($request);
            }

            $message = 'سطح دسترسی شما اجازه‌ی ویرایش سیاست برند را نمی‌دهد.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 403);
            }

            return redirect()
                ->route('brand-policies.index')
                ->with('error', $message);
        }

        if (!BrandActor::canEdit()) {
            $message = 'دسترسی ویرایش ندارید. این صفحه برای نقش‌های مدیر و برنامه‌نویس قابل ویرایش است.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 403);
            }

            return redirect()
                ->route('brand-policies.index')
                ->with('error', $message);
        }

        return $next($request);
    }
}

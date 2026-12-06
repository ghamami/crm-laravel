<?php

namespace App\Http\Middleware;

use App\Support\AccessActor;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AccessOwner
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!AccessActor::canManage()) {
            $message = 'فقط صاحب‌کار می‌تواند کارشناسان و سطوح دسترسی را تغییر دهد.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 403);
            }

            return redirect()
                ->route('access-levels.index')
                ->with('error', $message);
        }

        return $next($request);
    }
}

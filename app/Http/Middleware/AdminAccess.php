<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $pass = (string) env('ADMIN_PASS', '');
        if ($pass === '') {
            return $next($request);
        }

        $user = (string) env('ADMIN_USER', 'admin');
        if ($request->getUser() !== $user || ! hash_equals($pass, (string) $request->getPassword())) {
            return response('ورود به پنل مدیریت نیازمند احراز هویت است.', 401, [
                'WWW-Authenticate' => 'Basic realm="CRM Admin Panel"',
            ]);
        }

        return $next($request);
    }
}

<?php

namespace App\Http\Controllers;

use App\Support\AccessActor;
use App\Support\AccessCatalog;
use App\Support\Jalali;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccessControlController extends Controller
{
    public function index(): View
    {
        return view('access-levels.index', [
            'canManage' => AccessActor::canManage(),
            'actor' => AccessActor::ensure(),
            'today' => Jalali::today(),
            'catalog' => AccessCatalog::groups(),
            'catalogStats' => AccessCatalog::stats(),
            'roles' => config('access_control.roles', []),
            'loginUrl' => route('access-levels.login'),
            'logoutUrl' => route('access-levels.logout'),
        ]);
    }

    public function loginForm(): View|RedirectResponse
    {
        if (AccessActor::current()) {
            return redirect()->route('access-levels.index');
        }

        return view('access-levels.login', [
            'roles' => config('access_control.roles', []),
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => 'required|string|max:60',
            'password' => 'required|string|max:120',
        ], [
            'username.required' => 'نام کاربری را وارد کنید.',
            'password.required' => 'رمز عبور را وارد کنید.',
        ]);

        $expert = AccessActor::login($credentials['username'], $credentials['password']);

        if ($expert === null) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'نام کاربری یا رمز عبور درست نیست، یا حساب غیرفعال است.']);
        }

        $request->session()->regenerate();

        return redirect()
            ->intended(route('access-levels.index'))
            ->with('success', 'خوش آمدید، '.$expert->name.'.');
    }

    public function logout(Request $request): RedirectResponse
    {
        AccessActor::forget();
        $request->session()->regenerateToken();

        return redirect()
            ->route('access-levels.index')
            ->with('success', 'از حساب خارج شدید.');
    }
}

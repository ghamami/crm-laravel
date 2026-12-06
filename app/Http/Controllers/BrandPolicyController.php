<?php

namespace App\Http\Controllers;

use App\Models\BrandOccasion;
use App\Support\AccessActor;
use App\Support\BrandActor;
use App\Support\Jalali;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BrandPolicyController extends Controller
{
    public function index(): View|RedirectResponse
    {
        if (AccessActor::current() && !AccessActor::canBrand('view')) {
            return redirect()
                ->route('access-levels.index')
                ->with('error', 'سطح دسترسی شما اجازه‌ی مشاهده‌ی سیاست برند را نمی‌دهد.');
        }

        BrandOccasion::expireStale();

        $context = AccessActor::brandContext();
        $usingAccessActor = AccessActor::current() !== null;

        return view('brand-policies.index', [
            'canEdit' => $context['canEdit'],
            'abilities' => $context['abilities'],
            'actor' => $context['actor'],
            'today' => Jalali::today(),
            'roleLabels' => config('brand_policy.role_labels'),
            'loginUrl' => $usingAccessActor ? route('access-levels.login') : route('brand-policies.login'),
            'logoutUrl' => $usingAccessActor ? route('access-levels.logout') : route('brand-policies.logout'),
        ]);
    }

    public function loginForm(): View|RedirectResponse
    {
        if (BrandActor::current() || AccessActor::current()) {
            return redirect()->route('brand-policies.index');
        }

        return view('brand-policies.login', [
            'roleLabels' => config('brand_policy.role_labels'),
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

        $actor = BrandActor::login($credentials['username'], $credentials['password']);

        if ($actor === null) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'نام کاربری یا رمز عبور درست نیست.']);
        }

        $request->session()->regenerate();
        BrandActor::store($actor);

        return redirect()
            ->intended(route('brand-policies.index'))
            ->with('success', 'خوش آمدید، '.$actor['name'].'.');
    }

    public function logout(Request $request): RedirectResponse
    {
        BrandActor::forget();
        $request->session()->regenerateToken();

        return redirect()
            ->route('brand-policies.index')
            ->with('success', 'از حساب خارج شدید.');
    }
}

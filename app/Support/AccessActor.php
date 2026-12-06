<?php

namespace App\Support;

use App\Models\Expert;
use Illuminate\Support\Facades\Session;

class AccessActor
{
    private const SESSION_KEY = 'access_actor';

    public static function login(string $username, string $password): ?Expert
    {
        $expert = Expert::with('accessLevel')->where('username', $username)->first();

        if (!$expert || !$expert->is_active || !$expert->verifyPassword($password)) {
            return null;
        }

        if ($expert->role !== 'owner') {
            $level = $expert->accessLevel;

            if (!$level || !$level->is_active) {
                return null;
            }
        }

        $expert->forceFill(['last_login_at' => now()])->save();
        self::store($expert);

        return $expert;
    }

    public static function store(Expert $expert): void
    {
        Session::put(self::SESSION_KEY, [
            'id' => $expert->id,
            'username' => $expert->username,
            'name' => $expert->name,
            'role' => $expert->role,
            'roleLabel' => config('access_control.roles.'.$expert->role, $expert->role),
        ]);
    }

    public static function current(): ?array
    {
        $actor = Session::get(self::SESSION_KEY);

        return is_array($actor) && isset($actor['id']) ? $actor : null;
    }

    public static function expert(): ?Expert
    {
        $actor = self::current();

        if (!$actor) {
            return null;
        }

        $expert = Expert::with('accessLevel')->find($actor['id']);

        if (!$expert || !$expert->is_active) {
            self::forget();

            return null;
        }

        if ($expert->role !== 'owner' && (!$expert->accessLevel || !$expert->accessLevel->is_active)) {
            self::forget();

            return null;
        }

        return $expert;
    }

    public static function forget(): void
    {
        Session::forget(self::SESSION_KEY);
    }

    public static function ensure(): array
    {
        $expert = self::expert();

        if (!$expert) {
            return [
                'id' => null,
                'username' => null,
                'name' => 'مهمان',
                'role' => 'guest',
                'roleLabel' => 'مهمان',
            ];
        }

        return [
            'id' => $expert->id,
            'username' => $expert->username,
            'name' => $expert->name,
            'role' => $expert->role,
            'roleLabel' => config('access_control.roles.'.$expert->role, $expert->role),
            'accessLevelId' => $expert->access_level_id,
            'accessLevelName' => $expert->accessLevel?->name,
        ];
    }

    public static function isOwner(): bool
    {
        return self::expert()?->role === 'owner';
    }

    public static function canManage(): bool
    {
        return self::isOwner();
    }

    public static function permissions(): array
    {
        $expert = self::expert();

        if (!$expert) {
            return [];
        }

        if ($expert->role === 'owner') {
            return AccessCatalog::allPermissions();
        }

        return AccessCatalog::normalize($expert->accessLevel?->permissions ?? []);
    }

    public static function abilities(string $module): array
    {
        return (array) (self::permissions()[$module] ?? []);
    }

    public static function can(string $module, string $action): bool
    {
        return in_array($action, self::abilities($module), true);
    }

    /**
     * دسترسی‌های موثر روی صفحه‌ی سیاست برند:
     * اگر کاربرِ این ماژول لاگین کرده باشد از سطح دسترسی او، وگرنه از نقش سبک قبلی.
     */
    public static function brandAbilities(): array
    {
        $access = self::current();

        if ($access) {
            return self::abilities('brand-policy');
        }

        $legacy = BrandActor::ensure();
        $permissions = config('access_control.legacy_brand_permissions.'.$legacy['role'], []);

        return (array) ($permissions['brand-policy'] ?? ['view']);
    }

    public static function canBrand(string $action): bool
    {
        return in_array($action, self::brandAbilities(), true);
    }

    /**
     * بازیگرِ نمایشی و دسترسی‌های صفحه‌ی سیاست برند برای Blade/API.
     */
    public static function brandContext(): array
    {
        $abilities = self::brandAbilities();

        if (self::current()) {
            $actor = self::ensure();
        } else {
            $actor = BrandActor::ensure();
        }

        return [
            'actor' => $actor,
            'canEdit' => in_array('edit', $abilities, true),
            'abilities' => [
                'view' => in_array('view', $abilities, true),
                'edit' => in_array('edit', $abilities, true),
                'bulk' => in_array('bulk', $abilities, true),
                'copy' => in_array('copy', $abilities, true),
                'revert' => in_array('revert', $abilities, true),
            ],
        ];
    }
}

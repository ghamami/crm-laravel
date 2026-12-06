<?php

namespace App\Support;

class BrandActor
{
    private const SESSION_KEY = 'brand_actor';

    public static function login(string $username, string $password): ?array
    {
        $user = config('brand_policy.users.'.$username);

        if (!is_array($user) || !isset($user['password'])) {
            return null;
        }

        if (!hash_equals((string) $user['password'], $password)) {
            return null;
        }

        $role = $user['role'] ?? 'karshenas';

        return [
            'username' => $username,
            'name' => $user['name'] ?? $username,
            'role' => $role,
            'roleLabel' => config('brand_policy.role_labels.'.$role, $role),
        ];
    }

    public static function current(): ?array
    {
        $actor = session(self::SESSION_KEY);

        return is_array($actor) && isset($actor['role']) ? $actor : null;
    }

    public static function ensure(): array
    {
        return self::current() ?? [
            'username' => null,
            'name' => 'مهمان',
            'role' => 'karshenas',
            'roleLabel' => 'کارشناس (مهمان)',
        ];
    }

    public static function canEdit(?array $actor = null): bool
    {
        $actor ??= self::current();

        return is_array($actor)
            && in_array($actor['role'] ?? null, config('brand_policy.editors', []), true);
    }

    public static function store(array $actor): void
    {
        session([self::SESSION_KEY => $actor]);
    }

    public static function forget(): void
    {
        session()->forget(self::SESSION_KEY);
    }
}

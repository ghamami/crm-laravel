<?php

namespace App\Support;

use App\Models\AccessAction;
use App\Models\AccessGroup;
use App\Models\AccessLevel;
use App\Models\AccessModule;
use Illuminate\Support\Facades\Schema;
use Throwable;

class AccessCatalog
{
    private static ?array $groupsCache = null;

    /**
     * گروه‌ها و ماژول‌های قابل تخصیص در این CRM.
     * منبع اصلی دیتابیس است و اگر جدول‌ها هنوز ساخته نشده باشند، از config خوانده می‌شود.
     */
    public static function groups(): array
    {
        if (self::$groupsCache !== null) {
            return self::$groupsCache;
        }

        try {
            if (
                Schema::hasTable('access_groups')
                && Schema::hasTable('access_modules')
                && Schema::hasTable('access_actions')
            ) {
                $groups = AccessGroup::with(['modules.actions'])
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get();

                return self::$groupsCache = $groups->map(function (AccessGroup $group) {
                    return [
                        'id' => $group->id,
                        'key' => $group->key,
                        'label' => $group->label,
                        'icon' => $group->icon,
                        'description' => $group->description,
                        'modules' => $group->modules->map(function (AccessModule $module) {
                            $actions = $module->actions;

                            return [
                                'id' => $module->id,
                                'key' => $module->key,
                                'label' => $module->label,
                                'description' => $module->description,
                                'owner_only' => (bool) $module->owner_only,
                                'group_id' => $module->access_group_id,
                                'actions' => $actions->pluck('label', 'key')->all(),
                                'action_items' => $actions->map(fn (AccessAction $action) => [
                                    'id' => $action->id,
                                    'key' => $action->key,
                                    'label' => $action->label,
                                ])->values()->all(),
                            ];
                        })->values()->all(),
                    ];
                })->all();
            }
        } catch (Throwable) {
            // در زمان مایگریشن یا نبود دیتابیس، ساختار پیش‌فرض config استفاده می‌شود.
        }

        return self::$groupsCache = config('access_control.groups', []);
    }

    public static function flush(): void
    {
        self::$groupsCache = null;
    }

    public static function modules(): array
    {
        $modules = [];

        foreach (self::groups() as $group) {
            foreach (($group['modules'] ?? []) as $module) {
                $module['group_key'] = $group['key'] ?? null;
                $module['group_label'] = $group['label'] ?? null;
                $modules[$module['key']] = $module;
            }
        }

        return $modules;
    }

    public static function module(string $key): ?array
    {
        return self::modules()[$key] ?? null;
    }

    public static function moduleLabel(string $key): string
    {
        return self::module($key)['label'] ?? $key;
    }

    public static function actionLabel(string $moduleKey, string $action): string
    {
        return self::module($moduleKey)['actions'][$action] ?? $action;
    }

    /**
     * همه‌ی ماژول‌ها/اکشن‌هایی که صاحب‌کار دارد (شامل ماژول‌های owner-only).
     */
    public static function allPermissions(): array
    {
        $permissions = [];

        foreach (self::modules() as $key => $module) {
            $permissions[$key] = array_keys($module['actions'] ?? []);
        }

        return $permissions;
    }

    /**
     * فقط ماژول‌هایی که قابل تخصیص به کارشناس هستند.
     */
    public static function assignablePermissions(): array
    {
        $permissions = [];

        foreach (self::modules() as $key => $module) {
            if (!empty($module['owner_only'])) {
                continue;
            }

            $permissions[$key] = array_keys($module['actions'] ?? []);
        }

        return $permissions;
    }

    /**
     * ورودی کاربر را به فرمت امن {module: [actions]} تبدیل می‌کند.
     */
    public static function normalize(mixed $input): array
    {
        if (!is_array($input)) {
            return [];
        }

        $assignable = self::assignablePermissions();
        $normalized = [];

        foreach ($input as $moduleKey => $actions) {
            if (!isset($assignable[$moduleKey]) || !is_array($actions)) {
                continue;
            }

            $valid = array_values(array_unique(array_intersect(
                array_map('strval', $actions),
                $assignable[$moduleKey]
            )));

            if ($valid !== []) {
                $normalized[$moduleKey] = $valid;
            }
        }

        return $normalized;
    }

    public static function count(array $permissions): int
    {
        $count = 0;

        foreach ($permissions as $actions) {
            $count += is_array($actions) ? count($actions) : 0;
        }

        return $count;
    }

    public static function actionsLabel(string $moduleKey, array $actions): string
    {
        $labels = [];

        foreach ($actions as $action) {
            $labels[] = self::actionLabel($moduleKey, (string) $action);
        }

        return $labels === [] ? '—' : implode('، ', $labels);
    }

    /**
     * خلاصه‌ی قابل‌نمایش از تفاوت دو سطح دسترسی برای مودال تأیید و لاگ.
     */
    public static function diffPermissions(array $before, array $after): array
    {
        $before = self::normalize($before);
        $after = self::normalize($after);
        $changes = [];

        $countBefore = self::count($before);
        $countAfter = self::count($after);

        if ($countBefore !== $countAfter || $before != $after) {
            $changes[] = [
                'field' => 'permission_count',
                'label' => 'تعداد دسترسی‌های فعال',
                'before' => self::faNum($countBefore).' مورد',
                'after' => self::faNum($countAfter).' مورد',
            ];
        }

        foreach (self::assignablePermissions() as $moduleKey => $allActions) {
            $beforeActions = array_values(array_intersect($allActions, (array) ($before[$moduleKey] ?? [])));
            $afterActions = array_values(array_intersect($allActions, (array) ($after[$moduleKey] ?? [])));
            sort($beforeActions);
            sort($afterActions);

            if ($beforeActions === $afterActions) {
                continue;
            }

            $changes[] = [
                'field' => 'permission.'.$moduleKey,
                'label' => self::moduleLabel($moduleKey),
                'before' => self::actionsLabel($moduleKey, $beforeActions),
                'after' => self::actionsLabel($moduleKey, $afterActions),
            ];
        }

        return $changes;
    }

    /**
     * نام سطح‌هایی که از این ماژول استفاده کرده‌اند.
     */
    public static function moduleUsage(string $moduleKey): array
    {
        return AccessLevel::query()
            ->get()
            ->filter(function (AccessLevel $level) use ($moduleKey) {
                $permissions = is_array($level->permissions) ? $level->permissions : [];

                return array_key_exists($moduleKey, $permissions);
            })
            ->pluck('name')
            ->values()
            ->all();
    }

    /**
     * نام سطح‌هایی که این اکشن را برای ماژول مشخص دارند.
     */
    public static function actionUsage(string $moduleKey, string $actionKey): array
    {
        return AccessLevel::query()
            ->get()
            ->filter(function (AccessLevel $level) use ($moduleKey, $actionKey) {
                $permissions = is_array($level->permissions) ? $level->permissions : [];
                $actions = (array) ($permissions[$moduleKey] ?? []);

                return in_array($actionKey, $actions, true);
            })
            ->pluck('name')
            ->values()
            ->all();
    }

    public static function stats(): array
    {
        $groups = self::groups();
        $modules = 0;
        $actions = 0;

        foreach ($groups as $group) {
            foreach (($group['modules'] ?? []) as $module) {
                $modules++;
                $actions += count($module['actions'] ?? []);
            }
        }

        return [
            'groups' => count($groups),
            'modules' => $modules,
            'actions' => $actions,
        ];
    }

    public static function faNum(mixed $value): string
    {
        return strtr((string) $value, [
            '0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴',
            '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹',
        ]);
    }
}

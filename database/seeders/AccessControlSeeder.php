<?php

namespace Database\Seeders;

use App\Models\AccessAction;
use App\Models\AccessGroup;
use App\Models\AccessLevel;
use App\Models\AccessLog;
use App\Models\AccessModule;
use App\Models\Expert;
use App\Support\AccessCatalog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AccessControlSeeder extends Seeder
{
    public function run(): void
    {
        $system = ['id' => null, 'name' => 'سیستم', 'role' => 'system'];

        $this->seedCatalog();
        AccessCatalog::flush();

        $levels = $this->seedLevels($system);
        $this->seedOwner($system);
        $this->seedExperts($system, $levels);
    }

    /**
     * انتقال ساختار پیش‌فرض config به جدول‌های قابل مدیریت.
     */
    private function seedCatalog(): void
    {
        foreach (config('access_control.groups', []) as $groupIndex => $groupDefinition) {
            $group = AccessGroup::firstOrCreate(
                ['key' => $groupDefinition['key']],
                [
                    'label' => $groupDefinition['label'],
                    'icon' => $groupDefinition['icon'] ?? null,
                    'description' => $groupDefinition['description'] ?? null,
                    'sort_order' => $groupIndex,
                ]
            );

            foreach (($groupDefinition['modules'] ?? []) as $moduleIndex => $moduleDefinition) {
                $module = AccessModule::firstOrCreate(
                    ['key' => $moduleDefinition['key']],
                    [
                        'access_group_id' => $group->id,
                        'label' => $moduleDefinition['label'],
                        'description' => $moduleDefinition['description'] ?? null,
                        'owner_only' => (bool) ($moduleDefinition['owner_only'] ?? false),
                        'sort_order' => $moduleIndex,
                    ]
                );

                $actionIndex = 0;

                foreach (($moduleDefinition['actions'] ?? []) as $actionKey => $actionLabel) {
                    AccessAction::firstOrCreate(
                        [
                            'access_module_id' => $module->id,
                            'key' => $actionKey,
                        ],
                        [
                            'label' => $actionLabel,
                            'sort_order' => $actionIndex,
                        ]
                    );

                    $actionIndex++;
                }
            }
        }
    }

    private function seedLevels(array $system): array
    {
        $definitions = [
            'مدیریت کامل فروش' => [
                'description' => 'دسترسی کامل به فروش، برندها و پیگیری پروژه',
                'permissions' => [
                    'brand-policy' => ['view', 'edit', 'bulk', 'copy', 'revert'],
                    'tasks' => ['view', 'create', 'edit'],
                    'ideas' => ['view', 'create'],
                    'reports' => ['view', 'print'],
                    'customer-issues' => ['view', 'create', 'edit'],
                ],
            ],
            'مدیر فروش' => [
                'description' => 'مدیریت سیاست برند و وظایف تیم فروش',
                'permissions' => [
                    'brand-policy' => ['view', 'edit', 'bulk', 'copy', 'revert'],
                    'tasks' => ['view', 'create', 'edit'],
                    'ideas' => ['view', 'create', 'edit'],
                    'reports' => ['view'],
                    'customer-issues' => ['view', 'create', 'edit'],
                ],
            ],
            'کارشناس فروش' => [
                'description' => 'مشاهده سیاست برند و ثبت وظایف و مشکلات مشتریان',
                'permissions' => [
                    'brand-policy' => ['view'],
                    'tasks' => ['view'],
                    'ideas' => ['view', 'create'],
                    'reports' => ['view'],
                    'customer-issues' => ['view', 'create'],
                ],
            ],
            'مشاهده‌گر' => [
                'description' => 'فقط مشاهده گزارش‌ها و اطلاعات پایه',
                'permissions' => [
                    'brand-policy' => ['view'],
                    'tasks' => ['view'],
                    'reports' => ['view'],
                    'customer-issues' => ['view'],
                ],
            ],
        ];

        $levels = [];

        foreach ($definitions as $name => $definition) {
            $permissions = AccessCatalog::normalize($definition['permissions']);

            $level = AccessLevel::firstOrCreate(
                ['name' => $name],
                [
                    'description' => $definition['description'],
                    'permissions' => $permissions,
                    'is_active' => true,
                    'created_by' => 'seed',
                ]
            );

            if ($level->wasRecentlyCreated) {
                $snapshot = $this->levelSnapshot($level);

                AccessLog::record(
                    $system,
                    'seed',
                    'level',
                    $level->id,
                    $level->name,
                    null,
                    $snapshot,
                    [[
                        'field' => 'seed',
                        'label' => 'سطح دسترسی',
                        'before' => '—',
                        'after' => $level->name.' ('.AccessCatalog::faNum(AccessCatalog::count($permissions)).' دسترسی)',
                    ]],
                    'ایجاد سطح دسترسی نمونه'
                );
            }

            $levels[$name] = $level;
        }

        return $levels;
    }

    private function seedOwner(array $system): void
    {
        if (Expert::where('role', 'owner')->exists()) {
            return;
        }

        $demo = config('access_control.demo.owner', [
            'username' => 'sahebkar',
            'password' => 'sahebkar123',
        ]);

        $owner = Expert::create([
            'name' => 'صاحب‌کار اصلی',
            'mobile' => '09120000001',
            'username' => $demo['username'],
            'password' => Hash::make($demo['password']),
            'position' => 'مدیرعامل',
            'role' => 'owner',
            'access_level_id' => null,
            'is_active' => true,
        ]);

        $snapshot = $this->expertSnapshot($owner);

        AccessLog::record(
            $system,
            'seed',
            'expert',
            $owner->id,
            $owner->name,
            null,
            $snapshot,
            [[
                'field' => 'seed',
                'label' => 'کارشناس',
                'before' => '—',
                'after' => $owner->name.' (صاحب‌کار)',
            ]],
            'ایجاد حساب صاحب‌کار'
        );
    }

    private function seedExperts(array $system, array $levels): void
    {
        $demoExperts = config('access_control.demo.experts', []);
        $password = $demoExperts[0]['password'] ?? 'karshenas123';

        $definitions = [
            [
                'username' => $demoExperts[0]['username'] ?? 'karshenas1',
                'name' => 'سارا احمدی',
                'mobile' => '09121234567',
                'position' => 'کارشناس ارشد فروش',
                'level' => 'مدیر فروش',
            ],
            [
                'username' => $demoExperts[1]['username'] ?? 'karshenas2',
                'name' => 'رضا کریمی',
                'mobile' => '09351234567',
                'position' => 'کارشناس فروش',
                'level' => 'کارشناس فروش',
            ],
            [
                'username' => $demoExperts[2]['username'] ?? 'karshenas3',
                'name' => 'مریم رضایی',
                'mobile' => '09127654321',
                'position' => 'کارشناس پشتیبانی',
                'level' => 'مشاهده‌گر',
            ],
        ];

        foreach ($definitions as $definition) {
            if (Expert::where('username', $definition['username'])->exists()) {
                continue;
            }

            $level = $levels[$definition['level']] ?? null;

            $expert = Expert::create([
                'name' => $definition['name'],
                'mobile' => $definition['mobile'],
                'username' => $definition['username'],
                'password' => Hash::make($password),
                'position' => $definition['position'],
                'role' => 'expert',
                'access_level_id' => $level?->id,
                'is_active' => true,
            ]);

            $snapshot = $this->expertSnapshot($expert->load('accessLevel'));

            AccessLog::record(
                $system,
                'seed',
                'expert',
                $expert->id,
                $expert->name,
                null,
                $snapshot,
                [[
                    'field' => 'seed',
                    'label' => 'کارشناس',
                    'before' => '—',
                    'after' => $expert->name.' ('.($level?->name ?? 'بدون سطح').')',
                ]],
                'ایجاد کارشناس نمونه'
            );
        }
    }

    private function levelSnapshot(AccessLevel $level): array
    {
        return [
            'name' => $level->name,
            'description' => $level->description,
            'permissions' => is_array($level->permissions) ? $level->permissions : [],
            'is_active' => (bool) $level->is_active,
        ];
    }

    private function expertSnapshot(Expert $expert): array
    {
        return [
            'name' => $expert->name,
            'mobile' => $expert->mobile,
            'username' => $expert->username,
            'position' => $expert->position,
            'role' => $expert->role,
            'access_level_id' => $expert->access_level_id,
            'access_level_name' => $expert->accessLevel?->name,
            'is_active' => (bool) $expert->is_active,
        ];
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AccessAction;
use App\Models\AccessGroup;
use App\Models\AccessLevel;
use App\Models\AccessLog;
use App\Models\AccessModule;
use App\Models\Expert;
use App\Support\AccessActor;
use App\Support\AccessCatalog;
use App\Support\Jalali;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AccessControlController extends Controller
{
    public function data(): JsonResponse
    {
        $experts = Expert::with('accessLevel')->orderBy('name')->get();
        $levels = AccessLevel::withCount('experts')->orderBy('name')->get();
        $logs = AccessActor::canManage()
            ? AccessLog::latest('id')->limit(150)->get()
            : collect();

        return response()->json([
            'experts' => $experts->map->toFrontend()->values(),
            'levels' => $levels->map->toFrontend()->values(),
            'logs' => $logs->map->toFrontend()->values(),
            'catalog' => AccessCatalog::groups(),
            'catalogStats' => AccessCatalog::stats(),
            'roles' => config('access_control.roles', []),
            'actor' => AccessActor::ensure(),
            'canManage' => AccessActor::canManage(),
            'isOwner' => AccessActor::isOwner(),
            'isAccessActor' => AccessActor::current() !== null,
            'today' => Jalali::today(),
            'stats' => [
                'experts' => $experts->count(),
                'activeExperts' => $experts->where('is_active', true)->count(),
                'owners' => $experts->where('role', 'owner')->count(),
                'levels' => $levels->count(),
            ],
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    public function logs(Request $request): JsonResponse
    {
        $query = AccessLog::query();

        if ($request->filled('action')) {
            $query->where('action', (string) $request->string('action'));
        }

        if ($request->filled('targetType')) {
            $query->where('target_type', (string) $request->string('targetType'));
        }

        if ($request->filled('q')) {
            $term = '%'.(string) $request->string('q').'%';
            $query->where(function ($inner) use ($term) {
                $inner->where('actor_name', 'like', $term)
                    ->orWhere('target_name', 'like', $term)
                    ->orWhere('note', 'like', $term);
            });
        }

        return response()->json([
            'logs' => $query->latest('id')->limit(250)->get()->map->toFrontend()->values(),
        ]);
    }

    // ------------------------------------------------------------------
    // کارشناسان
    // ------------------------------------------------------------------

    public function storeExpert(Request $request): JsonResponse
    {
        $this->ensureManager();
        $data = $this->validateExpert($request);

        $expert = DB::transaction(function () use ($data, $request) {
            $expert = Expert::create($this->expertAttributes($data));
            $expert->load('accessLevel');

            $after = $this->expertSnapshot($expert);
            $changes = [[
                'field' => 'created',
                'label' => 'کارشناس',
                'before' => '—',
                'after' => $expert->name,
            ]];

            if (!empty($data['password'])) {
                $changes[] = [
                    'field' => 'password',
                    'label' => 'رمز عبور',
                    'before' => '—',
                    'after' => 'تعیین شد',
                ];
            }

            AccessLog::record(
                AccessActor::ensure(),
                'create',
                'expert',
                $expert->id,
                $expert->name,
                null,
                $after,
                $changes,
                'ایجاد کارشناس جدید',
                $request->ip()
            );

            return $expert;
        });

        return response()->json([
            'expert' => $expert->toFrontend(),
        ], 201);
    }

    public function updateExpert(Request $request, Expert $expert): JsonResponse
    {
        $this->ensureManager();
        $data = $this->validateExpert($request, $expert);

        $before = $this->expertSnapshot($expert->load('accessLevel'));
        $newRole = $data['role'];
        $newActive = (bool) ($data['isActive'] ?? $expert->is_active);

        $this->guardLastOwner($expert, $newRole, $newActive);

        $passwordChanged = !empty($data['password']);

        DB::transaction(function () use ($expert, $data, $before, $passwordChanged, $request) {
            $attributes = $this->expertAttributes($data);
            $expert->fill($attributes)->save();
            $expert->load('accessLevel');

            $after = $this->expertSnapshot($expert);
            $changes = $this->expertChanges($before, $after, $passwordChanged);

            if ($changes !== []) {
                AccessLog::record(
                    AccessActor::ensure(),
                    'save',
                    'expert',
                    $expert->id,
                    $expert->name,
                    $before,
                    $after,
                    $changes,
                    'ویرایش اطلاعات کارشناس',
                    $request->ip()
                );
            }
        });

        $current = AccessActor::current();
        if ($current && (int) $current['id'] === (int) $expert->id) {
            if ($expert->is_active) {
                AccessActor::store($expert->refresh()->load('accessLevel'));
            } else {
                AccessActor::forget();
            }
        }

        return response()->json([
            'expert' => $expert->refresh()->load('accessLevel')->toFrontend(),
        ]);
    }

    public function statusExpert(Request $request, Expert $expert): JsonResponse
    {
        $this->ensureManager();

        $data = $request->validate([
            'isActive' => 'required|boolean',
        ], [
            'isActive.required' => 'وضعیت جدید را مشخص کنید.',
        ]);

        $newActive = (bool) $data['isActive'];
        $this->guardLastOwner($expert->load('accessLevel'), null, $newActive);

        $before = $this->expertSnapshot($expert);
        $expert->is_active = $newActive;
        $expert->save();
        $after = $this->expertSnapshot($expert->load('accessLevel'));

        AccessLog::record(
            AccessActor::ensure(),
            'status',
            'expert',
            $expert->id,
            $expert->name,
            $before,
            $after,
            [[
                'field' => 'is_active',
                'label' => 'وضعیت',
                'before' => $before['is_active'] ? 'فعال' : 'غیرفعال',
                'after' => $after['is_active'] ? 'فعال' : 'غیرفعال',
            ]],
            $newActive ? 'فعال‌سازی کارشناس' : 'غیرفعال‌سازی کارشناس',
            $request->ip()
        );

        $current = AccessActor::current();
        if ($current && (int) $current['id'] === (int) $expert->id && !$expert->is_active) {
            AccessActor::forget();
        }

        return response()->json([
            'expert' => $expert->refresh()->load('accessLevel')->toFrontend(),
        ]);
    }

    public function assignLevel(Request $request, Expert $expert): JsonResponse
    {
        $this->ensureManager();

        $data = $request->validate([
            'accessLevelId' => 'nullable|integer|exists:access_levels,id',
        ], [
            'accessLevelId.exists' => 'سطح دسترسی انتخاب‌شده وجود ندارد.',
        ]);

        $before = $this->expertSnapshot($expert->load('accessLevel'));
        $levelId = $expert->role === 'owner' ? null : ($data['accessLevelId'] ?? null);

        if ($expert->role !== 'owner' && $levelId === null) {
            throw ValidationException::withMessages([
                'accessLevelId' => 'برای کارشناس انتخاب سطح دسترسی الزامی است.',
            ]);
        }

        $expert->access_level_id = $levelId;
        $expert->save();
        $after = $this->expertSnapshot($expert->refresh()->load('accessLevel'));

        AccessLog::record(
            AccessActor::ensure(),
            'assign',
            'expert',
            $expert->id,
            $expert->name,
            $before,
            $after,
            [[
                'field' => 'access_level_id',
                'label' => 'سطح دسترسی',
                'before' => $before['access_level_name'] ?: '—',
                'after' => $after['access_level_name'] ?: 'دسترسی کامل',
            ]],
            'تخصیص سطح دسترسی',
            $request->ip()
        );

        $current = AccessActor::current();
        if ($current && (int) $current['id'] === (int) $expert->id) {
            AccessActor::store($expert);
        }

        return response()->json([
            'expert' => $expert->refresh()->load('accessLevel')->toFrontend(),
        ]);
    }

    public function destroyExpert(Request $request, Expert $expert): JsonResponse
    {
        $this->ensureManager();
        $this->guardLastOwner($expert->load('accessLevel'), null, null, true);

        $before = $this->expertSnapshot($expert);
        $name = $expert->name;
        $id = $expert->id;

        DB::transaction(function () use ($expert, $before, $name, $id, $request) {
            $expert->delete();

            AccessLog::record(
                AccessActor::ensure(),
                'delete',
                'expert',
                $id,
                $name,
                $before,
                null,
                [[
                    'field' => 'deleted',
                    'label' => 'کارشناس',
                    'before' => $name,
                    'after' => 'حذف شد',
                ]],
                'حذف کارشناس',
                $request->ip()
            );
        });

        return response()->json(['deleted' => true]);
    }

    // ------------------------------------------------------------------
    // سطوح دسترسی
    // ------------------------------------------------------------------

    public function storeLevel(Request $request): JsonResponse
    {
        $this->ensureManager();
        $data = $this->validateLevel($request);

        $level = DB::transaction(function () use ($data, $request) {
            $permissions = AccessCatalog::normalize($data['permissions'] ?? []);

            $level = AccessLevel::create([
                'name' => trim($data['name']),
                'description' => $data['description'] ?? null,
                'permissions' => $permissions,
                'is_active' => (bool) ($data['isActive'] ?? true),
                'created_by' => AccessActor::ensure()['name'] ?? null,
            ]);

            $after = $this->levelSnapshot($level);
            $changes = [[
                'field' => 'created',
                'label' => 'سطح دسترسی',
                'before' => '—',
                'after' => $level->name,
            ]];

            $changes = array_merge($changes, AccessCatalog::diffPermissions([], $permissions));

            $note = 'ایجاد سطح دسترسی جدید';
            if (!empty($data['sourceLevelId'])) {
                $source = AccessLevel::find($data['sourceLevelId']);
                if ($source) {
                    $note = 'کپی سطح دسترسی از «'.$source->name.'»';
                }
            }

            AccessLog::record(
                AccessActor::ensure(),
                !empty($data['sourceLevelId']) ? 'copy' : 'create',
                'level',
                $level->id,
                $level->name,
                null,
                $after,
                $changes,
                $note,
                $request->ip()
            );

            return $level;
        });

        return response()->json([
            'level' => $level->loadCount('experts')->toFrontend(),
        ], 201);
    }

    public function updateLevel(Request $request, AccessLevel $level): JsonResponse
    {
        $this->ensureManager();
        $data = $this->validateLevel($request, $level);

        $before = $this->levelSnapshot($level);
        $newPermissions = AccessCatalog::normalize($data['permissions'] ?? []);

        DB::transaction(function () use ($level, $data, $before, $newPermissions, $request) {
            $level->fill([
                'name' => trim($data['name']),
                'description' => $data['description'] ?? null,
                'permissions' => $newPermissions,
                'is_active' => (bool) ($data['isActive'] ?? true),
            ])->save();

            $level->loadCount('experts');
            $after = $this->levelSnapshot($level);

            $changes = [];

            if ($before['name'] !== $after['name']) {
                $changes[] = [
                    'field' => 'name',
                    'label' => 'نام سطح',
                    'before' => $before['name'],
                    'after' => $after['name'],
                ];
            }

            if ((string) $before['description'] !== (string) $after['description']) {
                $changes[] = [
                    'field' => 'description',
                    'label' => 'توضیحات',
                    'before' => $before['description'] ?: '—',
                    'after' => $after['description'] ?: '—',
                ];
            }

            if ((bool) $before['is_active'] !== (bool) $after['is_active']) {
                $changes[] = [
                    'field' => 'is_active',
                    'label' => 'وضعیت سطح',
                    'before' => $before['is_active'] ? 'فعال' : 'غیرفعال',
                    'after' => $after['is_active'] ? 'فعال' : 'غیرفعال',
                ];
            }

            $changes = array_merge(
                $changes,
                AccessCatalog::diffPermissions($before['permissions'] ?? [], $newPermissions)
            );

            if ($changes !== []) {
                AccessLog::record(
                    AccessActor::ensure(),
                    'save',
                    'level',
                    $level->id,
                    $level->name,
                    $before,
                    $after,
                    $changes,
                    'ویرایش سطح دسترسی',
                    $request->ip()
                );
            }
        });

        return response()->json([
            'level' => $level->refresh()->loadCount('experts')->toFrontend(),
        ]);
    }

    public function destroyLevel(Request $request, AccessLevel $level): JsonResponse
    {
        $this->ensureManager();

        if ($level->experts()->exists()) {
            throw ValidationException::withMessages([
                'level' => 'این سطح دسترسی به یک یا چند کارشناس تخصیص داده شده و قابل حذف نیست.',
            ]);
        }

        $before = $this->levelSnapshot($level);
        $name = $level->name;
        $id = $level->id;

        DB::transaction(function () use ($level, $before, $name, $id, $request) {
            $level->delete();

            AccessLog::record(
                AccessActor::ensure(),
                'delete',
                'level',
                $id,
                $name,
                $before,
                null,
                [[
                    'field' => 'deleted',
                    'label' => 'سطح دسترسی',
                    'before' => $name,
                    'after' => 'حذف شد',
                ]],
                'حذف سطح دسترسی',
                $request->ip()
            );
        });

        return response()->json(['deleted' => true]);
    }

    public function copyLevel(Request $request, AccessLevel $level): JsonResponse
    {
        $this->ensureManager();

        $data = $request->validate([
            'name' => [
                'required', 'string', 'max:120',
                Rule::unique('access_levels', 'name'),
            ],
        ], [
            'name.required' => 'نام سطح جدید را وارد کنید.',
            'name.unique' => 'این نام قبلاً استفاده شده است.',
        ]);

        $newLevel = DB::transaction(function () use ($level, $data, $request) {
            $newLevel = AccessLevel::create([
                'name' => trim($data['name']),
                'description' => $level->description,
                'permissions' => $level->permissions,
                'is_active' => true,
                'created_by' => AccessActor::ensure()['name'] ?? null,
            ]);

            $after = $this->levelSnapshot($newLevel);

            AccessLog::record(
                AccessActor::ensure(),
                'copy',
                'level',
                $newLevel->id,
                $newLevel->name,
                $this->levelSnapshot($level),
                $after,
                [[
                    'field' => 'copied',
                    'label' => 'کپی از سطح',
                    'before' => $level->name,
                    'after' => $newLevel->name,
                ]],
                'کپی سطح دسترسی',
                $request->ip()
            );

            return $newLevel;
        });

        return response()->json([
            'level' => $newLevel->loadCount('experts')->toFrontend(),
        ], 201);
    }

    // ------------------------------------------------------------------
    // ساختار دسترسی‌ها: گروه / زیرماژول / اکشن
    // ------------------------------------------------------------------

    public function storeGroup(Request $request): JsonResponse
    {
        $this->ensureManager();
        $data = $this->validateCatalogGroup($request);

        $group = AccessGroup::create([
            'key' => $this->makeCatalogKey('access_groups', $data['key'] ?? null, $data['label']),
            'label' => trim($data['label']),
            'icon' => $data['icon'] ?? '•',
            'description' => $data['description'] ?? null,
            'sort_order' => ((int) AccessGroup::max('sort_order')) + 1,
        ]);

        AccessCatalog::flush();

        AccessLog::record(
            AccessActor::ensure(),
            'create',
            'catalog',
            $group->id,
            $group->label,
            null,
            $this->groupSnapshot($group),
            [[
                'field' => 'created',
                'label' => 'گروه دسترسی',
                'before' => '—',
                'after' => $group->label,
            ]],
            'ایجاد گروه دسترسی',
            $request->ip()
        );

        return response()->json([
            'message' => 'گروه دسترسی ایجاد شد.',
            'group' => $group->toFrontend(),
            'catalog' => AccessCatalog::groups(),
            'catalogStats' => AccessCatalog::stats(),
        ], 201);
    }

    public function updateGroup(Request $request, AccessGroup $group): JsonResponse
    {
        $this->ensureManager();
        $data = $this->validateCatalogGroup($request);

        $before = $this->groupSnapshot($group);
        $group->fill([
            'label' => trim($data['label']),
            'icon' => $data['icon'] ?? '•',
            'description' => $data['description'] ?? null,
        ])->save();

        AccessCatalog::flush();

        $after = $this->groupSnapshot($group);
        AccessLog::record(
            AccessActor::ensure(),
            'save',
            'catalog',
            $group->id,
            $group->label,
            $before,
            $after,
            $this->genericChanges($before, $after, [
                'label' => 'نام گروه',
                'icon' => 'آیکون',
                'description' => 'توضیحات',
            ]),
            'ویرایش گروه دسترسی',
            $request->ip()
        );

        return response()->json([
            'message' => 'گروه دسترسی ذخیره شد.',
            'group' => $group->load('modules.actions')->toFrontend(),
            'catalog' => AccessCatalog::groups(),
            'catalogStats' => AccessCatalog::stats(),
        ]);
    }

    public function destroyGroup(Request $request, AccessGroup $group): JsonResponse
    {
        $this->ensureManager();

        if ($group->modules()->exists()) {
            throw ValidationException::withMessages([
                'group' => 'ابتدا زیرماژول‌های این گروه را حذف کنید.',
            ]);
        }

        $before = $this->groupSnapshot($group);
        $group->delete();
        AccessCatalog::flush();

        AccessLog::record(
            AccessActor::ensure(),
            'delete',
            'catalog',
            $group->id,
            $before['label'],
            $before,
            null,
            [[
                'field' => 'deleted',
                'label' => 'گروه دسترسی',
                'before' => $before['label'],
                'after' => 'حذف شد',
            ]],
            'حذف گروه دسترسی',
            $request->ip()
        );

        return response()->json([
            'message' => 'گروه دسترسی حذف شد.',
            'catalog' => AccessCatalog::groups(),
            'catalogStats' => AccessCatalog::stats(),
        ]);
    }

    public function storeModule(Request $request): JsonResponse
    {
        $this->ensureManager();
        $data = $this->validateCatalogModule($request);
        $group = AccessGroup::findOrFail($data['groupId']);

        $module = AccessModule::create([
            'access_group_id' => $group->id,
            'key' => $this->makeCatalogKey('access_modules', $data['key'] ?? null, $data['label']),
            'label' => trim($data['label']),
            'description' => $data['description'] ?? null,
            'owner_only' => (bool) ($data['ownerOnly'] ?? false),
            'sort_order' => ((int) AccessModule::where('access_group_id', $group->id)->max('sort_order')) + 1,
        ]);

        AccessCatalog::flush();

        AccessLog::record(
            AccessActor::ensure(),
            'create',
            'catalog',
            $module->id,
            $module->label,
            null,
            $this->moduleSnapshot($module, $group),
            [[
                'field' => 'created',
                'label' => 'زیرماژول',
                'before' => '—',
                'after' => $module->label.' در گروه '.$group->label,
            ]],
            'ایجاد زیرماژول دسترسی',
            $request->ip()
        );

        return response()->json([
            'message' => 'زیرماژول ایجاد شد.',
            'module' => $module->load('actions')->toFrontend(),
            'catalog' => AccessCatalog::groups(),
            'catalogStats' => AccessCatalog::stats(),
        ], 201);
    }

    public function updateModule(Request $request, AccessModule $module): JsonResponse
    {
        $this->ensureManager();
        $data = $this->validateCatalogModule($request);
        $group = AccessGroup::findOrFail($data['groupId']);

        $before = $this->moduleSnapshot($module, $module->group);
        $ownerOnly = (bool) ($data['ownerOnly'] ?? false);

        DB::transaction(function () use ($module, $group, $data, $ownerOnly) {
            $module->fill([
                'access_group_id' => $group->id,
                'label' => trim($data['label']),
                'description' => $data['description'] ?? null,
                'owner_only' => $ownerOnly,
            ])->save();

            if ($ownerOnly) {
                $this->stripModuleFromLevels($module->key);
            }
        });

        AccessCatalog::flush();

        $after = $this->moduleSnapshot($module->refresh(), $group);
        $changes = $this->genericChanges($before, $after, [
            'label' => 'نام زیرماژول',
            'description' => 'توضیحات',
            'group' => 'گروه',
            'owner_only' => 'فقط صاحب‌کار',
        ]);

        if ($ownerOnly && ($before['owner_only'] ?? false) === false) {
            $changes[] = [
                'field' => 'permissions_removed',
                'label' => 'دسترسی سطوح',
                'before' => 'قابل تخصیص',
                'after' => 'از همه سطوح حذف شد',
            ];
        }

        AccessLog::record(
            AccessActor::ensure(),
            'save',
            'catalog',
            $module->id,
            $module->label,
            $before,
            $after,
            $changes,
            'ویرایش زیرماژول دسترسی',
            $request->ip()
        );

        return response()->json([
            'message' => 'زیرماژول ذخیره شد.',
            'module' => $module->load('actions')->toFrontend(),
            'catalog' => AccessCatalog::groups(),
            'catalogStats' => AccessCatalog::stats(),
        ]);
    }

    public function destroyModule(Request $request, AccessModule $module): JsonResponse
    {
        $this->ensureManager();

        $usage = AccessCatalog::moduleUsage($module->key);

        if ($usage !== []) {
            throw ValidationException::withMessages([
                'module' => 'این زیرماژول در '.count($usage).' سطح دسترسی استفاده شده است: '.implode('، ', $usage),
            ]);
        }

        $before = $this->moduleSnapshot($module, $module->group);
        $module->delete();
        AccessCatalog::flush();

        AccessLog::record(
            AccessActor::ensure(),
            'delete',
            'catalog',
            $module->id,
            $before['label'],
            $before,
            null,
            [[
                'field' => 'deleted',
                'label' => 'زیرماژول',
                'before' => $before['label'],
                'after' => 'حذف شد',
            ]],
            'حذف زیرماژول دسترسی',
            $request->ip()
        );

        return response()->json([
            'message' => 'زیرماژول حذف شد.',
            'catalog' => AccessCatalog::groups(),
            'catalogStats' => AccessCatalog::stats(),
        ]);
    }

    public function storeAction(Request $request, AccessModule $module): JsonResponse
    {
        $this->ensureManager();

        $data = $request->validate([
            'key' => [
                'nullable', 'string', 'max:60', 'regex:/^[A-Za-z0-9_-]+$/',
                Rule::unique('access_actions', 'key')->where('access_module_id', $module->id),
            ],
            'label' => 'required|string|max:120',
        ], $this->catalogMessages());

        $action = AccessAction::create([
            'access_module_id' => $module->id,
            'key' => $this->makeCatalogKey(
                'access_actions',
                $data['key'] ?? null,
                $data['label'],
                null,
                'access_module_id',
                $module->id
            ),
            'label' => trim($data['label']),
            'sort_order' => ((int) AccessAction::where('access_module_id', $module->id)->max('sort_order')) + 1,
        ]);

        AccessCatalog::flush();

        AccessLog::record(
            AccessActor::ensure(),
            'create',
            'catalog',
            $action->id,
            $action->label,
            null,
            $this->actionSnapshot($action, $module),
            [[
                'field' => 'created',
                'label' => 'اکشن',
                'before' => '—',
                'after' => $action->label.' در '.$module->label,
            ]],
            'ایجاد اکشن دسترسی',
            $request->ip()
        );

        return response()->json([
            'message' => 'اکشن ایجاد شد.',
            'action' => $action->toFrontend(),
            'catalog' => AccessCatalog::groups(),
            'catalogStats' => AccessCatalog::stats(),
        ], 201);
    }

    public function updateAction(Request $request, AccessAction $action): JsonResponse
    {
        $this->ensureManager();

        $data = $request->validate([
            'label' => 'required|string|max:120',
        ], $this->catalogMessages());

        $module = $action->module;
        $before = $this->actionSnapshot($action, $module);
        $action->label = trim($data['label']);
        $action->save();
        AccessCatalog::flush();

        $after = $this->actionSnapshot($action, $module);
        AccessLog::record(
            AccessActor::ensure(),
            'save',
            'catalog',
            $action->id,
            $action->label,
            $before,
            $after,
            $this->genericChanges($before, $after, [
                'label' => 'نام اکشن',
            ]),
            'ویرایش اکشن دسترسی',
            $request->ip()
        );

        return response()->json([
            'message' => 'اکشن ذخیره شد.',
            'action' => $action->toFrontend(),
            'catalog' => AccessCatalog::groups(),
            'catalogStats' => AccessCatalog::stats(),
        ]);
    }

    public function destroyAction(Request $request, AccessAction $action): JsonResponse
    {
        $this->ensureManager();

        $module = $action->module;
        $usage = $module ? AccessCatalog::actionUsage($module->key, $action->key) : [];

        if ($usage !== []) {
            throw ValidationException::withMessages([
                'action' => 'این اکشن در '.count($usage).' سطح دسترسی استفاده شده است: '.implode('، ', $usage),
            ]);
        }

        $before = $this->actionSnapshot($action, $module);
        $action->delete();
        AccessCatalog::flush();

        AccessLog::record(
            AccessActor::ensure(),
            'delete',
            'catalog',
            $action->id,
            $before['label'],
            $before,
            null,
            [[
                'field' => 'deleted',
                'label' => 'اکشن',
                'before' => $before['label'],
                'after' => 'حذف شد',
            ]],
            'حذف اکشن دسترسی',
            $request->ip()
        );

        return response()->json([
            'message' => 'اکشن حذف شد.',
            'catalog' => AccessCatalog::groups(),
            'catalogStats' => AccessCatalog::stats(),
        ]);
    }

    // ------------------------------------------------------------------
    // Helpers
    // ------------------------------------------------------------------

    private function validateCatalogGroup(Request $request): array
    {
        return $request->validate([
            'key' => [
                'nullable', 'string', 'max:60', 'regex:/^[A-Za-z0-9_-]+$/',
                Rule::unique('access_groups', 'key'),
            ],
            'label' => 'required|string|max:120',
            'icon' => 'nullable|string|max:24',
            'description' => 'nullable|string|max:255',
        ], $this->catalogMessages());
    }

    private function validateCatalogModule(Request $request): array
    {
        return $request->validate([
            'groupId' => 'required|integer|exists:access_groups,id',
            'key' => [
                'nullable', 'string', 'max:80', 'regex:/^[A-Za-z0-9_-]+$/',
                Rule::unique('access_modules', 'key'),
            ],
            'label' => 'required|string|max:120',
            'description' => 'nullable|string|max:255',
            'ownerOnly' => 'sometimes|boolean',
        ], $this->catalogMessages());
    }

    private function catalogMessages(): array
    {
        return [
            'key.regex' => 'کلید فقط می‌تواند شامل حروف انگلیسی، عدد، خط تیره و زیرخط باشد.',
            'key.unique' => 'این کلید قبلاً استفاده شده است.',
            'label.required' => 'نام را وارد کنید.',
            'groupId.required' => 'گروه را انتخاب کنید.',
            'groupId.exists' => 'گروه انتخاب‌شده وجود ندارد.',
        ];
    }

    private function makeCatalogKey(
        string $table,
        ?string $provided,
        string $label,
        ?int $ignoreId = null,
        ?string $scopeColumn = null,
        ?int $scopeId = null
    ): string {
        $provided = trim((string) $provided);

        if ($provided !== '') {
            return Str::lower($provided);
        }

        $base = Str::lower(Str::slug($label));

        if ($base === '') {
            $base = 'item';
        }

        $base = trim((string) preg_replace('/[^a-z0-9_-]+/', '-', $base), '-') ?: 'item';
        $key = $base;
        $suffix = 2;

        while (true) {
            $query = DB::table($table)->where('key', $key);

            if ($scopeColumn !== null && $scopeId !== null) {
                $query->where($scopeColumn, $scopeId);
            }

            if ($ignoreId !== null) {
                $query->where('id', '!=', $ignoreId);
            }

            if (!$query->exists()) {
                return $key;
            }

            $key = $base.'-'.$suffix;
            $suffix++;
        }
    }

    private function stripModuleFromLevels(string $moduleKey): void
    {
        AccessLevel::query()->each(function (AccessLevel $level) use ($moduleKey) {
            $permissions = is_array($level->permissions) ? $level->permissions : [];

            if (!array_key_exists($moduleKey, $permissions)) {
                return;
            }

            unset($permissions[$moduleKey]);
            $level->permissions = $permissions;
            $level->save();
        });
    }

    private function groupSnapshot(AccessGroup $group): array
    {
        return [
            'key' => $group->key,
            'label' => $group->label,
            'icon' => $group->icon,
            'description' => $group->description,
        ];
    }

    private function moduleSnapshot(AccessModule $module, ?AccessGroup $group = null): array
    {
        $group ??= $module->group;

        return [
            'key' => $module->key,
            'label' => $module->label,
            'description' => $module->description,
            'group' => $group?->label,
            'owner_only' => (bool) $module->owner_only,
        ];
    }

    private function actionSnapshot(AccessAction $action, ?AccessModule $module = null): array
    {
        $module ??= $action->module;

        return [
            'key' => $action->key,
            'label' => $action->label,
            'module' => $module?->label,
        ];
    }

    private function genericChanges(array $before, array $after, array $labels): array
    {
        $changes = [];

        foreach ($labels as $field => $label) {
            $old = $before[$field] ?? null;
            $new = $after[$field] ?? null;

            if (is_bool($old) || is_bool($new)) {
                $old = $old ? 'بله' : 'خیر';
                $new = $new ? 'بله' : 'خیر';
            }

            if ((string) $old === (string) $new) {
                continue;
            }

            $changes[] = [
                'field' => $field,
                'label' => $label,
                'before' => ($old === null || $old === '') ? '—' : $old,
                'after' => ($new === null || $new === '') ? '—' : $new,
            ];
        }

        return $changes;
    }

    private function ensureManager(): void
    {
        abort_unless(AccessActor::canManage(), 403, 'فقط صاحب‌کار می‌تواند این تغییر را انجام دهد.');
    }

    private function validateExpert(Request $request, ?Expert $expert = null): array
    {
        $isCreate = $expert === null;

        $data = $request->validate([
            'name' => 'required|string|max:120',
            'mobile' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s()۰-۹٠-٩]{7,30}$/u'],
            'username' => [
                'required', 'string', 'max:60', 'regex:/^[A-Za-z0-9_.-]+$/',
                $expert
                    ? Rule::unique('experts', 'username')->ignore($expert->id)
                    : 'unique:experts,username',
            ],
            'password' => [$isCreate ? 'required' : 'nullable', 'string', 'min:6', 'max:120'],
            'position' => 'required|string|max:120',
            'role' => 'required|in:owner,expert',
            'accessLevelId' => 'nullable|integer|exists:access_levels,id',
            'isActive' => 'sometimes|boolean',
        ], [
            'name.required' => 'نام کارشناس را وارد کنید.',
            'mobile.required' => 'شماره موبایل را وارد کنید.',
            'mobile.regex' => 'شماره موبایل معتبر نیست.',
            'username.required' => 'نام کاربری را وارد کنید.',
            'username.unique' => 'این نام کاربری قبلاً ثبت شده است.',
            'username.regex' => 'نام کاربری فقط می‌تواند شامل حروف، عدد، نقطه، خط تیره و زیرخط باشد.',
            'password.required' => 'رمز عبور را وارد کنید.',
            'password.min' => 'رمز عبور باید حداقل ۶ کاراکتر باشد.',
            'position.required' => 'سِمَت کارشناس را وارد کنید.',
            'role.required' => 'نقش را انتخاب کنید.',
            'accessLevelId.exists' => 'سطح دسترسی انتخاب‌شده وجود ندارد.',
        ]);

        if ($data['role'] === 'expert' && empty($data['accessLevelId'])) {
            throw ValidationException::withMessages([
                'accessLevelId' => 'برای کارشناس انتخاب سطح دسترسی الزامی است.',
            ]);
        }

        if ($data['role'] === 'expert' && !empty($data['accessLevelId'])) {
            $level = AccessLevel::find($data['accessLevelId']);
            if (!$level || !$level->is_active) {
                throw ValidationException::withMessages([
                    'accessLevelId' => 'سطح دسترسی انتخاب‌شده فعال نیست.',
                ]);
            }
        }

        return $data;
    }

    private function validateLevel(Request $request, ?AccessLevel $level = null): array
    {
        return $request->validate([
            'name' => [
                'required', 'string', 'max:120',
                $level
                    ? Rule::unique('access_levels', 'name')->ignore($level->id)
                    : Rule::unique('access_levels', 'name'),
            ],
            'description' => 'nullable|string|max:255',
            'permissions' => 'nullable|array',
            'isActive' => 'sometimes|boolean',
            'sourceLevelId' => 'nullable|integer|exists:access_levels,id',
        ], [
            'name.required' => 'نام سطح دسترسی را وارد کنید.',
            'name.unique' => 'این نام قبلاً استفاده شده است.',
        ]);
    }

    private function expertAttributes(array $data): array
    {
        $attributes = [
            'name' => trim($data['name']),
            'mobile' => trim($data['mobile']),
            'username' => trim($data['username']),
            'position' => trim($data['position']),
            'role' => $data['role'],
            'access_level_id' => $data['role'] === 'owner' ? null : ($data['accessLevelId'] ?? null),
            'is_active' => (bool) ($data['isActive'] ?? true),
        ];

        if (!empty($data['password'])) {
            $attributes['password'] = Hash::make($data['password']);
        }

        return $attributes;
    }

    private function guardLastOwner(
        Expert $expert,
        ?string $newRole = null,
        ?bool $newActive = null,
        bool $deleting = false
    ): void {
        if ($expert->role !== 'owner') {
            return;
        }

        $willRemainOwner = !$deleting
            && ($newRole ?? $expert->role) === 'owner'
            && (bool) ($newActive ?? $expert->is_active);

        if ($willRemainOwner) {
            return;
        }

        if (!$expert->hasAnotherActiveOwner()) {
            throw ValidationException::withMessages([
                'role' => 'حداقل یک صاحب‌کار فعال باید در سیستم باقی بماند.',
            ]);
        }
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
            'access_level_name' => $expert->relationLoaded('accessLevel')
                ? $expert->accessLevel?->name
                : $expert->accessLevel()->value('name'),
            'is_active' => (bool) $expert->is_active,
        ];
    }

    private function expertChanges(array $before, array $after, bool $passwordChanged): array
    {
        $changes = [];
        $labels = [
            'name' => 'نام',
            'mobile' => 'موبایل',
            'username' => 'نام کاربری',
            'position' => 'سِمَت',
            'role' => 'نقش',
            'is_active' => 'وضعیت',
        ];

        foreach ($labels as $field => $label) {
            $old = $before[$field] ?? null;
            $new = $after[$field] ?? null;

            if ($field === 'role') {
                $old = config('access_control.roles.'.$old, $old);
                $new = config('access_control.roles.'.$new, $new);
            }

            if ($field === 'is_active') {
                $old = $old ? 'فعال' : 'غیرفعال';
                $new = $new ? 'فعال' : 'غیرفعال';
            }

            if ((string) $old !== (string) $new) {
                $changes[] = [
                    'field' => $field,
                    'label' => $label,
                    'before' => $old !== null && $old !== '' ? $old : '—',
                    'after' => $new !== null && $new !== '' ? $new : '—',
                ];
            }
        }

        if ((int) ($before['access_level_id'] ?? 0) !== (int) ($after['access_level_id'] ?? 0)
            || ($before['access_level_name'] ?? null) !== ($after['access_level_name'] ?? null)) {
            $changes[] = [
                'field' => 'access_level_id',
                'label' => 'سطح دسترسی',
                'before' => $before['access_level_name'] ?: 'دسترسی کامل',
                'after' => $after['access_level_name'] ?: 'دسترسی کامل',
            ];
        }

        if ($passwordChanged) {
            $changes[] = [
                'field' => 'password',
                'label' => 'رمز عبور',
                'before' => '•••',
                'after' => 'تغییر کرد',
            ];
        }

        return $changes;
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
}

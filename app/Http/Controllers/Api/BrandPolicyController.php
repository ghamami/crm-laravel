<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\BrandOccasion;
use App\Models\BrandPolicyLog;
use App\Models\BrandVersion;
use App\Support\AccessActor;
use App\Support\BrandActor;
use App\Support\BrandPolicyDiffer;
use App\Support\Jalali;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BrandPolicyController extends Controller
{
    public function data(): JsonResponse
    {
        $this->ensureBrandAbility('view');

        BrandOccasion::expireStale();

        $context = AccessActor::brandContext();

        return response()->json([
            'brands' => Brand::with('occasions')->orderBy('name')->get()->map->toFrontend()->values(),
            'logs' => BrandPolicyLog::latest('id')->limit(150)->get()->map->toFrontend()->values(),
            'today' => Jalali::today(),
            'canEdit' => $context['canEdit'],
            'abilities' => $context['abilities'],
            'actor' => $context['actor'],
            'roleLabels' => config('brand_policy.role_labels'),
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    public function store(Request $request): JsonResponse
    {
        $this->ensureBrandAbility('edit');

        $payload = $this->validateFull($request);
        $actor = $this->actor();

        $brand = DB::transaction(function () use ($payload, $actor, $request) {
            $logo = $this->processLogo($payload['logo'] ?? null);

            $brand = Brand::create($this->attributesFromPayload($payload, $logo));
            $this->syncOccasions($brand, $payload['occasions'] ?? []);
            $brand->refresh()->load('occasions');

            $snapshot = $brand->policySnapshot();
            $changes = [[
                'field' => 'created',
                'label' => 'برند',
                'before' => '—',
                'after' => $brand->name,
            ]];

            BrandVersion::create([
                'brand_id' => $brand->id,
                'version' => 1,
                'action' => 'create',
                'data' => $snapshot,
                'actor_name' => $actor['name'],
                'actor_role' => $actor['role'],
                'note' => 'ایجاد اولیه برند',
            ]);

            $this->writeLog($brand, $actor, 'create', null, $snapshot, $changes, 'ایجاد برند', $request);

            return $brand;
        });

        return response()->json([
            'brand' => $brand->load('occasions')->toFrontend(),
            'unchanged' => false,
        ], 201);
    }

    public function update(Request $request, Brand $brand): JsonResponse
    {
        $this->ensureBrandAbility('edit');

        $payload = $this->validateFull($request, $brand);
        $actor = $this->actor();

        $brand->load('occasions');
        $before = $brand->policySnapshot();

        $result = DB::transaction(function () use ($brand, $payload, $actor, $request, $before) {
            $logo = $this->processLogo($payload['logo'] ?? null);

            $brand->fill($this->attributesFromPayload($payload, $logo));
            $brand->save();

            $this->syncOccasions($brand, $payload['occasions'] ?? []);
            $brand->refresh()->load('occasions');

            $after = $brand->policySnapshot();
            $changes = BrandPolicyDiffer::diff($before, $after);

            if (empty($changes)) {
                return ['brand' => $brand, 'changes' => [], 'unchanged' => true];
            }

            $brand->current_version = $brand->current_version + 1;
            $brand->save();

            BrandVersion::create([
                'brand_id' => $brand->id,
                'version' => $brand->current_version,
                'action' => 'save',
                'data' => $after,
                'actor_name' => $actor['name'],
                'actor_role' => $actor['role'],
                'note' => 'ویرایش دستی سیاست برند',
            ]);

            $this->writeLog($brand, $actor, 'save', $before, $after, $changes, 'ویرایش سیاست برند', $request);

            return ['brand' => $brand, 'changes' => $changes, 'unchanged' => false];
        });

        return response()->json([
            'brand' => $result['brand']->refresh()->load('occasions')->toFrontend(),
            'changes' => $result['changes'],
            'unchanged' => $result['unchanged'],
        ]);
    }

    public function bulk(Request $request): JsonResponse
    {
        $this->ensureBrandAbility('bulk');

        $data = $request->validate([
            'brandIds' => 'required|array|min:1|max:100',
            'brandIds.*' => 'integer|exists:brands,id',
            'operation' => 'required|in:discount,occasion',
            'discount' => 'required_if:operation,discount|array',
            'discount.paymentType' => 'nullable|in:cash,cheque,both',
            'discount.cashDiscount' => 'nullable|numeric|min:0|max:100',
            'discount.chequeDiscount' => 'nullable|numeric|min:0|max:100',
            'discount.priceChangePercent' => 'nullable|numeric|min:-100|max:1000',
            'discount.specialDiscount' => 'nullable|numeric|min:0|max:100',
            'occasion' => 'required_if:operation,occasion|array',
            'occasion.title' => 'required_if:operation,occasion|string|max:255',
            'occasion.discountPercent' => 'required_if:operation,occasion|numeric|min:0|max:100',
            'occasion.startsAt' => 'nullable|string|max:20',
            'occasion.endsAt' => 'nullable|string|max:20',
            'occasion.isActive' => 'nullable|boolean',
        ]);

        $actor = $this->actor();
        $ids = array_values(array_unique($data['brandIds']));

        $operation = $data['operation'];
        $attributes = [];
        $occasion = null;
        $note = '';

        if ($operation === 'discount') {
            $discount = array_filter($data['discount'] ?? [], fn ($value) => $value !== null && $value !== '');
            if (empty($discount)) {
                throw ValidationException::withMessages(['discount' => 'حداقل یکی از فیلدهای تخفیف را وارد کنید.']);
            }

            $map = [
                'paymentType' => 'payment_type',
                'cashDiscount' => 'cash_discount',
                'chequeDiscount' => 'cheque_discount',
                'priceChangePercent' => 'price_change_percent',
                'specialDiscount' => 'special_discount',
            ];
            foreach ($map as $input => $column) {
                if (array_key_exists($input, $discount)) {
                    $attributes[$column] = $input === 'paymentType'
                        ? $discount[$input]
                        : (float) $discount[$input];
                }
            }

            $note = 'اعمال تخفیف گروهی روی '.count($ids).' برند';
        } else {
            $starts = $this->normalizeDateOrFail($data['occasion']['startsAt'] ?? null, 'occasion.startsAt');
            $ends = $this->normalizeDateOrFail($data['occasion']['endsAt'] ?? null, 'occasion.endsAt');
            if ($starts && $ends && $starts > $ends) {
                throw ValidationException::withMessages(['occasion.endsAt' => 'تاریخ پایان باید بعد از تاریخ شروع باشد.']);
            }

            $occasion = [
                'title' => trim($data['occasion']['title']),
                'discount_percent' => (float) $data['occasion']['discountPercent'],
                'starts_at_jalali' => $starts,
                'ends_at_jalali' => $ends,
                'is_active' => (bool) ($data['occasion']['isActive'] ?? true),
            ];
            $note = 'افزودن مناسبت گروهی «'.$occasion['title'].'»';
        }

        $brands = Brand::with('occasions')->whereIn('id', $ids)->get();
        $updated = [];

        DB::transaction(function () use ($brands, $attributes, $occasion, $operation, $actor, $request, $note, &$updated) {
            foreach ($brands as $brand) {
                $before = $brand->policySnapshot();

                if ($operation === 'discount') {
                    $brand->fill($attributes)->save();
                } else {
                    $brand->occasions()->create($occasion);
                }

                $brand->refresh()->load('occasions');
                $after = $brand->policySnapshot();
                $changes = BrandPolicyDiffer::diff($before, $after);

                if (empty($changes)) {
                    continue;
                }

                $brand->current_version = $brand->current_version + 1;
                $brand->save();

                BrandVersion::create([
                    'brand_id' => $brand->id,
                    'version' => $brand->current_version,
                    'action' => 'bulk',
                    'data' => $after,
                    'actor_name' => $actor['name'],
                    'actor_role' => $actor['role'],
                    'note' => $note,
                ]);

                $this->writeLog($brand, $actor, 'bulk', $before, $after, $changes, $note, $request);
                $updated[] = $brand;
            }
        });

        return response()->json([
            'brands' => collect($updated)->map->toFrontend()->values(),
            'count' => count($updated),
        ]);
    }

    public function copy(Request $request, Brand $brand): JsonResponse
    {
        $this->ensureBrandAbility('copy');

        $data = $request->validate([
            'targetIds' => 'required|array|min:1|max:100',
            'targetIds.*' => 'integer|exists:brands,id',
            'parts' => 'nullable|array',
            'parts.*' => 'in:discounts,terms,occasions',
        ]);

        $parts = $data['parts'] ?? ['discounts', 'terms', 'occasions'];
        if (empty($parts)) {
            $parts = ['discounts', 'terms', 'occasions'];
        }

        $actor = $this->actor();
        $source = $brand->load('occasions')->policySnapshot();
        $targetIds = array_values(array_diff(array_unique($data['targetIds']), [$brand->id]));
        $targets = Brand::with('occasions')->whereIn('id', $targetIds)->get();
        $updated = [];
        $note = 'کپی سیاست از «'.$brand->name.'»';

        DB::transaction(function () use ($targets, $source, $parts, $actor, $request, $note, &$updated) {
            foreach ($targets as $target) {
                $snapshot = $target->policySnapshot();

                if (in_array('discounts', $parts, true)) {
                    foreach (['payment_type', 'cash_discount', 'cheque_discount', 'price_change_percent', 'special_discount'] as $field) {
                        $snapshot[$field] = $source[$field] ?? $snapshot[$field];
                    }
                }

                if (in_array('terms', $parts, true)) {
                    $snapshot['monthly_terms'] = $source['monthly_terms'] ?? $snapshot['monthly_terms'];
                    $snapshot['cheque_terms'] = $source['cheque_terms'] ?? $snapshot['cheque_terms'];
                }

                if (in_array('occasions', $parts, true)) {
                    $snapshot['occasions'] = $source['occasions'] ?? [];
                }

                $result = $this->applySnapshot($target, $snapshot, 'copy', $note, $actor, $request);
                if (!$result['unchanged']) {
                    $updated[] = $result['brand'];
                }
            }
        });

        return response()->json([
            'brands' => collect($updated)->map->toFrontend()->values(),
            'count' => count($updated),
        ]);
    }

    public function revert(Request $request, Brand $brand, int $version): JsonResponse
    {
        $this->ensureBrandAbility('revert');

        $versionModel = BrandVersion::where('brand_id', $brand->id)
            ->where('version', $version)
            ->firstOrFail();

        $actor = $this->actor();
        $snapshot = is_array($versionModel->data) ? $versionModel->data : [];
        $note = 'بازگشت به نسخه '.Jalali::faNum($version);

        $result = DB::transaction(function () use ($brand, $snapshot, $actor, $request, $note) {
            return $this->applySnapshot($brand, $snapshot, 'revert', $note, $actor, $request);
        });

        return response()->json([
            'brand' => $result['brand']->toFrontend(),
            'changes' => $result['changes'],
            'unchanged' => $result['unchanged'],
        ]);
    }

    public function versions(Brand $brand): JsonResponse
    {
        $this->ensureBrandAbility('view');

        $versions = BrandVersion::where('brand_id', $brand->id)->orderBy('version')->get();
        $previous = null;
        $out = [];

        foreach ($versions as $version) {
            $changes = $previous ? BrandPolicyDiffer::diff($previous->data ?? [], $version->data ?? []) : [];
            $row = $version->toFrontend($changes);
            $row['isCurrent'] = (int) $version->version === (int) $brand->current_version;
            $out[] = $row;
            $previous = $version;
        }

        return response()->json(['versions' => array_reverse($out)]);
    }

    public function logs(Request $request): JsonResponse
    {
        $this->ensureBrandAbility('view');

        $query = BrandPolicyLog::query();

        if ($request->filled('action')) {
            $query->where('action', (string) $request->string('action'));
        }

        if ($request->filled('q')) {
            $term = '%'.(string) $request->string('q').'%';
            $query->where(function ($inner) use ($term) {
                $inner->where('brand_name', 'like', $term)
                    ->orWhere('actor_name', 'like', $term)
                    ->orWhere('note', 'like', $term);
            });
        }

        return response()->json([
            'logs' => $query->latest('id')->limit(200)->get()->map->toFrontend()->values(),
        ]);
    }

    // ------------------------------------------------------------------
    // Helpers
    // ------------------------------------------------------------------

    private function validateFull(Request $request, ?Brand $brand = null): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'orgCode' => [
                'required', 'string', 'max:50',
                $brand ? Rule::unique('brands', 'org_code')->ignore($brand->id) : 'unique:brands,org_code',
            ],
            'logo' => 'nullable|string',
            'paymentType' => 'required|in:cash,cheque,both',
            'cashDiscount' => 'required|numeric|min:0|max:100',
            'chequeDiscount' => 'required|numeric|min:0|max:100',
            'priceChangePercent' => 'required|numeric|min:-100|max:1000',
            'specialDiscount' => 'required|numeric|min:0|max:100',
            'monthlyTerms' => 'nullable|array',
            'monthlyTerms.minPurchase' => 'nullable|numeric|min:0',
            'monthlyTerms.creditCeiling' => 'nullable|numeric|min:0',
            'monthlyTerms.discountLadder' => 'nullable|array|max:20',
            'monthlyTerms.discountLadder.*.from' => 'required|numeric|min:0',
            'monthlyTerms.discountLadder.*.to' => 'required|numeric|min:0',
            'monthlyTerms.discountLadder.*.percent' => 'required|numeric|min:0|max:100',
            'chequeTerms' => 'nullable|array',
            'chequeTerms.durationDays' => 'nullable|integer|min:1|max:3650',
            'chequeTerms.minPurchase' => 'nullable|numeric|min:0',
            'chequeTerms.creditCeiling' => 'nullable|numeric|min:0',
            'chequeTerms.discountLadder' => 'nullable|array|max:20',
            'chequeTerms.discountLadder.*.from' => 'required|numeric|min:0',
            'chequeTerms.discountLadder.*.to' => 'required|numeric|min:0',
            'chequeTerms.discountLadder.*.percent' => 'required|numeric|min:0|max:100',
            'occasions' => 'nullable|array|max:30',
            'occasions.*.id' => 'nullable|integer',
            'occasions.*.title' => 'required|string|max:255',
            'occasions.*.discountPercent' => 'required|numeric|min:0|max:100',
            'occasions.*.startsAt' => 'nullable|string|max:20',
            'occasions.*.endsAt' => 'nullable|string|max:20',
            'occasions.*.isActive' => 'nullable|boolean',
        ], [
            'orgCode.unique' => 'این کد سازمانی قبلاً برای برند دیگری ثبت شده است.',
            'name.required' => 'نام برند الزامی است.',
            'orgCode.required' => 'کد سازمانی الزامی است.',
        ]);

        $data['monthlyTerms'] = $this->normalizeTerms($data['monthlyTerms'] ?? [], false, 'monthlyTerms');
        $data['chequeTerms'] = $this->normalizeTerms($data['chequeTerms'] ?? [], true, 'chequeTerms');
        $data['occasions'] = $this->normalizeOccasions($data['occasions'] ?? []);

        return $data;
    }

    private function normalizeTerms(array $terms, bool $cheque, string $group): array
    {
        $ladder = [];

        foreach (($terms['discountLadder'] ?? []) as $index => $step) {
            $from = (float) ($step['from'] ?? 0);
            $to = (float) ($step['to'] ?? 0);
            $percent = (float) ($step['percent'] ?? 0);

            if ($to < $from) {
                throw ValidationException::withMessages([
                    "{$group}.discountLadder.{$index}.to" => 'پایان بازه نمی‌تواند کمتر از شروع آن باشد.',
                ]);
            }

            $ladder[] = ['from' => $from, 'to' => $to, 'percent' => $percent];
        }

        usort($ladder, fn ($a, $b) => $a['from'] <=> $b['from']);

        $result = [
            'min_purchase' => (float) ($terms['minPurchase'] ?? 0),
            'credit_ceiling' => (float) ($terms['creditCeiling'] ?? 0),
            'discount_ladder' => $ladder,
        ];

        if ($cheque) {
            $result['duration_days'] = (int) ($terms['durationDays'] ?? 30);
        }

        return $result;
    }

    private function normalizeOccasions(array $occasions): array
    {
        $out = [];

        foreach ($occasions as $index => $occasion) {
            $starts = $this->normalizeDateOrFail($occasion['startsAt'] ?? null, "occasions.{$index}.startsAt");
            $ends = $this->normalizeDateOrFail($occasion['endsAt'] ?? null, "occasions.{$index}.endsAt");

            if ($starts && $ends && $starts > $ends) {
                throw ValidationException::withMessages([
                    "occasions.{$index}.endsAt" => 'تاریخ پایان باید بعد از تاریخ شروع باشد.',
                ]);
            }

            $out[] = [
                'id' => !empty($occasion['id']) ? (int) $occasion['id'] : null,
                'title' => trim((string) $occasion['title']),
                'discount_percent' => (float) $occasion['discountPercent'],
                'starts_at_jalali' => $starts,
                'ends_at_jalali' => $ends,
                'is_active' => (bool) ($occasion['isActive'] ?? true),
            ];
        }

        return $out;
    }

    private function normalizeDateOrFail(?string $value, string $key): ?string
    {
        if ($value === null || trim($value) === '') {
            return null;
        }

        $normalized = Jalali::normalize($value);

        if ($normalized === null) {
            throw ValidationException::withMessages([
                $key => 'تاریخ شمسی معتبر نیست. نمونه درست: ۱۴۰۵/۰۹/۱۴',
            ]);
        }

        return $normalized;
    }

    private function attributesFromPayload(array $payload, ?string $logo): array
    {
        return [
            'name' => trim($payload['name']),
            'org_code' => trim($payload['orgCode']),
            'logo' => $logo,
            'payment_type' => $payload['paymentType'],
            'cash_discount' => (float) $payload['cashDiscount'],
            'cheque_discount' => (float) $payload['chequeDiscount'],
            'price_change_percent' => (float) $payload['priceChangePercent'],
            'special_discount' => (float) $payload['specialDiscount'],
            'monthly_terms' => $payload['monthlyTerms'],
            'cheque_terms' => $payload['chequeTerms'],
        ];
    }

    private function syncOccasions(Brand $brand, array $occasions, bool $stripIds = false): void
    {
        $keep = [];

        foreach ($occasions as $occasion) {
            $attributes = [
                'title' => $occasion['title'],
                'discount_percent' => $occasion['discount_percent'],
                'starts_at_jalali' => $occasion['starts_at_jalali'] ?? null,
                'ends_at_jalali' => $occasion['ends_at_jalali'] ?? null,
                'is_active' => (bool) ($occasion['is_active'] ?? true),
            ];

            $id = !$stripIds && !empty($occasion['id']) ? (int) $occasion['id'] : 0;

            if ($id > 0) {
                $existing = $brand->occasions()->whereKey($id)->first();
                if ($existing) {
                    $existing->update($attributes);
                    $keep[] = $existing->id;
                    continue;
                }
            }

            $created = $brand->occasions()->create($attributes);
            $keep[] = $created->id;
        }

        $brand->occasions()->whereNotIn('id', $keep)->delete();
        $brand->unsetRelation('occasions');
    }

    private function applySnapshot(Brand $brand, array $snapshot, string $action, string $note, array $actor, Request $request): array
    {
        $before = $brand->policySnapshot();

        $brand->fill([
            'name' => $snapshot['name'],
            'org_code' => $snapshot['org_code'],
            'logo' => $snapshot['logo'] ?? null,
            'payment_type' => $snapshot['payment_type'],
            'cash_discount' => (float) $snapshot['cash_discount'],
            'cheque_discount' => (float) $snapshot['cheque_discount'],
            'price_change_percent' => (float) $snapshot['price_change_percent'],
            'special_discount' => (float) $snapshot['special_discount'],
            'monthly_terms' => $snapshot['monthly_terms'] ?? Brand::defaultMonthlyTerms(),
            'cheque_terms' => $snapshot['cheque_terms'] ?? Brand::defaultChequeTerms(),
        ]);
        $brand->save();

        $occasions = [];
        foreach (($snapshot['occasions'] ?? []) as $occasion) {
            $occasions[] = [
                'id' => $occasion['id'] ?? null,
                'title' => $occasion['title'] ?? '',
                'discount_percent' => (float) ($occasion['discount_percent'] ?? 0),
                'starts_at_jalali' => $occasion['starts_at'] ?? null,
                'ends_at_jalali' => $occasion['ends_at'] ?? null,
                'is_active' => (bool) ($occasion['is_active'] ?? true),
            ];
        }
        $this->syncOccasions($brand, $occasions, true);

        $brand->refresh()->load('occasions');
        $after = $brand->policySnapshot();
        $changes = BrandPolicyDiffer::diff($before, $after);

        if (empty($changes)) {
            return ['brand' => $brand, 'changes' => [], 'unchanged' => true];
        }

        $brand->current_version = $brand->current_version + 1;
        $brand->save();

        BrandVersion::create([
            'brand_id' => $brand->id,
            'version' => $brand->current_version,
            'action' => $action,
            'data' => $after,
            'actor_name' => $actor['name'],
            'actor_role' => $actor['role'],
            'note' => $note,
        ]);

        $this->writeLog($brand, $actor, $action, $before, $after, $changes, $note, $request);

        return ['brand' => $brand->refresh()->load('occasions'), 'changes' => $changes, 'unchanged' => false];
    }

    private function actor(): array
    {
        return AccessActor::current() ? AccessActor::ensure() : BrandActor::ensure();
    }

    private function ensureBrandAbility(string $action): void
    {
        if (AccessActor::current() && !AccessActor::canBrand($action)) {
            abort(403, 'سطح دسترسی شما اجازه‌ی این عملیات را نمی‌دهد.');
        }
    }

    private function writeLog(
        Brand $brand,
        array $actor,
        string $action,
        ?array $before,
        ?array $after,
        array $changes,
        ?string $note,
        Request $request
    ): void {
        BrandPolicyLog::create([
            'brand_id' => $brand->id,
            'brand_name' => $brand->name,
            'actor_name' => $actor['name'] ?? null,
            'actor_role' => $actor['role'] ?? null,
            'action' => $action,
            'note' => $note,
            'before' => $before,
            'after' => $after,
            'changes' => $changes,
            'ip' => $request->ip(),
        ]);
    }

    private function processLogo(?string $logo): ?string
    {
        if ($logo === null || trim($logo) === '') {
            return null;
        }

        $logo = trim($logo);

        if (!str_starts_with($logo, 'data:')) {
            return $logo;
        }

        if (!preg_match('#^data:image/(png|jpe?g|webp|svg\+xml);base64,(.+)$#s', $logo, $matches)) {
            throw ValidationException::withMessages(['logo' => 'فرمت تصویر لوگو پشتیبانی نمی‌شود.']);
        }

        $binary = base64_decode($matches[2], true);
        if ($binary === false) {
            throw ValidationException::withMessages(['logo' => 'فایل لوگو معتبر نیست.']);
        }

        if (strlen($binary) > 2 * 1024 * 1024) {
            throw ValidationException::withMessages(['logo' => 'حجم لوگو باید کمتر از ۲ مگابایت باشد.']);
        }

        $extension = match ($matches[1]) {
            'png' => 'png',
            'webp' => 'webp',
            'svg+xml' => 'svg',
            default => 'jpg',
        };

        $directory = public_path('uploads/brands');
        if (!is_dir($directory)) {
            mkdir($directory, 0775, true);
        }

        $filename = 'brand-'.now()->format('YmdHis').'-'.bin2hex(random_bytes(4)).'.'.$extension;
        file_put_contents($directory.DIRECTORY_SEPARATOR.$filename, $binary);

        return '/uploads/brands/'.$filename;
    }
}

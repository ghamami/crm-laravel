<?php

namespace App\Support;

/**
 * مقایسه‌ی دو عکس فوری از سیاست برند و ساخت خلاصه‌ی قابل‌نمایش فارسی.
 */
class BrandPolicyDiffer
{
    public static function diff(array $before, array $after): array
    {
        $changes = [];

        $scalars = [
            'name' => ['نام برند', fn ($v) => (string) $v],
            'org_code' => ['کد سازمانی', fn ($v) => (string) $v],
            'logo' => ['لوگو', fn ($v) => self::logoLabel($v)],
            'payment_type' => ['نوع پرداخت', fn ($v) => self::paymentLabel($v)],
            'cash_discount' => ['تخفیف نقدی', fn ($v) => self::pct($v)],
            'cheque_discount' => ['تخفیف چکی', fn ($v) => self::pct($v)],
            'price_change_percent' => ['تغییر قیمت لیست', fn ($v) => self::signedPct($v)],
            'special_discount' => ['تخفیف ویژه', fn ($v) => self::pct($v)],
            'is_active' => ['وضعیت برند', fn ($v) => $v ? 'فعال' : 'غیرفعال'],
        ];

        foreach ($scalars as $field => [$label, $format]) {
            $old = $before[$field] ?? null;
            $new = $after[$field] ?? null;
            if (self::scalarKey($old) !== self::scalarKey($new)) {
                $changes[] = [
                    'field' => $field,
                    'label' => $label,
                    'before' => $format($old),
                    'after' => $format($new),
                ];
            }
        }

        $termFields = [
            'monthly_terms' => [
                'min_purchase' => ['حداقل خرید ماهانه', fn ($v) => self::money($v)],
                'credit_ceiling' => ['سقف اعتبار ماهانه', fn ($v) => self::money($v)],
                'discount_ladder' => ['پلکان تخفیف ماهانه', fn ($v) => self::ladderText($v)],
            ],
            'cheque_terms' => [
                'duration_days' => ['مدت چک', fn ($v) => self::faNum((int) $v).' روز'],
                'min_purchase' => ['حداقل خرید چکی', fn ($v) => self::money($v)],
                'credit_ceiling' => ['سقف اعتبار چکی', fn ($v) => self::money($v)],
                'discount_ladder' => ['پلکان تخفیف چکی', fn ($v) => self::ladderText($v)],
            ],
        ];

        foreach ($termFields as $group => $fields) {
            foreach ($fields as $field => [$label, $format]) {
                $old = $before[$group][$field] ?? null;
                $new = $after[$group][$field] ?? null;
                if (self::scalarKey($old) !== self::scalarKey($new)) {
                    $changes[] = [
                        'field' => "{$group}.{$field}",
                        'label' => $label,
                        'before' => $format($old),
                        'after' => $format($new),
                    ];
                }
            }
        }

        $changes = array_merge($changes, self::occasionChanges(
            is_array($before['occasions'] ?? null) ? $before['occasions'] : [],
            is_array($after['occasions'] ?? null) ? $after['occasions'] : []
        ));

        return $changes;
    }

    private static function occasionChanges(array $before, array $after): array
    {
        $changes = [];
        $oldMap = [];
        $newMap = [];

        foreach ($before as $occasion) {
            if (isset($occasion['id'])) {
                $oldMap[(int) $occasion['id']] = $occasion;
            }
        }
        foreach ($after as $occasion) {
            if (isset($occasion['id'])) {
                $newMap[(int) $occasion['id']] = $occasion;
            }
        }

        $removedIds = array_values(array_diff(array_keys($oldMap), array_keys($newMap)));
        $addedIds = array_values(array_diff(array_keys($newMap), array_keys($oldMap)));

        // اگر یک مناسبت حذف و دوباره ساخته شده باشد (شناسه عوض شده)،
        // بر اساس عنوان جفت می‌شود تا تغییر واقعی گزارش شود نه حذف+افزودن.
        $pairs = [];
        foreach ($removedIds as $index => $oldId) {
            $oldTitle = self::titleKey($oldMap[$oldId]['title'] ?? '');
            foreach ($addedIds as $addedIndex => $newId) {
                if ($oldTitle !== '' && $oldTitle === self::titleKey($newMap[$newId]['title'] ?? '')) {
                    $pairs[] = [$oldId, $newId];
                    unset($addedIds[$addedIndex]);
                    unset($removedIds[$index]);
                    break;
                }
            }
        }

        foreach ($removedIds as $id) {
            $changes[] = [
                'field' => 'occasion.removed.'.$id,
                'label' => 'مناسبت «'.($oldMap[$id]['title'] ?? '').'»',
                'before' => self::occasionText($oldMap[$id]),
                'after' => 'حذف شد',
            ];
        }

        foreach ($addedIds as $id) {
            $changes[] = [
                'field' => 'occasion.added.'.$id,
                'label' => 'مناسبت «'.($newMap[$id]['title'] ?? '').'»',
                'before' => '—',
                'after' => self::occasionText($newMap[$id]),
            ];
        }

        $matched = [];
        foreach (array_intersect(array_keys($oldMap), array_keys($newMap)) as $id) {
            $matched[] = [(int) $id, (int) $id];
        }
        $matched = array_merge($matched, $pairs);

        foreach ($matched as [$oldId, $newId]) {
            $old = $oldMap[$oldId];
            $new = $newMap[$newId];
            $parts = [];

            if (($old['title'] ?? '') !== ($new['title'] ?? '')) {
                $parts[] = 'عنوان: '.($old['title'] ?? '—').' → '.($new['title'] ?? '—');
            }
            if ((float) ($old['discount_percent'] ?? 0) !== (float) ($new['discount_percent'] ?? 0)) {
                $parts[] = 'تخفیف: '.self::pct($old['discount_percent'] ?? 0).' → '.self::pct($new['discount_percent'] ?? 0);
            }
            if (($old['starts_at'] ?? null) !== ($new['starts_at'] ?? null)) {
                $parts[] = 'شروع: '.self::date($old['starts_at'] ?? null).' → '.self::date($new['starts_at'] ?? null);
            }
            if (($old['ends_at'] ?? null) !== ($new['ends_at'] ?? null)) {
                $parts[] = 'پایان: '.self::date($old['ends_at'] ?? null).' → '.self::date($new['ends_at'] ?? null);
            }
            if ((bool) ($old['is_active'] ?? true) !== (bool) ($new['is_active'] ?? true)) {
                $parts[] = 'وضعیت: '.((bool) ($old['is_active'] ?? true) ? 'فعال' : 'غیرفعال')
                    .' → '.((bool) ($new['is_active'] ?? true) ? 'فعال' : 'غیرفعال');
            }

            if ($parts) {
                $changes[] = [
                    'field' => 'occasion.changed.'.$newId,
                    'label' => 'مناسبت «'.($old['title'] ?? '').'»',
                    'before' => self::occasionText($old),
                    'after' => implode('؛ ', $parts),
                ];
            }
        }

        return $changes;
    }

    private static function titleKey(?string $title): string
    {
        return mb_strtolower(trim((string) $title));
    }

    private static function occasionText(array $occasion): string
    {
        $text = self::pct($occasion['discount_percent'] ?? 0);

        if (!empty($occasion['starts_at']) || !empty($occasion['ends_at'])) {
            $text .= ' | '.self::date($occasion['starts_at'] ?? null).' تا '.self::date($occasion['ends_at'] ?? null);
        }

        if (isset($occasion['is_active']) && !$occasion['is_active']) {
            $text .= ' (غیرفعال)';
        }

        return $text;
    }

    public static function paymentLabel(?string $type): string
    {
        return match ($type) {
            'cash' => 'فقط نقدی',
            'cheque' => 'فقط چکی',
            default => 'نقدی و چکی',
        };
    }

    private static function logoLabel($value): string
    {
        $value = (string) $value;

        if ($value === '') {
            return 'ندارد';
        }

        if (str_starts_with($value, 'data:')) {
            return 'دارد (فایل جدید)';
        }

        $path = parse_url($value, PHP_URL_PATH) ?: $value;
        $name = basename($path);

        return $name !== '' ? 'دارد ('.$name.')' : 'دارد';
    }

    public static function pct($value): string
    {
        return self::faNum(self::trimNumber($value)).'٪';
    }

    public static function signedPct($value): string
    {
        $number = (float) $value;
        $sign = $number > 0 ? '+' : ($number < 0 ? '−' : '');

        return $sign.self::faNum(self::trimNumber(abs($number))).'٪';
    }

    public static function money($value): string
    {
        return self::faNum(number_format((float) $value)).' تومان';
    }

    public static function ladderText($ladder): string
    {
        if (!is_array($ladder) || count($ladder) === 0) {
            return 'بدون پله';
        }

        $parts = [];
        foreach ($ladder as $step) {
            $from = self::moneyCompact($step['from'] ?? 0);
            $to = self::moneyCompact($step['to'] ?? 0);
            $percent = self::pct($step['percent'] ?? 0);
            $parts[] = "{$from} تا {$to}: {$percent}";
        }

        return implode(' | ', $parts);
    }

    private static function moneyCompact($value): string
    {
        $value = (float) $value;

        if ($value >= 1_000_000_000) {
            return self::faNum(self::trimNumber($value / 1_000_000_000)).' میلیارد';
        }
        if ($value >= 1_000_000) {
            return self::faNum(self::trimNumber($value / 1_000_000)).' میلیون';
        }

        return self::faNum(number_format($value));
    }

    private static function date(?string $value): string
    {
        return $value ? self::faNum($value) : '—';
    }

    private static function trimNumber($value): string
    {
        $number = (float) $value;
        $formatted = number_format($number, 2, '.', '');
        $formatted = rtrim(rtrim($formatted, '0'), '.');

        return $formatted === '' ? '0' : $formatted;
    }

    private static function scalarKey($value): string
    {
        if (is_array($value)) {
            return json_encode($value, JSON_UNESCAPED_UNICODE) ?: '';
        }

        if (is_bool($value)) {
            return $value ? '1' : '0';
        }

        if (is_numeric($value)) {
            return (string) (float) $value;
        }

        return (string) $value;
    }

    public static function faNum($value): string
    {
        return Jalali::faNum($value);
    }
}

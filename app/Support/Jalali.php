<?php

namespace App\Support;

use Carbon\CarbonInterface;

/**
 * تبدیل و اعتبارسنجی تاریخ شمسی بدون نیاز به افزونه intl.
 * قالب استاندارد ذخیره‌سازی: YYYY/MM/DD با رقم‌های لاتین و صفر پیشرو.
 */
class Jalali
{
    private const FA_DIGITS = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
    private const AR_DIGITS = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];

    public static function toJalaliParts(int $gy, int $gm, int $gd): array
    {
        $gDaysInMonth = [0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334];
        $gy2 = $gm > 2 ? $gy + 1 : $gy;

        $days = 355666 + (365 * $gy) + intdiv($gy2 + 3, 4) - intdiv($gy2 + 99, 100)
            + intdiv($gy2 + 399, 400) + $gd + $gDaysInMonth[$gm - 1];

        $jy = -1595 + (33 * intdiv($days, 12053));
        $days %= 12053;
        $jy += 4 * intdiv($days, 1461);
        $days %= 1461;

        if ($days > 365) {
            $jy += intdiv($days - 1, 365);
            $days = ($days - 1) % 365;
        }

        if ($days < 186) {
            $jm = 1 + intdiv($days, 31);
            $jd = 1 + ($days % 31);
        } else {
            $jm = 7 + intdiv($days - 186, 30);
            $jd = 1 + (($days - 186) % 30);
        }

        return [$jy, $jm, $jd];
    }

    public static function toGregorianParts(int $jy, int $jm, int $jd): array
    {
        $jy += 1595;

        $days = -355668 + (365 * $jy) + (intdiv($jy, 33) * 8) + intdiv(($jy % 33) + 3, 4)
            + $jd + ($jm < 7 ? ($jm - 1) * 31 : (($jm - 7) * 30) + 186);

        $gy = 400 * intdiv($days, 146097);
        $days %= 146097;

        if ($days > 36524) {
            $gy += 100 * intdiv(--$days, 36524);
            $days %= 36524;
            if ($days >= 365) {
                $days++;
            }
        }

        $gy += 4 * intdiv($days, 1461);
        $days %= 1461;

        if ($days > 365) {
            $gy += intdiv($days - 1, 365);
            $days = ($days - 1) % 365;
        }

        $gd = $days + 1;
        $leap = ($gy % 4 === 0 && $gy % 100 !== 0) || $gy % 400 === 0;
        $monthLengths = [0, 31, $leap ? 29 : 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];

        $gm = 1;
        while ($gm <= 12 && $gd > $monthLengths[$gm]) {
            $gd -= $monthLengths[$gm];
            $gm++;
        }

        return [$gy, $gm, $gd];
    }

    public static function fromCarbon(CarbonInterface $date): string
    {
        [$jy, $jm, $jd] = self::toJalaliParts((int) $date->format('Y'), (int) $date->format('n'), (int) $date->format('j'));

        return sprintf('%04d/%02d/%02d', $jy, $jm, $jd);
    }

    public static function today(): string
    {
        return self::fromCarbon(now());
    }

    /**
     * ورودی کاربر (با رقم فارسی، جداکننده - یا .) را به قالب استاندارد تبدیل می‌کند.
     */
    public static function normalize(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = trim(strtr($value, array_combine(self::FA_DIGITS, range(0, 9)) + []));
        $value = strtr($value, array_combine(self::AR_DIGITS, range(0, 9)));
        $value = str_replace(['-', '.', ' '], '/', $value);

        if (!preg_match('/^(\d{4})\/(\d{1,2})\/(\d{1,2})$/', $value, $m)) {
            return null;
        }

        $year = (int) $m[1];
        $month = (int) $m[2];
        $day = (int) $m[3];

        if ($year < 1200 || $year > 1700 || $month < 1 || $month > 12 || $day < 1 || $day > 31) {
            return null;
        }

        [$gy, $gm, $gd] = self::toGregorianParts($year, $month, $day);
        if (!checkdate($gm, $gd, $gy)) {
            return null;
        }

        [$ry, $rm, $rd] = self::toJalaliParts($gy, $gm, $gd);
        if ($ry !== $year || $rm !== $month || $rd !== $day) {
            return null;
        }

        return sprintf('%04d/%02d/%02d', $year, $month, $day);
    }

    public static function isValid(?string $value): bool
    {
        return $value !== null && self::normalize($value) !== null;
    }

    public static function compare(?string $a, ?string $b): int
    {
        return strcmp((string) self::normalize($a), (string) self::normalize($b));
    }

    public static function isPast(?string $date): bool
    {
        $normalized = self::normalize($date);

        return $normalized !== null && $normalized < self::today();
    }

    public static function faNum($value): string
    {
        return strtr((string) $value, array_combine(range(0, 9), self::FA_DIGITS));
    }
}

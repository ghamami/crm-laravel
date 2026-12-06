<?php

namespace App\Models;

use App\Support\Jalali;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Brand extends Model
{
    protected $fillable = [
        'name', 'org_code', 'logo', 'payment_type',
        'cash_discount', 'cheque_discount', 'price_change_percent', 'special_discount',
        'monthly_terms', 'cheque_terms', 'is_active', 'current_version',
    ];

    protected $casts = [
        'cash_discount' => 'float',
        'cheque_discount' => 'float',
        'price_change_percent' => 'float',
        'special_discount' => 'float',
        'monthly_terms' => 'array',
        'cheque_terms' => 'array',
        'is_active' => 'boolean',
        'current_version' => 'integer',
    ];

    public function occasions(): HasMany
    {
        return $this->hasMany(BrandOccasion::class)->orderBy('id');
    }

    public function versions(): HasMany
    {
        return $this->hasMany(BrandVersion::class)->orderByDesc('version');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(BrandPolicyLog::class)->latest('id');
    }

    public static function defaultMonthlyTerms(): array
    {
        return [
            'min_purchase' => 0,
            'credit_ceiling' => 0,
            'discount_ladder' => [],
        ];
    }

    public static function defaultChequeTerms(): array
    {
        return [
            'duration_days' => 30,
            'min_purchase' => 0,
            'credit_ceiling' => 0,
            'discount_ladder' => [],
        ];
    }

    public function monthlyTerms(): array
    {
        return array_merge(self::defaultMonthlyTerms(), is_array($this->monthly_terms) ? $this->monthly_terms : []);
    }

    public function chequeTerms(): array
    {
        return array_merge(self::defaultChequeTerms(), is_array($this->cheque_terms) ? $this->cheque_terms : []);
    }

    /**
     * عکس فوری از کل سیاست برند برای نسخه‌بندی و مقایسه.
     */
    public function policySnapshot(): array
    {
        $occasions = $this->relationLoaded('occasions')
            ? $this->occasions
            : $this->occasions()->get();

        return [
            'name' => $this->name,
            'org_code' => $this->org_code,
            'logo' => $this->logo,
            'payment_type' => $this->payment_type,
            'cash_discount' => (float) $this->cash_discount,
            'cheque_discount' => (float) $this->cheque_discount,
            'price_change_percent' => (float) $this->price_change_percent,
            'special_discount' => (float) $this->special_discount,
            'monthly_terms' => $this->monthlyTerms(),
            'cheque_terms' => $this->chequeTerms(),
            'occasions' => $occasions->map->snapshot()->values()->all(),
        ];
    }

    public function toFrontend(): array
    {
        $occasions = $this->relationLoaded('occasions')
            ? $this->occasions
            : $this->occasions()->get();

        return [
            'id' => $this->id,
            'name' => $this->name,
            'orgCode' => $this->org_code,
            'logo' => $this->logo,
            'paymentType' => $this->payment_type,
            'cashDiscount' => (float) $this->cash_discount,
            'chequeDiscount' => (float) $this->cheque_discount,
            'priceChangePercent' => (float) $this->price_change_percent,
            'specialDiscount' => (float) $this->special_discount,
            'monthlyTerms' => $this->monthlyTerms(),
            'chequeTerms' => $this->chequeTerms(),
            'isActive' => (bool) $this->is_active,
            'currentVersion' => (int) $this->current_version,
            'occasions' => $occasions->map->toFrontend()->values()->all(),
            'createdAt' => $this->created_at?->toIso8601String(),
            'updatedAt' => $this->updated_at?->toIso8601String(),
        ];
    }
}

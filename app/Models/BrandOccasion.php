<?php

namespace App\Models;

use App\Support\Jalali;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BrandOccasion extends Model
{
    protected $fillable = [
        'brand_id', 'title', 'discount_percent', 'starts_at_jalali', 'ends_at_jalali', 'is_active',
    ];

    protected $casts = [
        'discount_percent' => 'float',
        'is_active' => 'boolean',
    ];

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function snapshot(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'discount_percent' => (float) $this->discount_percent,
            'starts_at' => $this->starts_at_jalali,
            'ends_at' => $this->ends_at_jalali,
            'is_active' => (bool) $this->is_active,
        ];
    }

    public function toFrontend(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'discountPercent' => (float) $this->discount_percent,
            'startsAt' => $this->starts_at_jalali,
            'endsAt' => $this->ends_at_jalali,
            'isActive' => (bool) $this->is_active,
            'status' => $this->status(),
        ];
    }

    /**
     * مناسبت‌هایی که تاریخ پایانشان گذشته را برای همیشه غیرفعال می‌کند
     * و برای هر غیرفعال‌سازی خودکار یک رکورد در لاگ تغییرات ثبت می‌کند.
     */
    public static function expireStale(): int
    {
        $stale = static::query()
            ->with('brand')
            ->where('is_active', true)
            ->whereNotNull('ends_at_jalali')
            ->where('ends_at_jalali', '<', Jalali::today())
            ->get();

        foreach ($stale as $occasion) {
            $before = $occasion->snapshot();
            $occasion->is_active = false;
            $occasion->save();
            $after = $occasion->snapshot();

            BrandPolicyLog::create([
                'brand_id' => $occasion->brand_id,
                'brand_name' => $occasion->brand?->name,
                'actor_name' => 'سیستم',
                'actor_role' => 'system',
                'action' => 'expire',
                'note' => 'غیرفعال‌سازی خودکار مناسبت پس از تاریخ پایان',
                'before' => ['occasions' => [$before]],
                'after' => ['occasions' => [$after]],
                'changes' => [[
                    'field' => 'occasion.expired.'.$occasion->id,
                    'label' => 'مناسبت «'.$occasion->title.'»',
                    'before' => 'فعال',
                    'after' => 'غیرفعال (پایان یافته در '.$occasion->ends_at_jalali.')',
                ]],
                'ip' => null,
            ]);
        }

        return $stale->count();
    }

    /**
     * وضعیت محاسبه‌شده؛ تاریخ پایان گذشته به‌صورت خودکار «منقضی» می‌شود.
     */
    public function status(): string
    {
        $today = Jalali::today();

        if ($this->ends_at_jalali && $this->ends_at_jalali < $today) {
            return 'expired';
        }

        if ($this->starts_at_jalali && $this->starts_at_jalali > $today) {
            return 'upcoming';
        }

        return $this->is_active ? 'active' : 'disabled';
    }
}

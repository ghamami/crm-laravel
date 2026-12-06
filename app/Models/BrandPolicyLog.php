<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BrandPolicyLog extends Model
{
    protected $fillable = [
        'brand_id', 'brand_name', 'actor_name', 'actor_role',
        'action', 'note', 'before', 'after', 'changes', 'ip',
    ];

    protected $casts = [
        'before' => 'array',
        'after' => 'array',
        'changes' => 'array',
    ];

    public static function actionLabels(): array
    {
        return [
            'create' => 'ایجاد برند',
            'save' => 'ویرایش سیاست',
            'bulk' => 'عملیات گروهی',
            'copy' => 'کپی سیاست',
            'revert' => 'بازگشت به نسخه',
            'logo' => 'تغییر لوگو',
            'expire' => 'غیرفعال‌سازی خودکار',
        ];
    }

    public function actionLabel(): string
    {
        return self::actionLabels()[$this->action] ?? $this->action;
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function toFrontend(): array
    {
        $changes = $this->getAttribute('changes');

        return [
            'id' => $this->id,
            'brandId' => $this->brand_id,
            'brandName' => $this->brand_name,
            'actorName' => $this->actor_name,
            'actorRole' => $this->actor_role,
            'action' => $this->action,
            'actionLabel' => $this->actionLabel(),
            'note' => $this->note,
            'changes' => is_array($changes) ? $changes : [],
            'before' => $this->before,
            'after' => $this->after,
            'ip' => $this->ip,
            'createdAt' => $this->created_at?->toIso8601String(),
        ];
    }
}

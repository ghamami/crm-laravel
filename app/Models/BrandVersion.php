<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BrandVersion extends Model
{
    protected $fillable = [
        'brand_id', 'version', 'action', 'data', 'actor_name', 'actor_role', 'note',
    ];

    protected $casts = [
        'version' => 'integer',
        'data' => 'array',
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

    public function toFrontend(array $changes = []): array
    {
        return [
            'id' => $this->id,
            'version' => (int) $this->version,
            'action' => $this->action,
            'actionLabel' => $this->actionLabel(),
            'actorName' => $this->actor_name,
            'actorRole' => $this->actor_role,
            'note' => $this->note,
            'createdAt' => $this->created_at?->toIso8601String(),
            'data' => $this->data,
            'changes' => $changes,
        ];
    }
}

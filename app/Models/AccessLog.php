<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccessLog extends Model
{
    protected $fillable = [
        'actor_id', 'actor_name', 'actor_role', 'action',
        'target_type', 'target_id', 'target_name',
        'before', 'after', 'changes', 'note', 'ip',
    ];

    protected $casts = [
        'before' => 'array',
        'after' => 'array',
        'changes' => 'array',
    ];

    public static function actionLabels(): array
    {
        return [
            'seed' => 'داده‌ی اولیه',
            'create' => 'ایجاد',
            'save' => 'ویرایش',
            'status' => 'تغییر وضعیت',
            'assign' => 'تخصیص سطح',
            'copy' => 'کپی سطح',
            'delete' => 'حذف',
            'login' => 'ورود',
        ];
    }

    public function actionLabel(): string
    {
        return self::actionLabels()[$this->action] ?? $this->action;
    }

    public static function record(
        array $actor,
        string $action,
        ?string $targetType,
        ?int $targetId,
        ?string $targetName,
        mixed $before,
        mixed $after,
        array $changes,
        ?string $note = null,
        ?string $ip = null
    ): self {
        return static::create([
            'actor_id' => $actor['id'] ?? null,
            'actor_name' => $actor['name'] ?? 'سیستم',
            'actor_role' => $actor['role'] ?? 'system',
            'action' => $action,
            'target_type' => $targetType,
            'target_id' => $targetId,
            'target_name' => $targetName,
            'before' => $before,
            'after' => $after,
            'changes' => $changes,
            'note' => $note,
            'ip' => $ip,
        ]);
    }

    public function toFrontend(): array
    {
        $changes = $this->getAttribute('changes');

        return [
            'id' => $this->id,
            'actorId' => $this->actor_id,
            'actorName' => $this->actor_name,
            'actorRole' => $this->actor_role,
            'action' => $this->action,
            'actionLabel' => $this->actionLabel(),
            'targetType' => $this->target_type,
            'targetId' => $this->target_id,
            'targetName' => $this->target_name,
            'before' => $this->before,
            'after' => $this->after,
            'changes' => is_array($changes) ? $changes : [],
            'note' => $this->note,
            'ip' => $this->ip,
            'createdAt' => $this->created_at?->toIso8601String(),
        ];
    }
}

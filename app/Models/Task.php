<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Task extends Model
{
    protected $fillable = [
        'title', 'description', 'size', 'progress', 'is_done', 'subtasks', 'display_date', 'updated_label', 'completed_at',
    ];

    protected $casts = [
        'progress' => 'integer',
        'is_done' => 'boolean',
        'subtasks' => 'array',
        'completed_at' => 'datetime',
    ];

    public function updates(): HasMany
    {
        return $this->hasMany(TaskUpdate::class)->latest('id');
    }

    public function latestUpdate(): HasOne
    {
        return $this->hasOne(TaskUpdate::class)->latestOfMany();
    }

    public function toFrontend(): array
    {
        $updates = $this->relationLoaded('updates')
            ? $this->updates->take(12)->map->toFrontend()->values()
            : [];

        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description ?? '',
            'size' => $this->size,
            'progress' => (int) $this->progress,
            'isDone' => (bool) $this->is_done,
            'subtasks' => is_array($this->subtasks) ? $this->subtasks : [],
            'date' => $this->display_date ?? $this->created_at?->format('Y/m/d'),
            'updatedAt' => $this->updated_label ?? 'هم‌اکنون',
            'completedAt' => $this->completed_at?->toIso8601String(),
            'lastUpdate' => $this->latestUpdate?->toFrontend(),
            'updates' => $updates,
        ];
    }
}

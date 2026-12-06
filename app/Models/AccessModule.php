<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AccessModule extends Model
{
    protected $fillable = [
        'access_group_id', 'key', 'label', 'description', 'owner_only', 'sort_order',
    ];

    protected $casts = [
        'owner_only' => 'boolean',
    ];

    public function group(): BelongsTo
    {
        return $this->belongsTo(AccessGroup::class, 'access_group_id');
    }

    public function actions(): HasMany
    {
        return $this->hasMany(AccessAction::class)->orderBy('sort_order')->orderBy('id');
    }

    public function toFrontend(): array
    {
        $actions = $this->relationLoaded('actions') ? $this->actions : collect();

        return [
            'id' => $this->id,
            'key' => $this->key,
            'label' => $this->label,
            'description' => $this->description,
            'owner_only' => (bool) $this->owner_only,
            'group_id' => $this->access_group_id,
            'group_key' => $this->relationLoaded('group') ? $this->group?->key : null,
            'actions' => $actions->pluck('label', 'key')->all(),
            'action_items' => $actions->map(fn (AccessAction $action) => [
                'id' => $action->id,
                'key' => $action->key,
                'label' => $action->label,
            ])->values()->all(),
        ];
    }
}

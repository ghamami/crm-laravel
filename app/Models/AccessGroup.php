<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AccessGroup extends Model
{
    protected $fillable = [
        'key', 'label', 'icon', 'description', 'sort_order',
    ];

    public function modules(): HasMany
    {
        return $this->hasMany(AccessModule::class)->orderBy('sort_order')->orderBy('id');
    }

    public function toFrontend(): array
    {
        return [
            'id' => $this->id,
            'key' => $this->key,
            'label' => $this->label,
            'icon' => $this->icon,
            'description' => $this->description,
            'modules' => $this->relationLoaded('modules')
                ? $this->modules->map->toFrontend()->values()
                : [],
        ];
    }
}

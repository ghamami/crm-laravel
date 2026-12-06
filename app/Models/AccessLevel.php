<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AccessLevel extends Model
{
    protected $fillable = [
        'name', 'description', 'permissions', 'is_active', 'created_by',
    ];

    protected $casts = [
        'permissions' => 'array',
        'is_active' => 'boolean',
    ];

    public function experts(): HasMany
    {
        return $this->hasMany(Expert::class);
    }

    public function permissionCount(): int
    {
        $count = 0;

        foreach ((array) $this->permissions as $actions) {
            $count += is_array($actions) ? count($actions) : 0;
        }

        return $count;
    }

    public function toFrontend(): array
    {
        $permissions = is_array($this->permissions) ? $this->permissions : [];

        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'permissions' => $permissions,
            'isActive' => (bool) $this->is_active,
            'expertsCount' => $this->experts_count ?? $this->experts()->count(),
            'permissionCount' => $this->permissionCount(),
            'createdBy' => $this->created_by,
            'createdAt' => $this->created_at?->toIso8601String(),
            'updatedAt' => $this->updated_at?->toIso8601String(),
        ];
    }
}

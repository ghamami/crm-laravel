<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Hash;

class Expert extends Model
{
    protected $fillable = [
        'name', 'mobile', 'username', 'password', 'position',
        'role', 'access_level_id', 'is_active', 'last_login_at',
    ];

    protected $hidden = ['password'];

    protected $casts = [
        'is_active' => 'boolean',
        'last_login_at' => 'datetime',
    ];

    public function accessLevel(): BelongsTo
    {
        return $this->belongsTo(AccessLevel::class);
    }

    public function isOwner(): bool
    {
        return $this->role === 'owner';
    }

    public static function activeOwnersCount(?int $exceptId = null): int
    {
        return static::query()
            ->where('role', 'owner')
            ->where('is_active', true)
            ->when($exceptId, fn ($query) => $query->whereKeyNot($exceptId))
            ->count();
    }

    public function hasAnotherActiveOwner(): bool
    {
        return static::activeOwnersCount($this->id) > 0;
    }

    public function verifyPassword(string $password): bool
    {
        return Hash::check($password, $this->password);
    }

    public function toFrontend(): array
    {
        $level = $this->relationLoaded('accessLevel') ? $this->accessLevel : $this->accessLevel()->first();

        return [
            'id' => $this->id,
            'name' => $this->name,
            'mobile' => $this->mobile,
            'username' => $this->username,
            'position' => $this->position,
            'role' => $this->role,
            'roleLabel' => config('access_control.roles.'.$this->role, $this->role),
            'accessLevelId' => $this->access_level_id,
            'accessLevelName' => $level?->name,
            'accessLevel' => $level?->toFrontend(),
            'isActive' => (bool) $this->is_active,
            'lastLoginAt' => $this->last_login_at?->toIso8601String(),
            'createdAt' => $this->created_at?->toIso8601String(),
            'updatedAt' => $this->updated_at?->toIso8601String(),
        ];
    }
}

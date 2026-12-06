<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccessAction extends Model
{
    protected $fillable = [
        'access_module_id', 'key', 'label', 'sort_order',
    ];

    public function module(): BelongsTo
    {
        return $this->belongsTo(AccessModule::class, 'access_module_id');
    }

    public function toFrontend(): array
    {
        return [
            'id' => $this->id,
            'key' => $this->key,
            'label' => $this->label,
            'module_id' => $this->access_module_id,
            'module_key' => $this->relationLoaded('module') ? $this->module?->key : null,
        ];
    }
}

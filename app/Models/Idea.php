<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Idea extends Model
{
    protected $fillable = ['title', 'description', 'is_done', 'display_date'];

    protected $casts = ['is_done' => 'boolean'];

    public function toFrontend(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description ?? '',
            'isDone' => (bool) $this->is_done,
            'date' => $this->display_date ?? $this->created_at?->format('Y/m/d'),
        ];
    }
}

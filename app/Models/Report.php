<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = ['week_title', 'report_date', 'summary', 'content', 'highlights'];

    protected $casts = ['highlights' => 'array'];

    public function toFrontend(): array
    {
        return [
            'id' => $this->id,
            'weekTitle' => $this->week_title,
            'date' => $this->report_date,
            'summary' => $this->summary,
            'content' => $this->content ?? '',
            'highlights' => is_array($this->highlights) ? $this->highlights : [],
        ];
    }
}

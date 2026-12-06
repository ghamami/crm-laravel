<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerIssue extends Model
{
    protected $fillable = ['customer_name', 'phone', 'issue', 'severity', 'is_resolved', 'display_date'];

    protected $casts = ['is_resolved' => 'boolean'];

    public function toFrontend(): array
    {
        return [
            'id' => $this->id,
            'customerName' => $this->customer_name,
            'phone' => $this->phone ?? '',
            'issue' => $this->issue,
            'severity' => $this->severity,
            'isResolved' => (bool) $this->is_resolved,
            'date' => $this->display_date ?? 'هم‌اکنون',
        ];
    }
}

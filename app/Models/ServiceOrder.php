<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceOrder extends Model
{
    protected $fillable = [
        'room_number',
        'service_type',
        'department',
        'items',
        'total_price',
        'notes',
        'status',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'items' => 'array',
            'total_price' => 'decimal:2',
            'completed_at' => 'datetime',
        ];
    }
}

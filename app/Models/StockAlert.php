<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockAlert extends Model
{
    protected $fillable = [
        'email', 'name', 'make', 'body_type', 'fuel_type',
        'max_price', 'max_mileage', 'year_min', 'notes', 'active',
    ];

    protected $casts = [
        'active' => 'boolean',
        'notified_at' => 'datetime',
    ];
}

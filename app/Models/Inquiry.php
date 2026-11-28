<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inquiry extends Model
{
    protected $fillable = [
        'car_listing_id', 'full_name', 'phone', 'email',
        'message', 'preferred_contact', 'preferred_viewing_date', 'read',
    ];

    protected $casts = [
        'read' => 'boolean',
    ];

    public function carListing(): BelongsTo
    {
        return $this->belongsTo(CarListing::class);
    }
}

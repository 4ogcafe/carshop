<?php

namespace App\Observers;

use App\Models\CarListing;

class CarListingObserver
{
    public function updating(CarListing $car): void
    {
        if ($car->isDirty('status') && $car->status === 'sold' && !$car->sold_at) {
            $car->sold_at = now();
        }
    }
}

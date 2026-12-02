<?php

namespace App\Observers;

use App\Models\CarListing;
use App\Support\StockAlertMatcher;
use Illuminate\Support\Facades\Cache;
use Throwable;

class CarListingObserver
{
    public function updating(CarListing $car): void
    {
        if ($car->isDirty('status') && $car->status === 'sold' && !$car->sold_at) {
            $car->sold_at = now();
        }
    }

    public function saved(CarListing $car): void
    {
        Cache::forget('home:make_counts');
        Cache::forget('home:body_counts');

        $justListed = $car->wasRecentlyCreated
            || $car->wasChanged('published')
            || $car->wasChanged('status')
            || $car->wasChanged('archived_at');

        if ($justListed) {
            try {
                app(StockAlertMatcher::class)->notify($car);
            } catch (Throwable $e) {
                report($e);
            }
        }
    }

    public function deleted(CarListing $car): void
    {
        Cache::forget('home:make_counts');
        Cache::forget('home:body_counts');
    }
}

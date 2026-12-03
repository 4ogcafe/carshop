<?php

namespace App\Observers;

use App\Models\CarListing;
use App\Support\StockAlertMatcher;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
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

        if (is_array($car->photos)) {
            foreach ($car->photos as $photo) {
                if (! is_string($photo) || $photo === '' || preg_match('#^(https?:)?//#i', $photo)) {
                    continue;
                }

                $path = preg_replace('#^/?(?:media|storage)/#', '', ltrim($photo, '/'));
                if ($path !== '' && Storage::disk('public')->exists($path)) {
                    $stillReferenced = CarListing::query()
                        ->where('id', '!=', $car->id)
                        ->where('photos', 'like', '%'.$path.'%')
                        ->exists();

                    if (! $stillReferenced) {
                        Storage::disk('public')->delete($path);
                    }
                }
            }
        }

        if (is_string($car->vehicle_history_pdf) && $car->vehicle_history_pdf !== '') {
            if (Storage::disk('local')->exists($car->vehicle_history_pdf)) {
                Storage::disk('local')->delete($car->vehicle_history_pdf);
            }
        }
    }
}

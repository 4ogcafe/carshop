<?php

namespace App\Support;

use App\Models\CarListing;
use App\Models\StockAlert;
use App\Notifications\StockMatch;
use Illuminate\Support\Facades\DB;

class StockAlertMatcher
{
    public function notify(CarListing $car): void
    {
        if (! $car->published || $car->status !== 'available' || $car->archived_at !== null) {
            return;
        }

        StockAlert::query()
            ->where('active', true)
            ->where(function ($query) use ($car) {
                $query->whereNull('make')->orWhere('make', '')->orWhere('make', $car->make);
            })
            ->where(function ($query) use ($car) {
                $query->whereNull('body_type')->orWhere('body_type', '')->orWhere('body_type', $car->body_type);
            })
            ->where(function ($query) use ($car) {
                $query->whereNull('fuel_type')->orWhere('fuel_type', '')->orWhere('fuel_type', $car->fuel_type);
            })
            ->when($car->price, fn ($query) => $query->where(function ($query) use ($car) {
                $query->whereNull('max_price')->orWhere('max_price', '>=', $car->price);
            }))
            ->when($car->mileage, fn ($query) => $query->where(function ($query) use ($car) {
                $query->whereNull('max_mileage')->orWhere('max_mileage', '>=', $car->mileage);
            }))
            ->when($car->year, fn ($query) => $query->where(function ($query) use ($car) {
                $query->whereNull('year_min')->orWhere('year_min', '<=', $car->year);
            }))
            ->whereNotExists(function ($query) use ($car) {
                $query->select(DB::raw(1))
                    ->from('stock_alert_sends')
                    ->whereColumn('stock_alert_sends.stock_alert_id', 'stock_alerts.id')
                    ->where('stock_alert_sends.car_listing_id', $car->id);
            })
            ->orderBy('id')
            ->each(function (StockAlert $alert) use ($car) {
                if (! ShopMail::send($alert->email, new StockMatch($alert, $car))) {
                    return;
                }

                DB::table('stock_alert_sends')->insert([
                    'stock_alert_id' => $alert->id,
                    'car_listing_id' => $car->id,
                    'sent_at' => now(),
                ]);
            });
    }
}

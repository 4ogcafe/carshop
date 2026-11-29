<?php

namespace App\Http\Controllers;

use App\Models\StockAlert;
use App\Notifications\StockAlertConfirmation;
use App\Notifications\StockAlertReceived;
use App\Support\ShopMail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StockAlertController extends Controller
{
    public function store(Request $request, string $locale): RedirectResponse
    {
        $validated = $request->validate([
            'email'       => 'required|email|max:255',
            'name'        => 'nullable|string|max:100',
            'make'        => 'nullable|string|max:100',
            'body_type'   => 'nullable|string|max:100',
            'fuel_type'   => 'nullable|string|max:50',
            'max_price'   => 'nullable|integer|min:0',
            'max_mileage' => 'nullable|integer|min:0',
            'year_min'    => 'nullable|integer|min:1990|max:2030',
            'notes'       => 'nullable|string|max:500',
        ]);

        $alert = StockAlert::create($validated);

        ShopMail::sendShop(new StockAlertReceived($alert));
        ShopMail::send($alert->email, new StockAlertConfirmation($alert, $locale));

        return redirect()->back()->with('alert_success', true);
    }
}

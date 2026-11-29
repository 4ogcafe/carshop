<?php

namespace App\Http\Controllers;

use App\Models\CarListing;
use App\Notifications\InquiryConfirmation;
use App\Notifications\InquiryReceived;
use App\Support\ShopMail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function store(Request $request, string $locale, CarListing $car): RedirectResponse
    {
        abort_unless($car->published && $car->archived_at === null, 404);

        $validated = $request->validate([
            'full_name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'message' => 'nullable|string|max:2000',
            'preferred_contact' => 'required|in:phone,email,line',
            'preferred_viewing_date' => 'nullable|string|max:100',
        ]);

        $inquiry = $car->inquiries()->create($validated);

        ShopMail::sendShop(new InquiryReceived($inquiry));
        ShopMail::send($inquiry->email, new InquiryConfirmation($inquiry, $locale));

        return redirect()->back()->with('success', true);
    }
}

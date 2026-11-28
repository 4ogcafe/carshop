<?php

namespace App\Http\Controllers;

use App\Models\CarListing;
use App\Models\Inquiry;
use App\Notifications\InquiryReceived;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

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

        Notification::route('mail', config('bakuri.inquiry_email'))
            ->route('line_notify', config('bakuri.line_notify_token'))
            ->notify(new InquiryReceived($inquiry));

        return redirect()->back()->with('success', true);
    }
}

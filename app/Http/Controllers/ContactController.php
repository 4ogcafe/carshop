<?php

namespace App\Http\Controllers;

use App\Notifications\ContactConfirmation;
use App\Notifications\ContactReceived;
use App\Support\ShopMail;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ContactController extends Controller
{
    public function index(string $locale): Response
    {
        return Inertia::render('Contact');
    }

    public function store(Request $request, string $locale): RedirectResponse
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:255',
            'phone'   => 'nullable|string|max:20',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|max:3000',
        ]);

        ShopMail::sendShop(new ContactReceived($validated));
        ShopMail::send($validated['email'], new ContactConfirmation($validated, $locale));

        return redirect()->back()->with('success', true);
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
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

        $to = config('bakuri.inquiry_email');
        if ($to) {
            Mail::raw(
                implode("\n", [
                    "【バクリモーター】お問い合わせ",
                    "",
                    "お名前: {$validated['name']}",
                    "メール: {$validated['email']}",
                    "電話: " . ($validated['phone'] ?? '未記入'),
                    "件名: {$validated['subject']}",
                    "",
                    $validated['message'],
                ]),
                fn ($mail) => $mail->to($to)->subject('【バクリモーター】'.str_replace(["\r", "\n"], '', $validated['subject']))
            );
        }

        return redirect()->back()->with('success', true);
    }
}

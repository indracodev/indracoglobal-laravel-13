<?php

namespace App\Http\Controllers;

use App\Http\Requests\Public\StoreContactMessageRequest;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;

class ContactSubmissionController extends Controller
{
    public function store(StoreContactMessageRequest $request): RedirectResponse
    {
        ContactMessage::query()->create($request->validated());

        return back()->with(
            'contact_success',
            app()->getLocale() === 'en'
                ? 'Thank you! Your message has been sent successfully.'
                : 'Terima kasih! Pesan Anda telah berhasil dikirim.',
        );
    }
}

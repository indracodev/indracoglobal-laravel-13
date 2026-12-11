<?php

namespace App\Http\Controllers;

use App\Http\Requests\Public\StoreNewsletterRequest;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;

class NewsletterSubscriptionController extends Controller
{
    public function store(StoreNewsletterRequest $request): RedirectResponse
    {
        $email = strtolower(trim($request->string('email')->toString()));

        NewsletterSubscriber::query()->updateOrCreate(
            ['email' => $email],
            [
                'locale' => app()->getLocale(),
                'subscribed_at' => now(),
            ],
        );

        return back()->with(
            'newsletter_success',
            app()->getLocale() === 'en'
                ? 'Thank you for subscribing to our newsletter.'
                : 'Terima kasih telah berlangganan buletin kami.',
        );
    }
}

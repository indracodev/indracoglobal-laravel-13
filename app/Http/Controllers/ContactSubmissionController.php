<?php

namespace App\Http\Controllers;

use App\Http\Requests\Public\StoreContactMessageRequest;
use App\Models\ContactMessage;
use App\Support\SiteData;
use Illuminate\Http\RedirectResponse;

class ContactSubmissionController extends Controller
{
    public function store(StoreContactMessageRequest $request): RedirectResponse
    {
        ContactMessage::query()->create($request->validated());
        SiteData::clearUnreadMessagesCache();

        return back()->with('contact_success', __('ui.contact.success'));
    }
}

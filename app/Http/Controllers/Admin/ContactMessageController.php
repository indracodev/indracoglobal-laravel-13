<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Support\SiteData;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function index(): View
    {
        return view('admin.contact-messages.index', [
            'messages' => ContactMessage::query()
                ->latest()
                ->paginate(20),
        ]);
    }

    public function show(ContactMessage $contactMessage): View
    {
        if (! $contactMessage->is_read) {
            $contactMessage->forceFill([
                'is_read' => true,
                'read_at' => now(),
            ])->save();

            SiteData::clearUnreadMessagesCache();
        }

        return view('admin.contact-messages.show', [
            'message' => $contactMessage,
        ]);
    }

    public function destroy(ContactMessage $contactMessage): RedirectResponse
    {
        $contactMessage->delete();
        SiteData::clearUnreadMessagesCache();

        return redirect()
            ->route('admin.contact-messages.index')
            ->with('success', 'Pesan kontak berhasil dihapus.');
    }
}

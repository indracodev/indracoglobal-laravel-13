<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Support\SiteData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim($request->string('q')->toString());
        $status = $request->string('status')->toString();

        $query = ContactMessage::query()->latest();

        if ($status === 'unread') {
            $query->where('is_read', false);
        } elseif ($status === 'read') {
            $query->where('is_read', true);
        } else {
            $status = '';
        }

        if ($search !== '') {
            $escaped = addcslashes(mb_strtolower($search, 'UTF-8'), '%_\\');
            $pattern = '%'.$escaped.'%';
            $query->where(static function ($sub) use ($pattern): void {
                $sub->whereRaw('LOWER(name) LIKE ?', [$pattern])
                    ->orWhereRaw('LOWER(email) LIKE ?', [$pattern])
                    ->orWhereRaw('LOWER(title) LIKE ?', [$pattern]);
            });
        }

        return view('admin.contact-messages.index', [
            'messages' => $query->paginate(20)->withQueryString(),
            'search' => $search,
            'selectedStatus' => $status,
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

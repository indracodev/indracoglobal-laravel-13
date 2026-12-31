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
    /**
     * @var list<int>
     */
    public const array PER_PAGE_OPTIONS = [15, 25, 50, 100];

    private const int DEFAULT_PER_PAGE = 25;

    public function index(Request $request): View
    {
        $search = trim($request->string('q')->toString());
        $status = $request->string('status')->toString();
        $rawPerPage = $request->integer('per_page', self::DEFAULT_PER_PAGE);
        $perPage = in_array($rawPerPage, self::PER_PAGE_OPTIONS, true) ? $rawPerPage : self::DEFAULT_PER_PAGE;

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
            'messages' => $query->paginate($perPage)->withQueryString(),
            'search' => $search,
            'selectedStatus' => $status,
            'perPage' => $perPage,
            'perPageOptions' => self::PER_PAGE_OPTIONS,
            'defaultPerPage' => self::DEFAULT_PER_PAGE,
            'unreadTotal' => ContactMessage::query()->where('is_read', false)->count(),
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

    public function markAllRead(): RedirectResponse
    {
        $updated = ContactMessage::query()
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        SiteData::clearUnreadMessagesCache();

        $message = $updated > 0
            ? "{$updated} pesan kontak ditandai sudah dibaca."
            : 'Semua pesan kontak sudah dalam status dibaca.';

        return redirect()
            ->route('admin.contact-messages.index')
            ->with('success', $message);
    }

    public function markUnread(ContactMessage $contactMessage): RedirectResponse
    {
        $contactMessage->forceFill([
            'is_read' => false,
            'read_at' => null,
        ])->save();

        SiteData::clearUnreadMessagesCache();

        return redirect()
            ->route('admin.contact-messages.index')
            ->with('success', 'Pesan kontak ditandai belum dibaca.');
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

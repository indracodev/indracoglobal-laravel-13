<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class NewsletterSubscriberController extends Controller
{
    public function index(): View
    {
        return view('admin.subscribers.index', [
            'subscribers' => NewsletterSubscriber::query()
                ->latest('subscribed_at')
                ->orderByDesc('id')
                ->paginate(25),
        ]);
    }

    public function export(): StreamedResponse
    {
        $filename = 'indraco-newsletter-subscribers-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(static function (): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fputcsv($handle, ['Email', 'Bahasa', 'Tanggal Berlangganan'], ',', '"', '');

            NewsletterSubscriber::query()
                ->orderByDesc('subscribed_at')
                ->orderByDesc('id')
                ->chunk(200, static function ($subscribers) use ($handle): void {
                    foreach ($subscribers as $subscriber) {
                        $row = [
                            self::sanitizeCsvCell((string) $subscriber->email),
                            self::sanitizeCsvCell(strtoupper((string) $subscriber->locale)),
                            self::sanitizeCsvCell($subscriber->subscribed_at?->format('Y-m-d H:i:s') ?? ''),
                        ];

                        fputcsv($handle, $row, ',', '"', '');
                    }
                });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function destroy(NewsletterSubscriber $subscriber): RedirectResponse
    {
        $subscriber->delete();

        return redirect()
            ->route('admin.subscribers.index')
            ->with('success', 'Subscriber buletin berhasil dihapus.');
    }

    private static function sanitizeCsvCell(string $value): string
    {
        if (preg_match('/^[=+\-@\t\r\n]/', ltrim($value)) === 1) {
            return "'".$value;
        }

        return $value;
    }
}

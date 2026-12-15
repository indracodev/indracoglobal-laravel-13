<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class NewsletterSubscriberController extends Controller
{
    public function index(Request $request): View
    {
        $selectedLocale = $this->resolveLocaleFilter($request);

        $localeCounts = NewsletterSubscriber::query()
            ->selectRaw('locale, COUNT(*) as total')
            ->groupBy('locale')
            ->pluck('total', 'locale');

        $idCount = (int) ($localeCounts['id'] ?? 0);
        $enCount = (int) ($localeCounts['en'] ?? 0);

        return view('admin.subscribers.index', [
            'subscribers' => $this->filteredQuery($selectedLocale)
                ->latest('subscribed_at')
                ->orderByDesc('id')
                ->paginate(25)
                ->withQueryString(),
            'selectedLocale' => $selectedLocale,
            'counts' => [
                'all' => $idCount + $enCount,
                'id' => $idCount,
                'en' => $enCount,
            ],
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $selectedLocale = $this->resolveLocaleFilter($request);
        $suffix = $selectedLocale !== null ? '-'.$selectedLocale : '';
        $filename = 'indraco-newsletter-subscribers'.$suffix.'-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($selectedLocale): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fputcsv($handle, ['Surel', 'Bahasa', 'Tanggal Berlangganan'], ',', '"', '');

            foreach (
                $this->filteredQuery($selectedLocale)
                    ->orderByDesc('subscribed_at')
                    ->orderByDesc('id')
                    ->cursor() as $subscriber
            ) {
                $row = [
                    self::sanitizeCsvCell((string) $subscriber->email),
                    self::sanitizeCsvCell(strtoupper((string) $subscriber->locale)),
                    self::sanitizeCsvCell($subscriber->subscribed_at?->format('Y-m-d H:i:s') ?? ''),
                ];

                fputcsv($handle, $row, ',', '"', '');
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function emails(Request $request): JsonResponse
    {
        $selectedLocale = $this->resolveLocaleFilter($request);

        $emails = $this->filteredQuery($selectedLocale)
            ->orderByDesc('subscribed_at')
            ->orderByDesc('id')
            ->pluck('email')
            ->values()
            ->all();

        return response()->json([
            'count' => count($emails),
            'emails' => $emails,
        ]);
    }

    public function destroy(NewsletterSubscriber $subscriber): RedirectResponse
    {
        $subscriber->delete();

        return redirect()
            ->route('admin.subscribers.index')
            ->with('success', 'Pelanggan buletin berhasil dihapus.');
    }

    private function resolveLocaleFilter(Request $request): ?string
    {
        $locale = $request->query('locale');

        return is_string($locale) && in_array($locale, ['id', 'en'], true) ? $locale : null;
    }

    /**
     * @return Builder<NewsletterSubscriber>
     */
    private function filteredQuery(?string $locale): Builder
    {
        return NewsletterSubscriber::query()
            ->when($locale !== null, static fn (Builder $query) => $query->where('locale', $locale));
    }

    private static function sanitizeCsvCell(string $value): string
    {
        if (preg_match('/^[=+\-@\t\r\n]/', ltrim($value)) === 1) {
            return "'".$value;
        }

        return $value;
    }
}

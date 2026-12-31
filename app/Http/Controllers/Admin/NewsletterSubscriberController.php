<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use App\Support\CsvHelper;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class NewsletterSubscriberController extends Controller
{
    /**
     * @var list<int>
     */
    public const array PER_PAGE_OPTIONS = [15, 25, 50, 100];

    private const int DEFAULT_PER_PAGE = 25;

    private const int MAX_COPY_EMAILS = 5000;

    public function index(Request $request): View
    {
        $selectedLocale = $this->resolveLocaleFilter($request);
        $search = trim($request->string('q')->toString());
        $rawPerPage = $request->integer('per_page', self::DEFAULT_PER_PAGE);
        $perPage = in_array($rawPerPage, self::PER_PAGE_OPTIONS, true) ? $rawPerPage : self::DEFAULT_PER_PAGE;

        $localeCounts = NewsletterSubscriber::query()
            ->selectRaw('locale, COUNT(*) as total')
            ->groupBy('locale')
            ->pluck('total', 'locale');

        $idCount = (int) ($localeCounts['id'] ?? 0);
        $enCount = (int) ($localeCounts['en'] ?? 0);

        return view('admin.subscribers.index', [
            'subscribers' => $this->filteredQuery($selectedLocale, $search)
                ->latest('subscribed_at')
                ->orderByDesc('id')
                ->paginate($perPage)
                ->withQueryString(),
            'selectedLocale' => $selectedLocale,
            'search' => $search,
            'perPage' => $perPage,
            'perPageOptions' => self::PER_PAGE_OPTIONS,
            'defaultPerPage' => self::DEFAULT_PER_PAGE,
            'counts' => [
                'all' => (int) $localeCounts->sum(),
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

            fwrite($handle, CsvHelper::UTF8_BOM);
            CsvHelper::writeRow($handle, ['Surel', 'Bahasa', 'Tanggal Berlangganan']);

            foreach (
                $this->filteredQuery($selectedLocale)
                    ->orderByDesc('subscribed_at')
                    ->orderByDesc('id')
                    ->cursor() as $subscriber
            ) {
                CsvHelper::writeRow($handle, [
                    (string) $subscriber->email,
                    strtoupper((string) $subscriber->locale),
                    $subscriber->subscribed_at?->format('Y-m-d H:i:s') ?? '',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }

    public function emails(Request $request): JsonResponse
    {
        $selectedLocale = $this->resolveLocaleFilter($request);

        $fetched = $this->filteredQuery($selectedLocale)
            ->orderByDesc('subscribed_at')
            ->orderByDesc('id')
            ->limit(self::MAX_COPY_EMAILS + 1)
            ->pluck('email');

        $truncated = $fetched->count() > self::MAX_COPY_EMAILS;
        $emails = $fetched->take(self::MAX_COPY_EMAILS)->values()->all();

        return response()->json([
            'count' => count($emails),
            'truncated' => $truncated,
            'emails' => $emails,
        ], 200, [
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }

    public function destroy(Request $request, NewsletterSubscriber $subscriber): RedirectResponse
    {
        $subscriber->delete();

        $selectedLocale = $this->resolveLocaleFilter($request);
        $rawPerPage = $request->integer('per_page', self::DEFAULT_PER_PAGE);
        $perPage = in_array($rawPerPage, self::PER_PAGE_OPTIONS, true) && $rawPerPage !== self::DEFAULT_PER_PAGE
            ? $rawPerPage
            : null;

        return redirect()
            ->route('admin.subscribers.index', array_filter([
                'locale' => $selectedLocale,
                'per_page' => $perPage,
            ]))
            ->with('success', 'Pelanggan buletin berhasil dihapus.');
    }

    private function resolveLocaleFilter(Request $request): ?string
    {
        $locale = $request->input('locale', $request->query('locale'));

        return is_string($locale) && in_array($locale, ['id', 'en'], true) ? $locale : null;
    }

    /**
     * @return Builder<NewsletterSubscriber>
     */
    private function filteredQuery(?string $locale, string $search = ''): Builder
    {
        return NewsletterSubscriber::query()
            ->when($locale !== null, static fn (Builder $query) => $query->where('locale', $locale))
            ->when($search !== '', static function (Builder $query) use ($search): void {
                $escaped = addcslashes(mb_strtolower($search, 'UTF-8'), '%_\\');
                $query->whereRaw('LOWER(email) LIKE ?', ['%'.$escaped.'%']);
            });
    }
}

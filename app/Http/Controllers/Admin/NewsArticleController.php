<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsArticle;
use App\Support\MediaUploader;
use App\Support\SiteData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class NewsArticleController extends Controller
{
    /**
     * @var list<int>
     */
    public const array PER_PAGE_OPTIONS = [15, 25, 50, 100];

    private const int DEFAULT_PER_PAGE = 15;

    public function index(Request $request): View
    {
        $search = trim($request->string('q')->toString());
        $status = $request->string('status')->toString();
        $rawPerPage = $request->integer('per_page', self::DEFAULT_PER_PAGE);
        $perPage = in_array($rawPerPage, self::PER_PAGE_OPTIONS, true) ? $rawPerPage : self::DEFAULT_PER_PAGE;

        $query = NewsArticle::query()
            ->orderByDesc('published_at')
            ->orderByDesc('id');

        if ($status === 'published') {
            $query->where('is_published', true);
        } elseif ($status === 'draft') {
            $query->where('is_published', false);
        } else {
            $status = '';
        }

        if ($search !== '') {
            $escaped = addcslashes(mb_strtolower($search, 'UTF-8'), '%_\\');
            $pattern = '%'.$escaped.'%';
            $query->where(static function ($sub) use ($pattern): void {
                $sub->whereRaw('LOWER(slug) LIKE ?', [$pattern])
                    ->orWhereRaw('LOWER(COALESCE(title, \'\')) LIKE ?', [$pattern]);
            });
        }

        return view('admin.news.index', [
            'articles' => $query->paginate($perPage)->withQueryString(),
            'search' => $search,
            'selectedStatus' => $status,
            'perPage' => $perPage,
            'perPageOptions' => self::PER_PAGE_OPTIONS,
            'defaultPerPage' => self::DEFAULT_PER_PAGE,
        ]);
    }

    public function create(Request $request): View
    {
        $duplicateId = $request->integer('duplicate');
        $duplicateSource = $duplicateId > 0 ? NewsArticle::query()->find($duplicateId) : null;

        if ($duplicateSource instanceof NewsArticle) {
            $article = $duplicateSource->replicate(['slug', 'image', 'views_count']);
            $article->slug = null;
            $article->image = null;
            $article->views_count = 0;
            $article->published_at = now()->toDateString();
            $article->is_published = false;
            $duplicateSourceLabel = $duplicateSource->translated('title', 'id');
        } else {
            $article = new NewsArticle([
                'published_at' => now()->toDateString(),
                'is_published' => true,
            ]);
            $duplicateSourceLabel = null;
        }

        return view('admin.news.form', [
            'article' => $article,
            'duplicateSourceLabel' => $duplicateSourceLabel,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateData($request);

        MediaUploader::commit([
            'image' => [
                'file' => $request->file('image'),
                'directory' => 'news',
                'selected' => $request->input('image_selected'),
            ],
        ], static function (array $paths) use ($validated): void {
            NewsArticle::query()->create(array_merge($validated, $paths));
        });

        SiteData::clearCache();

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita & acara berhasil ditambahkan.');
    }

    public function edit(NewsArticle $news): View
    {
        return view('admin.news.form', [
            'article' => $news,
        ]);
    }

    public function update(Request $request, NewsArticle $news): RedirectResponse
    {
        $validated = $this->validateData($request, $news);

        MediaUploader::commit([
            'image' => [
                'file' => $request->file('image'),
                'directory' => 'news',
                'previous' => $news->image,
                'remove' => $request->boolean('remove_image'),
                'selected' => $request->input('image_selected'),
            ],
        ], static function (array $paths) use ($news, $validated): void {
            $news->update(array_merge($validated, $paths));
        });

        SiteData::clearCache();

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita & acara berhasil diperbarui.');
    }

    public function destroy(NewsArticle $news): RedirectResponse
    {
        $image = $news->image;

        $news->delete();

        MediaUploader::deleteIfManaged($image);
        SiteData::clearCache();

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita & acara berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateData(Request $request, ?NewsArticle $article = null): array
    {
        $slugInput = trim($request->string('slug')->toString());
        $titleId = trim($request->string('title_id')->toString());
        $computedSlug = $slugInput !== ''
            ? Str::slug($slugInput)
            : rtrim(Str::substr(Str::slug($titleId), 0, 160), '-');
        $request->merge(['slug' => $computedSlug]);

        $validated = $request->validate([
            'slug' => ['required', 'string', 'max:160', Rule::unique('news_articles', 'slug')->ignore($article?->id)],
            'title_id' => ['required', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'excerpt_id' => ['nullable', 'string', 'max:1000'],
            'excerpt_en' => ['nullable', 'string', 'max:1000'],
            'body_id' => ['required', 'string', 'max:50000'],
            'body_en' => ['nullable', 'string', 'max:50000'],
            'published_at' => ['required', 'date'],
            'image' => MediaUploader::imageValidationRules(),
            'is_published' => ['nullable', 'boolean'],
        ]);

        return [
            'slug' => $validated['slug'],
            'title' => [
                'id' => $validated['title_id'],
                'en' => $validated['title_en'] ?? '',
            ],
            'excerpt' => [
                'id' => $validated['excerpt_id'] ?? '',
                'en' => $validated['excerpt_en'] ?? '',
            ],
            'body' => [
                'id' => $validated['body_id'],
                'en' => $validated['body_en'] ?? '',
            ],
            'published_at' => $validated['published_at'],
            'is_published' => $request->boolean('is_published'),
        ];
    }
}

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
    public function index(): View
    {
        return view('admin.news.index', [
            'articles' => NewsArticle::query()
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.news.form', [
            'article' => new NewsArticle([
                'published_at' => now()->toDateString(),
                'is_published' => true,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateData($request);

        MediaUploader::commit([
            'image' => ['file' => $request->file('image'), 'directory' => 'news'],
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
            'image' => ['file' => $request->file('image'), 'directory' => 'news', 'previous' => $news->image],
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
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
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

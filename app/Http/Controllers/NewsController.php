<?php

namespace App\Http\Controllers;

use App\Models\NewsArticle;
use App\Support\SiteAnalytics;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    /**
     * Allowed items-per-page options for the public news sidebar list.
     *
     * @var list<int>
     */
    public const array PER_PAGE_OPTIONS = [5, 6, 7, 8, 9, 10];

    public const int DEFAULT_PER_PAGE = 5;

    public function index(Request $request, ?string $locale = null, ?string $slug = null): View
    {
        $requestedPerPage = $request->integer('per_page', self::DEFAULT_PER_PAGE);
        $perPage = in_array($requestedPerPage, self::PER_PAGE_OPTIONS, true)
            ? $requestedPerPage
            : self::DEFAULT_PER_PAGE;

        $articles = NewsArticle::published()
            ->paginate($perPage)
            ->withQueryString();

        $featured = $slug !== null
            ? NewsArticle::published()->where('slug', $slug)->firstOrFail()
            : $articles->first();

        if ($featured !== null) {
            SiteAnalytics::recordNewsView($request, $featured);
        }

        return view('pages.news', [
            'articles' => $articles,
            'featured' => $featured,
            'perPage' => $perPage,
            'perPageOptions' => self::PER_PAGE_OPTIONS,
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\NewsArticle;
use App\Support\SiteAnalytics;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(Request $request, ?string $locale = null, ?string $slug = null): View
    {
        $articles = NewsArticle::published()->paginate(5)->withQueryString();

        $featured = $slug !== null
            ? NewsArticle::published()->where('slug', $slug)->firstOrFail()
            : $articles->first();

        if ($featured !== null) {
            SiteAnalytics::recordNewsView($request, $featured);
        }

        return view('pages.news', [
            'articles' => $articles,
            'featured' => $featured,
        ]);
    }
}

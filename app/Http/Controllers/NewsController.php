<?php

namespace App\Http\Controllers;

use App\Models\NewsArticle;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(?string $locale = null, ?string $slug = null): View
    {
        $articles = NewsArticle::published()->paginate(5)->withQueryString();

        $featured = $slug !== null
            ? NewsArticle::published()->where('slug', $slug)->firstOrFail()
            : $articles->first();

        return view('pages.news', [
            'articles' => $articles,
            'featured' => $featured,
        ]);
    }
}

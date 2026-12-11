<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\View\View;

class StaticPageController extends Controller
{
    public function privacy(): View
    {
        return view('pages.privacy', [
            'page' => Page::query()->where('slug', 'privacy')->where('is_active', true)->first(),
        ]);
    }

    public function terms(): View
    {
        return view('pages.terms', [
            'page' => Page::query()->where('slug', 'terms')->where('is_active', true)->first(),
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Support\SiteData;
use Illuminate\View\View;

class StaticPageController extends Controller
{
    public function privacy(): View
    {
        return view('pages.privacy', [
            'page' => SiteData::page('privacy'),
        ]);
    }

    public function terms(): View
    {
        return view('pages.terms', [
            'page' => SiteData::page('terms'),
        ]);
    }
}

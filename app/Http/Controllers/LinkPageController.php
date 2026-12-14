<?php

namespace App\Http\Controllers;

use App\Support\SiteData;
use Illuminate\View\View;

class LinkPageController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.links', [
            'links' => SiteData::siteLinks(),
        ]);
    }
}

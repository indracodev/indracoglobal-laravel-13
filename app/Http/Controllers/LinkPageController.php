<?php

namespace App\Http\Controllers;

use App\Models\SiteLink;
use App\Support\SiteAnalytics;
use App\Support\SiteData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LinkPageController extends Controller
{
    public function index(): View
    {
        return view('pages.links', [
            'links' => SiteData::siteLinks(),
        ]);
    }

    public function redirect(Request $request, string $locale, SiteLink $siteLink): RedirectResponse
    {
        abort_unless($siteLink->is_active, 404);

        $scheme = strtolower((string) parse_url($siteLink->url, PHP_URL_SCHEME));
        abort_unless(in_array($scheme, ['http', 'https'], true), 404);

        SiteAnalytics::recordLinkClick($request, $siteLink);

        return redirect()->away($siteLink->url);
    }
}

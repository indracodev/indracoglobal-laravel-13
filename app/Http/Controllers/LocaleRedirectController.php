<?php

namespace App\Http\Controllers;

use App\Support\LocaleDetector;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LocaleRedirectController extends Controller
{
    public function home(Request $request): RedirectResponse
    {
        return redirect()
            ->route('home', ['locale' => LocaleDetector::detect($request)])
            ->header('Cache-Control', 'private, no-store')
            ->header('Vary', 'Accept-Language, Cookie');
    }

    public function links(Request $request): RedirectResponse
    {
        return redirect()
            ->route('links', ['locale' => LocaleDetector::detect($request)])
            ->header('Cache-Control', 'private, no-store')
            ->header('Vary', 'Accept-Language, Cookie');
    }
}

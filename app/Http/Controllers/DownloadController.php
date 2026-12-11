<?php

namespace App\Http\Controllers;

use App\Models\Download;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DownloadController extends Controller
{
    public function index(): View
    {
        $downloads = Download::active()->get();

        return view('pages.downloads', [
            'downloads' => $downloads,
        ]);
    }

    public function file(string $locale, Download $download): StreamedResponse
    {
        $path = $download->file_path;

        abort_unless(
            $download->is_active
            && is_string($path)
            && $path !== ''
            && ! str_contains($path, '..')
            && ! str_contains($path, "\0"),
            404,
        );

        abort_unless(Storage::disk('public')->exists($path), 404);

        $extension = pathinfo($path, PATHINFO_EXTENSION) ?: 'pdf';
        $filename = Str::slug($download->title.'-'.$download->slug).'.'.$extension;

        return Storage::disk('public')->download($path, $filename);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Download;
use App\Support\SiteAnalytics;
use Illuminate\Http\Request;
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

    public function file(Request $request, string $locale, Download $download): StreamedResponse
    {
        $path = $download->file_path;

        abort_unless(
            $download->is_active
            && is_string($path)
            && $path !== ''
            && str_starts_with($path, 'downloads/files/')
            && ! str_contains($path, '..')
            && ! str_contains($path, '\\')
            && ! str_contains($path, "\0"),
            404,
        );

        $disk = match (true) {
            Storage::disk('local')->exists($path) => 'local',
            Storage::disk('public')->exists($path) => 'public',
            default => null,
        };

        abort_if($disk === null, 404);

        $extension = pathinfo($path, PATHINFO_EXTENSION) ?: 'pdf';
        $filename = Str::slug($download->title.'-'.$download->slug).'.'.$extension;

        SiteAnalytics::recordDownload($request, $download);

        return Storage::disk($disk)->download($path, $filename);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Support\CatalogSpreadsheetService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

class CatalogSpreadsheetController extends Controller
{
    private const string PREVIEW_SESSION_KEY = 'admin_catalog_spreadsheet_preview';

    public function index(Request $request): View
    {
        $previewData = $request->session()->get(self::PREVIEW_SESSION_KEY);

        return view('admin.catalog-spreadsheet.index', [
            'stats' => [
                'brands' => Brand::query()->count(),
                'variants' => ProductVariant::query()->count(),
                'products' => Product::query()->count(),
            ],
            'previewState' => is_array($previewData) ? $previewData : null,
        ]);
    }

    public function export(): BinaryFileResponse
    {
        $tempPath = CatalogSpreadsheetService::exportToTempXlsx();
        $filename = 'indraco-katalog-produk-'.now()->format('Y-m-d').'.xlsx';

        return response()
            ->download($tempPath, $filename, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Cache-Control' => 'private, no-store, max-age=0',
            ])
            ->deleteFileAfterSend(true);
    }

    public function preview(Request $request): RedirectResponse
    {
        $request->validate([
            'spreadsheet' => ['required', 'file', 'max:5120', 'extensions:xlsx,ods'],
        ], [
            'spreadsheet.required' => 'Pilih berkas Excel (.xlsx) atau LibreOffice Calc (.ods) terlebih dahulu.',
            'spreadsheet.max' => 'Ukuran berkas maksimal 5 MB.',
            'spreadsheet.extensions' => 'Format berkas harus .xlsx atau .ods.',
        ]);

        $file = $request->file('spreadsheet');
        if ($file === null) {
            return redirect()
                ->route('admin.catalog-spreadsheet.index')
                ->with('error', 'Berkas spreadsheet tidak terbaca.');
        }

        $realPath = $file->getRealPath();
        $ext = strtolower($file->getClientOriginalExtension());

        // Verifikasi magic bytes ZIP (PK..) karena .xlsx & .ods keduanya kontainer ZIP standar
        $header = ($realPath !== false && is_file($realPath)) ? @file_get_contents($realPath, false, null, 0, 4) : false;
        if (! is_string($header) || ! str_starts_with($header, "PK\x03\x04")) {
            return redirect()
                ->route('admin.catalog-spreadsheet.index')
                ->with('error', 'Isi berkas bukan file .xlsx atau .ods yang valid.');
        }

        try {
            $preview = CatalogSpreadsheetService::previewImport($realPath, $ext);
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->route('admin.catalog-spreadsheet.index')
                ->with('error', 'Gagal membaca berkas spreadsheet. Pastikan berkas tidak rusak dan tidak diproteksi kata sandi.');
        }

        $request->session()->put(self::PREVIEW_SESSION_KEY, [
            'token' => Str::random(32),
            'filename' => $file->getClientOriginalName(),
            'uploaded_at' => now()->format('d/m/Y H:i'),
            'preview' => $preview,
        ]);

        return redirect()->route('admin.catalog-spreadsheet.index');
    }

    public function commit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'preview_token' => ['required', 'string', 'max:64'],
        ]);

        $state = $request->session()->get(self::PREVIEW_SESSION_KEY);
        if (! is_array($state) || ! hash_equals((string) ($state['token'] ?? ''), $validated['preview_token'])) {
            return redirect()
                ->route('admin.catalog-spreadsheet.index')
                ->with('error', 'Sesi pratinjau impor sudah kedaluwarsa. Silakan unggah ulang berkas spreadsheet.');
        }

        $preview = $state['preview'] ?? null;
        if (! is_array($preview) || ($preview['errors'] ?? []) !== []) {
            return redirect()
                ->route('admin.catalog-spreadsheet.index')
                ->with('error', 'Pratinjau masih mengandung kesalahan validasi sehingga belum dapat diterapkan.');
        }

        $counts = CatalogSpreadsheetService::commitPreview($preview);
        $request->session()->forget(self::PREVIEW_SESSION_KEY);

        $summaryParts = [];
        if (($counts['brands_created'] ?? 0) > 0) {
            $summaryParts[] = $counts['brands_created'].' merek baru';
        }
        if (($counts['brands_updated'] ?? 0) > 0) {
            $summaryParts[] = $counts['brands_updated'].' merek diperbarui';
        }
        if ($counts['variants_created'] > 0) {
            $summaryParts[] = $counts['variants_created'].' varian baru';
        }
        if ($counts['variants_updated'] > 0) {
            $summaryParts[] = $counts['variants_updated'].' varian diperbarui';
        }
        if ($counts['products_created'] > 0) {
            $summaryParts[] = $counts['products_created'].' SKU baru';
        }
        if ($counts['products_updated'] > 0) {
            $summaryParts[] = $counts['products_updated'].' SKU diperbarui';
        }

        $message = $summaryParts !== []
            ? 'Impor katalog selesai: '.implode(', ', $summaryParts).' (seluruh gambar produk tetap aman).'
            : 'Tidak ada perubahan data yang perlu diterapkan.';

        return redirect()
            ->route('admin.catalog-spreadsheet.index')
            ->with('success', $message);
    }

    public function cancel(Request $request): RedirectResponse
    {
        $request->session()->forget(self::PREVIEW_SESSION_KEY);

        return redirect()
            ->route('admin.catalog-spreadsheet.index')
            ->with('success', 'Pratinjau impor dibatalkan. Tidak ada data yang diubah.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vcard;
use App\Support\MediaUploader;
use App\Support\QrCode;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VcardController extends Controller
{
    /**
     * @var list<int>
     */
    public const array PER_PAGE_OPTIONS = [12, 24, 48];

    public function index(Request $request): View
    {
        $search = trim($request->string('q')->toString());
        $status = $request->string('status')->toString();
        $rawPerPage = (int) $request->input('per_page', 12);
        $perPage = in_array($rawPerPage, self::PER_PAGE_OPTIONS, true) ? $rawPerPage : 12;

        $query = Vcard::query()->orderByDesc('id');

        if ($search !== '') {
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search);
            $like = '%'.$escaped.'%';
            $query->where(static function ($q) use ($like): void {
                $q->where('full_name', 'like', $like)
                    ->orWhere('short_name', 'like', $like)
                    ->orWhere('job_title', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('phone', 'like', $like)
                    ->orWhere('slug', 'like', $like);
            });
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        } else {
            $status = '';
        }

        $vcards = $query->paginate($perPage)->withQueryString();

        $summary = Vcard::query()
            ->selectRaw('COUNT(*) as total_count, SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active_count, COALESCE(SUM(views_count), 0) as total_views')
            ->first();

        return view('admin.vcards.index', [
            'vcards' => $vcards,
            'search' => $search,
            'selectedStatus' => $status,
            'perPage' => $perPage,
            'perPageOptions' => self::PER_PAGE_OPTIONS,
            'totalCount' => (int) ($summary?->total_count ?? 0),
            'activeCount' => (int) ($summary?->active_count ?? 0),
            'totalViews' => (int) ($summary?->total_views ?? 0),
        ]);
    }

    public function create(Request $request): View
    {
        $duplicateId = $request->integer('duplicate');
        $duplicateSource = $duplicateId > 0 ? Vcard::query()->find($duplicateId) : null;

        if ($duplicateSource instanceof Vcard) {
            $vcard = $duplicateSource->replicate(['slug', 'photo', 'views_count']);
            $vcard->slug = null;
            $vcard->photo = null;
            $vcard->views_count = 0;
            $vcard->is_active = true;
            $duplicateSourceLabel = $duplicateSource->full_name;
        } else {
            $vcard = new Vcard;
            $vcard->is_active = true;
            $duplicateSourceLabel = null;
        }

        return view('admin.vcards.form', [
            'vcard' => $vcard,
            'duplicateSourceLabel' => $duplicateSourceLabel,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateVcard($request);

        MediaUploader::commit(
            [
                'photo' => [
                    'file' => $request->file('photo'),
                    'directory' => MediaUploader::VCARD_MEDIA_DIRECTORY,
                ],
            ],
            static function (array $paths) use ($data): void {
                Vcard::query()->create([
                    'short_name' => $data['short_name'],
                    'full_name' => $data['full_name'],
                    'job_title' => $data['job_title'],
                    'email' => $data['email'],
                    'phone' => $data['phone'],
                    'slug' => $data['slug'],
                    'is_active' => $data['is_active'],
                    'photo' => $paths['photo'],
                ]);
            },
        );

        return redirect()
            ->route('admin.vcards.index')
            ->with('success', 'vCard karyawan berhasil ditambahkan.');
    }

    public function edit(Vcard $vcard): View
    {
        return view('admin.vcards.form', [
            'vcard' => $vcard,
        ]);
    }

    public function update(Request $request, Vcard $vcard): RedirectResponse
    {
        $data = $this->validateVcard($request, $vcard);

        MediaUploader::commit(
            [
                'photo' => [
                    'file' => $request->file('photo'),
                    'directory' => MediaUploader::VCARD_MEDIA_DIRECTORY,
                    'previous' => $vcard->photo,
                    'remove' => $request->boolean('remove_photo'),
                ],
            ],
            static function (array $paths) use ($vcard, $data): void {
                $vcard->update([
                    'short_name' => $data['short_name'],
                    'full_name' => $data['full_name'],
                    'job_title' => $data['job_title'],
                    'email' => $data['email'],
                    'phone' => $data['phone'],
                    'slug' => $data['slug'],
                    'is_active' => $data['is_active'],
                    'photo' => $paths['photo'],
                ]);
            },
        );

        return redirect()
            ->route('admin.vcards.index')
            ->with('success', 'Data vCard karyawan berhasil diperbarui.');
    }

    public function updateStatus(Request $request, Vcard $vcard): JsonResponse
    {
        $validated = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        $vcard->is_active = (bool) $validated['is_active'];
        $vcard->save();

        return response()->json([
            'ok' => true,
            'is_active' => $vcard->is_active,
            'message' => $vcard->is_active ? 'vCard diaktifkan.' : 'vCard dinonaktifkan.',
        ]);
    }

    public function qrSvg(Request $request, Vcard $vcard): Response
    {
        $svg = QrCode::svg($vcard->publicUrl());
        $safeSlug = preg_replace('/[^a-z0-9\-]/', '', strtolower($vcard->slug)) ?: 'vcard';
        $disposition = $request->boolean('download') ? 'attachment' : 'inline';

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml; charset=UTF-8',
            'Content-Disposition' => $disposition.'; filename="qr-vcard-'.$safeSlug.'.svg"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }

    public function destroy(Request $request, Vcard $vcard): RedirectResponse
    {
        $photo = $vcard->photo;
        $vcard->delete();

        MediaUploader::deleteIfManaged($photo, 'public');

        $query = array_filter(
            $request->only(['q', 'status', 'per_page']),
            static fn (mixed $v): bool => is_string($v) && trim($v) !== '',
        );

        return redirect()
            ->route('admin.vcards.index', $query)
            ->with('success', 'vCard karyawan berhasil dihapus.');
    }

    /**
     * @return array{
     *   short_name: string,
     *   full_name: string,
     *   job_title: string,
     *   email: string,
     *   phone: string,
     *   slug: string,
     *   is_active: bool
     * }
     */
    private function validateVcard(Request $request, ?Vcard $vcard = null): array
    {
        $stripNewlines = static fn (string $value): string => trim(preg_replace('/[\r\n]+/', ' ', $value) ?? '');
        $rawSlug = $stripNewlines($request->string('slug')->toString());
        $fallbackName = $stripNewlines($request->string('short_name')->toString());
        $normalizedSlug = Str::slug($rawSlug !== '' ? $rawSlug : $fallbackName);

        $request->merge([
            'short_name' => $fallbackName,
            'full_name' => $stripNewlines($request->string('full_name')->toString()),
            'job_title' => $stripNewlines($request->string('job_title')->toString()),
            'phone' => $stripNewlines($request->string('phone')->toString()),
            'slug' => $normalizedSlug,
            'email' => strtolower($stripNewlines($request->string('email')->toString())),
        ]);

        $slugRule = Rule::unique('vcards', 'slug');
        if ($vcard !== null) {
            $slugRule = $slugRule->ignore($vcard->id);
        }

        $validated = $request->validate([
            'short_name' => ['required', 'string', 'max:100'],
            'full_name' => ['required', 'string', 'max:160'],
            'job_title' => ['required', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:191'],
            'phone' => ['required', 'string', 'max:40', 'regex:/^(?=.*\d)[0-9+\-\s()]+$/'],
            'slug' => ['required', 'string', 'max:80', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slugRule],
            'is_active' => ['required', 'boolean'],
            'photo' => MediaUploader::imageValidationRules(),
            'remove_photo' => ['nullable', 'boolean'],
        ], [
            'slug.required' => 'Link Name (slug) wajib diisi.',
            'slug.regex' => 'Link Name hanya boleh berisi huruf kecil, angka, dan tanda hubung (-).',
            'slug.unique' => 'Link Name ini sudah dipakai oleh vCard lain.',
            'phone.regex' => 'Nomor HP hanya boleh berisi angka, spasi, tanda +, -, atau tanda kurung.',
        ]);

        return [
            'short_name' => trim((string) $validated['short_name']),
            'full_name' => trim((string) $validated['full_name']),
            'job_title' => trim((string) $validated['job_title']),
            'email' => (string) $validated['email'],
            'phone' => trim((string) $validated['phone']),
            'slug' => (string) $validated['slug'],
            'is_active' => (bool) $validated['is_active'],
        ];
    }
}

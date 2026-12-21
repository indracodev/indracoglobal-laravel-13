<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Support\MediaUploader;
use App\Support\SiteData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    /**
     * Display order for setting groups in the admin settings page.
     * Legacy 'sales' group is managed via the dedicated Sales Contacts CRUD.
     *
     * @var list<string>
     */
    private const array GROUP_ORDER = [
        'company',
        'branding',
        'seo',
        'structural',
        'notifications',
    ];

    public function index(): View
    {
        $grouped = SiteSetting::query()
            ->whereNotIn('group', ['sales', 'media'])
            ->orderBy('sort_order')
            ->get()
            ->groupBy('group');

        $orderedGroups = collect();
        foreach (self::GROUP_ORDER as $groupName) {
            if ($grouped->has($groupName)) {
                $orderedGroups->put($groupName, $grouped->get($groupName));
            }
        }
        foreach ($grouped as $groupName => $items) {
            if (! $orderedGroups->has($groupName)) {
                $orderedGroups->put($groupName, $items);
            }
        }

        return view('admin.settings.index', [
            'settingGroups' => $orderedGroups,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $settings = SiteSetting::query()
            ->where('group', '!=', 'sales')
            ->get()
            ->keyBy('key');

        // Normalisasi GA4 ID ke huruf besar sebelum validasi
        if (is_array($request->input('settings')) && array_key_exists('google_analytics_id', $request->input('settings'))) {
            $mergedSettings = $request->input('settings');
            $mergedSettings['google_analytics_id'] = strtoupper(trim((string) ($mergedSettings['google_analytics_id'] ?? '')));
            $request->merge(['settings' => $mergedSettings]);
        }

        $rules = [];
        $messages = [
            'settings.google_analytics_id.regex' => 'Format ID Google Analytics 4 harus berupa G-XXXXXXXXXX (6–12 karakter alfanumerik).',
            'settings.google_site_verification.regex' => 'Token verifikasi Google hanya boleh berisi huruf, angka, tanda hubung (-), atau garis bawah (_).',
            'settings.youtube_hero_id.regex' => 'ID video YouTube harus tepat 11 karakter (huruf, angka, -, atau _).',
        ];

        foreach ($settings as $key => $setting) {
            if ($this->isMediaSetting($setting)) {
                $rules["images.{$key}"] = match ($key) {
                    'site_favicon' => MediaUploader::imageValidationRules(allowIco: true, maxKb: 512),
                    default => MediaUploader::imageValidationRules(),
                };
                $rules["reset_images.{$key}"] = ['nullable', 'boolean'];

                continue;
            }

            if ($setting->is_translatable) {
                $rules["settings.{$key}.id"] = ['nullable', 'string', 'max:2000'];
                $rules["settings.{$key}.en"] = ['nullable', 'string', 'max:2000'];
            } else {
                $fieldRule = match (true) {
                    $key === 'default_theme' => ['sometimes', 'required', 'string', 'in:light,dark,auto'],
                    $key === 'theme_control_style' => ['sometimes', 'required', 'string', 'in:toggle,dropdown'],
                    $key === 'default_locale' => ['sometimes', 'required', 'string', 'in:id,en,auto'],
                    $key === 'admin_idle_timeout_minutes' => ['sometimes', 'required', 'string', 'in:0,5,15,30,60,120'],
                    $key === 'contact_notify_enabled' => ['sometimes', 'required', 'string', 'in:0,1'],
                    $key === 'media_max_dimension' => ['sometimes', 'required', 'integer', 'min:600', 'max:2400'],
                    $key === 'media_wide_max_dimension' => ['sometimes', 'required', 'integer', 'min:1200', 'max:2560'],
                    $key === 'media_target_max_kb' => ['sometimes', 'required', 'string', 'in:300,500,750,1000'],
                    $key === 'media_upload_max_mb' => ['sometimes', 'required', 'string', 'in:2,4,6,8'],
                    $key === 'youtube_hero_id' => ['nullable', 'string', 'regex:/^[A-Za-z0-9_-]{11}$/'],
                    $key === 'google_site_verification' => ['nullable', 'string', 'min:10', 'max:128', 'regex:/^[A-Za-z0-9_-]+$/'],
                    $key === 'google_analytics_id' => ['nullable', 'string', 'max:32', 'regex:/^G-[A-Z0-9]{6,12}$/'],
                    $setting->type === 'email' => ['nullable', 'email', 'max:255'],
                    $setting->type === 'url' => ['nullable', 'url:http,https', 'max:500'],
                    default => ['nullable', 'string', 'max:1000'],
                };
                $rules["settings.{$key}"] = $fieldRule;
            }
        }

        $validated = $request->validate($rules, $messages);
        $submitted = $validated['settings'] ?? [];
        $resetImages = $request->input('reset_images', []);
        $selectedImages = $request->input('selected_images', []);

        $uploads = [];
        foreach ($settings as $key => $setting) {
            if (! $this->isMediaSetting($setting)) {
                continue;
            }

            $currentPath = $setting->resolvedValue(null, '');
            $profile = match ($key) {
                'site_favicon' => MediaUploader::PROFILE_ORIGINAL,
                'seo_og_image', 'logo_main_light' => MediaUploader::PROFILE_PRESERVE_FORMAT,
                'auth_bg_image' => MediaUploader::PROFILE_WIDE,
                default => MediaUploader::PROFILE_STANDARD,
            };

            $uploads[$key] = [
                'file' => $request->file("images.{$key}"),
                'directory' => 'branding',
                'previous' => $currentPath !== '' ? $currentPath : null,
                'remove' => is_array($resetImages) && ! empty($resetImages[$key]),
                'selected' => is_array($selectedImages) && is_string($selectedImages[$key] ?? null) ? $selectedImages[$key] : null,
                'allow_ico' => $key === 'site_favicon',
                'profile' => $profile,
            ];
        }

        MediaUploader::commit($uploads, static function (array $resolvedPaths) use ($settings, $submitted): void {
            DB::transaction(static function () use ($settings, $submitted, $resolvedPaths): void {
                foreach ($settings as $key => $setting) {
                    if (array_key_exists($key, $resolvedPaths)) {
                        $nextPath = $resolvedPaths[$key] ?? '';
                        if ($nextPath !== $setting->resolvedValue(null, '')) {
                            $setting->update([
                                'value' => ['value' => $nextPath],
                            ]);
                        }

                        continue;
                    }

                    if (! array_key_exists($key, $submitted)) {
                        continue;
                    }

                    $raw = $submitted[$key];

                    if ($setting->is_translatable) {
                        $setting->update([
                            'value' => [
                                'id' => is_array($raw) ? trim((string) ($raw['id'] ?? '')) : '',
                                'en' => is_array($raw) ? trim((string) ($raw['en'] ?? '')) : '',
                            ],
                        ]);
                    } else {
                        $setting->update([
                            'value' => ['value' => is_scalar($raw) ? trim((string) $raw) : ''],
                        ]);
                    }
                }
            });
        });

        SiteData::clearCache();

        $activeTab = $request->string('active_tab')->toString();
        $redirectParams = in_array($activeTab, self::GROUP_ORDER, true) ? ['tab' => $activeTab] : [];

        return redirect()
            ->route('admin.settings.index', $redirectParams)
            ->with('success', 'Pengaturan situs berhasil diperbarui.');
    }

    private function isMediaSetting(SiteSetting $setting): bool
    {
        return in_array($setting->type, ['image', 'icon'], true);
    }
}

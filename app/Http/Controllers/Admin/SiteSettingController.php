<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Support\SiteData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    public function index(): View
    {
        $settings = SiteSetting::query()
            ->orderBy('sort_order')
            ->get()
            ->groupBy('group');

        return view('admin.settings.index', [
            'settingGroups' => $settings,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $settings = SiteSetting::query()->get()->keyBy('key');
        $rules = [];

        foreach ($settings as $key => $setting) {
            if ($setting->is_translatable) {
                $rules["settings.{$key}.id"] = ['nullable', 'string', 'max:2000'];
                $rules["settings.{$key}.en"] = ['nullable', 'string', 'max:2000'];
            } else {
                $fieldRule = match (true) {
                    $key === 'default_theme' => ['required', 'string', 'in:light,dark,auto'],
                    $key === 'theme_control_style' => ['required', 'string', 'in:toggle,dropdown'],
                    $key === 'default_locale' => ['required', 'string', 'in:id,en,auto'],
                    $key === 'admin_idle_timeout_minutes' => ['required', 'string', 'in:0,5,15,30,60,120'],
                    $key === 'youtube_hero_id' => ['nullable', 'string', 'regex:/^[A-Za-z0-9_-]{11}$/'],
                    $setting->type === 'email' => ['nullable', 'email', 'max:255'],
                    $setting->type === 'url' => ['nullable', 'url:http,https', 'max:500'],
                    default => ['nullable', 'string', 'max:1000'],
                };
                $rules["settings.{$key}"] = $fieldRule;
            }
        }

        $validated = $request->validate($rules);
        $submitted = $validated['settings'] ?? [];

        DB::transaction(function () use ($settings, $submitted): void {
            foreach ($settings as $key => $setting) {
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

        SiteData::clearCache();

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Pengaturan situs berhasil diperbarui.');
    }
}

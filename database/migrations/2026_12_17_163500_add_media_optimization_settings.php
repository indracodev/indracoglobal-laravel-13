<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('site_settings')) {
            return;
        }

        $now = now();
        $settings = [
            ['group' => 'media', 'key' => 'media_max_dimension', 'value' => ['value' => '1200'], 'is_translatable' => false, 'type' => 'number', 'sort_order' => 60],
            ['group' => 'media', 'key' => 'media_wide_max_dimension', 'value' => ['value' => '1920'], 'is_translatable' => false, 'type' => 'number', 'sort_order' => 61],
            ['group' => 'media', 'key' => 'media_target_max_kb', 'value' => ['value' => '500'], 'is_translatable' => false, 'type' => 'select', 'sort_order' => 62],
            ['group' => 'media', 'key' => 'media_upload_max_mb', 'value' => ['value' => '4'], 'is_translatable' => false, 'type' => 'select', 'sort_order' => 63],
        ];

        foreach ($settings as $setting) {
            if (! DB::table('site_settings')->where('key', $setting['key'])->exists()) {
                DB::table('site_settings')->insert([
                    'group' => $setting['group'],
                    'key' => $setting['key'],
                    'value' => json_encode($setting['value'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                    'is_translatable' => $setting['is_translatable'],
                    'type' => $setting['type'],
                    'sort_order' => $setting['sort_order'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('site_settings')) {
            return;
        }

        DB::table('site_settings')->whereIn('key', [
            'media_max_dimension',
            'media_wide_max_dimension',
            'media_target_max_kb',
            'media_upload_max_mb',
        ])->delete();
    }
};

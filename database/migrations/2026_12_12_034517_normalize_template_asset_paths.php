<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tables and media columns that may contain legacy "template/assets/" paths.
     *
     * @var array<string, list<string>>
     */
    private array $targets = [
        'online_stores' => ['logo_light', 'logo_dark'],
        'career_portals' => ['logo_light', 'logo_dark'],
        'factories' => ['image'],
        'brands' => ['logo_light', 'logo_dark', 'icon'],
        'product_variants' => ['image'],
        'products' => ['image'],
        'product_banners' => ['image'],
        'foodservice_items' => ['image'],
        'equipment_categories' => ['image'],
        'equipment_items' => ['image'],
        'downloads' => ['cover_image'],
        'news_articles' => ['image'],
    ];

    public function up(): void
    {
        foreach ($this->targets as $table => $columns) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            foreach ($columns as $column) {
                if (! Schema::hasColumn($table, $column)) {
                    continue;
                }

                DB::table($table)
                    ->where($column, 'like', 'template/assets/%')
                    ->update([
                        $column => DB::raw("REPLACE({$column}, 'template/assets/', 'assets/')"),
                    ]);
            }
        }
    }

    public function down(): void
    {
        // One-way path normalization from deprecated public/template/assets/ to public/assets/.
    }
};

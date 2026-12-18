<?php

use App\Models\Brand;
use Database\Seeders\NonSupressoCatalogSyncSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('brands') || ! Schema::hasTable('product_variants') || ! Schema::hasTable('products')) {
            return;
        }

        if (! Brand::query()->where('slug', 'balicafe')->exists()) {
            return;
        }

        (new NonSupressoCatalogSyncSeeder)->run();
    }

    public function down(): void
    {
        // Data katalog hasil sinkronisasi tidak dihapus otomatis agar suntingan admin tetap aman.
    }
};

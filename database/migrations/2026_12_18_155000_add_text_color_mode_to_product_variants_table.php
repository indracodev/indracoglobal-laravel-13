<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('product_variants') || Schema::hasColumn('product_variants', 'text_color_mode')) {
            return;
        }

        Schema::table('product_variants', static function (Blueprint $table): void {
            $table->string('text_color_mode', 16)->nullable()->after('color_hex');
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('product_variants') || ! Schema::hasColumn('product_variants', 'text_color_mode')) {
            return;
        }

        Schema::table('product_variants', static function (Blueprint $table): void {
            $table->dropColumn('text_color_mode');
        });
    }
};

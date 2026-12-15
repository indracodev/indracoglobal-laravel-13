<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_links', function (Blueprint $table): void {
            $table->unsignedBigInteger('clicks_count')->default(0)->after('is_active');
        });

        Schema::create('daily_search_queries', function (Blueprint $table): void {
            $table->id();
            $table->date('search_date')->index();
            $table->string('query', 100);
            $table->string('locale', 5)->default('id');
            $table->unsignedBigInteger('searches')->default(0);
            $table->unsignedInteger('last_results_count')->default(0);
            $table->timestamps();

            $table->unique(['search_date', 'query', 'locale']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_search_queries');

        Schema::table('site_links', function (Blueprint $table): void {
            $table->dropColumn('clicks_count');
        });
    }
};

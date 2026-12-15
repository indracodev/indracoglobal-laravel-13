<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_page_views', function (Blueprint $table): void {
            $table->id();
            $table->date('visit_date')->index();
            $table->string('route_name', 100);
            $table->string('locale', 5)->default('id');
            $table->unsignedBigInteger('views')->default(0);
            $table->unsignedBigInteger('unique_visitors')->default(0);
            $table->timestamps();

            $table->unique(['visit_date', 'route_name', 'locale']);
        });

        Schema::table('news_articles', function (Blueprint $table): void {
            $table->unsignedBigInteger('views_count')->default(0)->after('is_published');
        });

        Schema::table('downloads', function (Blueprint $table): void {
            $table->unsignedBigInteger('downloads_count')->default(0)->after('file_path');
        });
    }

    public function down(): void
    {
        Schema::table('downloads', function (Blueprint $table): void {
            $table->dropColumn('downloads_count');
        });

        Schema::table('news_articles', function (Blueprint $table): void {
            $table->dropColumn('views_count');
        });

        Schema::dropIfExists('daily_page_views');
    }
};

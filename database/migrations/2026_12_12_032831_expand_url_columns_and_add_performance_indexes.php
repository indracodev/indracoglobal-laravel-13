<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('social_links', function (Blueprint $table): void {
            $table->string('url', 500)->nullable()->change();
        });

        Schema::table('online_stores', function (Blueprint $table): void {
            $table->string('url', 500)->nullable()->change();
        });

        Schema::table('career_portals', function (Blueprint $table): void {
            $table->string('url', 500)->nullable()->change();
        });

        Schema::table('factories', function (Blueprint $table): void {
            $table->string('maps_url', 500)->nullable()->change();
        });

        Schema::table('products', function (Blueprint $table): void {
            $table->index(['brand_id', 'is_active', 'sort_order'], 'products_brand_active_sort_idx');
            $table->index(['product_variant_id', 'is_active', 'sort_order'], 'products_variant_active_sort_idx');
        });

        Schema::table('product_variants', function (Blueprint $table): void {
            $table->index(['brand_collection_id', 'is_active', 'sort_order'], 'product_variants_collection_active_sort_idx');
        });

        Schema::table('newsletter_subscribers', function (Blueprint $table): void {
            $table->index(['subscribed_at', 'id'], 'newsletter_subscribers_subscribed_idx');
        });
    }

    public function down(): void
    {
        Schema::table('newsletter_subscribers', function (Blueprint $table): void {
            $table->dropIndex('newsletter_subscribers_subscribed_idx');
        });

        Schema::table('product_variants', function (Blueprint $table): void {
            $table->dropIndex('product_variants_collection_active_sort_idx');
        });

        Schema::table('products', function (Blueprint $table): void {
            $table->dropIndex('products_brand_active_sort_idx');
            $table->dropIndex('products_variant_active_sort_idx');
        });

        Schema::table('factories', function (Blueprint $table): void {
            $table->string('maps_url', 255)->nullable()->change();
        });

        Schema::table('career_portals', function (Blueprint $table): void {
            $table->string('url', 255)->nullable()->change();
        });

        Schema::table('online_stores', function (Blueprint $table): void {
            $table->string('url', 255)->nullable()->change();
        });

        Schema::table('social_links', function (Blueprint $table): void {
            $table->string('url', 255)->nullable()->change();
        });
    }
};

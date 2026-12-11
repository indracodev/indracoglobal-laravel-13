<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_categories', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 100)->unique();
            $table->json('name');
            $table->string('display_group', 32)->default('other'); // coffee | other
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['display_group', 'is_active', 'sort_order']);
        });

        Schema::create('packaging_types', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 100)->unique();
            $table->json('name');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });

        Schema::create('grammages', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 100)->unique();
            $table->string('label', 64);
            $table->unsignedInteger('grams')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });

        Schema::create('brands', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('product_category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('slug', 100)->unique();
            $table->string('name', 120);
            $table->string('layout_type', 32)->default('standard'); // supresso | standard
            $table->json('description')->nullable();
            $table->string('logo_light')->nullable();
            $table->string('logo_dark')->nullable();
            $table->json('mega_menu_thumbnails')->nullable(); // 3 gambar khusus mega-menu (terpisah dari foto produk)
            $table->string('store_url')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });

        Schema::create('brand_collections', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('brand_id')->constrained()->cascadeOnDelete();
            $table->string('slug', 100);
            $table->json('name');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['brand_id', 'slug']);
            $table->index(['brand_id', 'is_active', 'sort_order']);
        });

        Schema::create('product_variants', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('brand_id')->constrained()->cascadeOnDelete();
            $table->foreignId('brand_collection_id')->nullable()->constrained()->nullOnDelete();
            $table->string('slug', 120);
            $table->json('name');
            $table->string('color_hex', 20)->nullable();
            $table->string('circle_image')->nullable();
            $table->string('map_image')->nullable();
            $table->json('description')->nullable();
            $table->json('taste_notes')->nullable();
            $table->json('acidity_label')->nullable();
            $table->decimal('acidity_score', 3, 1)->nullable();
            $table->json('body_label')->nullable();
            $table->decimal('body_score', 3, 1)->nullable();
            $table->string('roast_level', 100)->nullable();
            $table->json('ingredient')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['brand_id', 'slug']);
            $table->index(['brand_id', 'is_active', 'sort_order']);
        });

        Schema::create('products', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('brand_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_variant_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('packaging_type_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('grammage_id')->nullable()->constrained()->nullOnDelete();
            $table->string('slug', 160);
            $table->json('name');
            $table->json('pack_label')->nullable();
            $table->string('image')->nullable();
            $table->string('buy_url')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['brand_id', 'slug']);
            $table->index(['is_active', 'sort_order']);
        });

        Schema::create('product_banners', function (Blueprint $table): void {
            $table->id();
            $table->json('title');
            $table->json('description')->nullable();
            $table->string('image')->nullable();
            $table->string('buy_url')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_banners');
        Schema::dropIfExists('products');
        Schema::dropIfExists('product_variants');
        Schema::dropIfExists('brand_collections');
        Schema::dropIfExists('brands');
        Schema::dropIfExists('grammages');
        Schema::dropIfExists('packaging_types');
        Schema::dropIfExists('product_categories');
    }
};

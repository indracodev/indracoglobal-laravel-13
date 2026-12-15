<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_types', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('product_category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('slug', 100)->unique();
            $table->json('name');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
            $table->index(['product_category_id', 'is_active', 'sort_order']);
        });

        Schema::table('products', function (Blueprint $table): void {
            $table->foreignId('product_category_id')
                ->nullable()
                ->after('brand_id')
                ->constrained()
                ->nullOnDelete();

            $table->foreignId('product_type_id')
                ->nullable()
                ->after('product_variant_id')
                ->constrained()
                ->nullOnDelete();

            $table->json('name')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('product_type_id');
            $table->dropConstrainedForeignId('product_category_id');
        });

        Schema::dropIfExists('product_types');
    }
};

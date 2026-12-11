<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table): void {
            $table->id();
            $table->string('group', 64)->index();
            $table->string('key', 100)->unique();
            $table->json('value')->nullable();
            $table->boolean('is_translatable')->default(false);
            $table->string('type', 32)->default('text');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('social_links', function (Blueprint $table): void {
            $table->id();
            $table->string('platform', 50)->unique();
            $table->string('name', 100);
            $table->string('url')->nullable();
            $table->text('icon_svg')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });

        Schema::create('online_stores', function (Blueprint $table): void {
            $table->id();
            $table->string('type', 32); // official | marketplace
            $table->string('slug', 100)->unique();
            $table->string('name', 120);
            $table->string('url')->nullable();
            $table->string('logo_light')->nullable();
            $table->string('logo_dark')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['type', 'is_active', 'sort_order']);
        });

        Schema::create('career_portals', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 100)->unique();
            $table->string('name', 120);
            $table->string('url')->nullable();
            $table->string('logo_light')->nullable();
            $table->string('logo_dark')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });

        Schema::create('factories', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 100)->unique();
            $table->string('company_name', 160);
            $table->json('subtitle');
            $table->json('address');
            $table->string('maps_url')->nullable();
            $table->string('image')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('factories');
        Schema::dropIfExists('career_portals');
        Schema::dropIfExists('online_stores');
        Schema::dropIfExists('social_links');
        Schema::dropIfExists('site_settings');
    }
};

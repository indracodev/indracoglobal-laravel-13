<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vcards', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->string('short_name', 100);
            $table->string('full_name', 160)->index();
            $table->string('job_title', 160);
            $table->string('email', 191);
            $table->string('phone', 40);
            $table->string('photo', 255)->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedBigInteger('views_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vcards');
    }
};

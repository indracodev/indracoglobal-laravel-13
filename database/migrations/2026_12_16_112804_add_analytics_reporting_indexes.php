<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contact_messages', function (Blueprint $table): void {
            $table->index('created_at', 'contact_messages_created_at_idx');
        });

        Schema::table('newsletter_subscribers', function (Blueprint $table): void {
            $table->index(['locale', 'subscribed_at', 'id'], 'newsletter_subscribers_locale_subscribed_idx');
        });

        Schema::table('news_articles', function (Blueprint $table): void {
            $table->index(['is_published', 'views_count'], 'news_articles_published_views_idx');
        });
    }

    public function down(): void
    {
        Schema::table('news_articles', function (Blueprint $table): void {
            $table->dropIndex('news_articles_published_views_idx');
        });

        Schema::table('newsletter_subscribers', function (Blueprint $table): void {
            $table->dropIndex('newsletter_subscribers_locale_subscribed_idx');
        });

        Schema::table('contact_messages', function (Blueprint $table): void {
            $table->dropIndex('contact_messages_created_at_idx');
        });
    }
};

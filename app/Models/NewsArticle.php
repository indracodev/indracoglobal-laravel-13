<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['slug', 'title', 'excerpt', 'body', 'image', 'published_at', 'is_published'])]
class NewsArticle extends Model
{
    use HasTranslations;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'title' => 'array',
            'excerpt' => 'array',
            'body' => 'array',
            'published_at' => 'date',
            'is_published' => 'boolean',
            'views_count' => 'integer',
        ];
    }

    #[Scope]
    protected function published(Builder $query): Builder
    {
        return $query
            ->where('is_published', true)
            ->where(static function (Builder $sub): void {
                $sub->whereNull('published_at')
                    ->orWhereDate('published_at', '<=', today());
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id');
    }
}

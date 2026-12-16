<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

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
            'is_published' => 'boolean',
            'views_count' => 'integer',
        ];
    }

    /**
     * Store YYYY-MM-DD strings in DB while returning Carbon instances on read for index-friendly DATE comparisons.
     *
     * @return Attribute<Carbon|null, string|\DateTimeInterface|null>
     */
    protected function publishedAt(): Attribute
    {
        return Attribute::make(
            get: static fn (mixed $value): ?Carbon => $value !== null && $value !== ''
                ? Carbon::parse($value)->startOfDay()
                : null,
            set: static fn (mixed $value): ?string => $value !== null && $value !== ''
                ? Carbon::parse($value)->toDateString()
                : null,
        );
    }

    #[Scope]
    protected function published(Builder $query): Builder
    {
        return $query
            ->where('is_published', true)
            ->where(static function (Builder $sub): void {
                $sub->whereNull('published_at')
                    ->orWhere('published_at', '<=', today()->toDateString());
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id');
    }
}

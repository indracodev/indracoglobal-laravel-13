<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'brand_id',
    'brand_collection_id',
    'slug',
    'name',
    'color_hex',
    'circle_image',
    'map_image',
    'description',
    'taste_notes',
    'acidity_label',
    'acidity_score',
    'body_label',
    'body_score',
    'roast_level',
    'ingredient',
    'sort_order',
    'is_active',
])]
class ProductVariant extends Model
{
    use HasTranslations;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'name' => 'array',
            'description' => 'array',
            'taste_notes' => 'array',
            'acidity_label' => 'array',
            'acidity_score' => 'decimal:1',
            'body_label' => 'array',
            'body_score' => 'decimal:1',
            'ingredient' => 'array',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Brand, $this>
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * @return BelongsTo<BrandCollection, $this>
     */
    public function collection(): BelongsTo
    {
        return $this->belongsTo(BrandCollection::class, 'brand_collection_id');
    }

    /**
     * @return HasMany<Product, $this>
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class)->orderBy('sort_order');
    }

    #[Scope]
    protected function active(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    /**
     * Return a strictly validated #RRGGBB hex color for safe inline CSS usage.
     */
    public function safeColorHex(string $fallback = '#0c86ad'): string
    {
        $hex = is_string($this->color_hex) ? trim($this->color_hex) : '';

        return preg_match('/^#[0-9a-fA-F]{6}$/', $hex) === 1 ? $hex : $fallback;
    }
}

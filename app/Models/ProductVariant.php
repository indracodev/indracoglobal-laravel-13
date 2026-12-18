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
    'text_color_mode',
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

    public const string TEXT_COLOR_AUTO = 'auto';

    public const string TEXT_COLOR_LIGHT = 'light';

    public const string TEXT_COLOR_DARK = 'dark';

    /**
     * @var list<string>
     */
    public const array TEXT_COLOR_MODES = [
        self::TEXT_COLOR_AUTO,
        self::TEXT_COLOR_LIGHT,
        self::TEXT_COLOR_DARK,
    ];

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

    /**
     * Return the configured or WCAG-optimal Bootstrap text utility class ('text-white' or 'text-dark')
     * for text rendered directly over this variant's theme background color.
     */
    public function contrastTextClass(string $fallback = '#0c86ad'): string
    {
        if ($this->text_color_mode === self::TEXT_COLOR_LIGHT) {
            return 'text-white';
        }

        if ($this->text_color_mode === self::TEXT_COLOR_DARK) {
            return 'text-dark';
        }

        $hex = ltrim($this->safeColorHex($fallback), '#');
        $channels = [
            hexdec(substr($hex, 0, 2)) / 255,
            hexdec(substr($hex, 2, 2)) / 255,
            hexdec(substr($hex, 4, 2)) / 255,
        ];

        $linear = array_map(
            static fn (float $c): float => $c <= 0.03928 ? $c / 12.92 : (($c + 0.055) / 1.055) ** 2.4,
            $channels,
        );

        $luminance = (0.2126 * $linear[0]) + (0.7152 * $linear[1]) + (0.0722 * $linear[2]);

        // Contrast ratio against pure white (#ffffff, L=1.0) vs Bootstrap dark (#212529, L≈0.0176)
        $contrastWhite = (1.0 + 0.05) / ($luminance + 0.05);
        $contrastDark = ($luminance + 0.05) / (0.0176 + 0.05);

        return $contrastWhite >= $contrastDark ? 'text-white' : 'text-dark';
    }
}

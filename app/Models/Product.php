<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'brand_id',
    'product_category_id',
    'product_variant_id',
    'product_type_id',
    'packaging_type_id',
    'grammage_id',
    'slug',
    'name',
    'pack_label',
    'image',
    'buy_url',
    'sort_order',
    'is_active',
])]
class Product extends Model
{
    use HasTranslations;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'name' => 'array',
            'pack_label' => 'array',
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
     * @return BelongsTo<ProductCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

    /**
     * @return BelongsTo<ProductVariant, $this>
     */
    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    /**
     * @return BelongsTo<ProductType, $this>
     */
    public function productType(): BelongsTo
    {
        return $this->belongsTo(ProductType::class);
    }

    /**
     * @return BelongsTo<PackagingType, $this>
     */
    public function packagingType(): BelongsTo
    {
        return $this->belongsTo(PackagingType::class);
    }

    /**
     * @return BelongsTo<Grammage, $this>
     */
    public function grammage(): BelongsTo
    {
        return $this->belongsTo(Grammage::class);
    }

    /**
     * Resolve the effective product category (product-level override or parent brand's category).
     */
    public function resolvedCategory(): ?ProductCategory
    {
        return $this->category ?? $this->brand?->category;
    }

    /**
     * Resolve display name: uses manual override when set, otherwise auto-composes
     * from [Brand] [Variant] [ProductType].
     */
    public function displayName(?string $locale = null, bool $includeBrand = true, bool $includeVariant = true): string
    {
        $manual = $this->translated('name', $locale);
        if ($manual !== '') {
            return $manual;
        }

        $parts = [];

        if ($includeBrand && $this->brand !== null && trim($this->brand->name) !== '') {
            $parts[] = trim($this->brand->name);
        }

        if ($includeVariant && $this->variant !== null) {
            $variantName = trim($this->variant->translated('name', $locale));
            if ($variantName !== '') {
                $parts[] = $variantName;
            }
        }

        if ($this->productType !== null) {
            $typeName = trim($this->productType->translated('name', $locale));
            if ($typeName !== '') {
                $parts[] = $typeName;
            }
        }

        return implode(' ', $parts);
    }

    /**
     * Resolve display packaging/grammage label: uses manual pack_label when set,
     * otherwise auto-composes from [PackagingType] [Grammage] (e.g. "Can 200 g").
     */
    public function displayPackLabel(?string $locale = null): string
    {
        $manual = $this->translated('pack_label', $locale);
        if ($manual !== '') {
            return $manual;
        }

        return collect([
            $this->packagingType?->translated('name', $locale),
            $this->grammage?->displayLabel($locale),
        ])
            ->map(static fn ($value): string => is_string($value) ? trim($value) : '')
            ->filter(static fn (string $value): bool => $value !== '')
            ->implode(' ');
    }

    #[Scope]
    protected function active(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }
}

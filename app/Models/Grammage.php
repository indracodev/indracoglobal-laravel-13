<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['slug', 'label', 'label_en', 'grams', 'sort_order', 'is_active'])]
class Grammage extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'grams' => 'integer',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Resolve display label for the requested (or active) locale, falling back to Indonesian/universal label.
     */
    public function displayLabel(?string $locale = null): string
    {
        $resolvedLocale = $locale ?: app()->getLocale();
        $en = is_string($this->label_en) ? trim($this->label_en) : '';

        if ($resolvedLocale === 'en' && $en !== '') {
            return $en;
        }

        return is_string($this->label) ? trim($this->label) : '';
    }

    /**
     * @return HasMany<Product, $this>
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    #[Scope]
    protected function active(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }
}

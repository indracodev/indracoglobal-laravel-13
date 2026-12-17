<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'group',
    'label',
    'email',
    'is_foreign_term',
    'sort_order',
    'is_active',
])]
class SalesContact extends Model
{
    public const string GROUP_DOMESTIC = 'domestic';

    public const string GROUP_INTERNATIONAL = 'international';

    /**
     * @var array<string, string>
     */
    public const array GROUP_LABELS = [
        self::GROUP_DOMESTIC => 'Penjualan Domestik',
        self::GROUP_INTERNATIONAL => 'Penjualan Internasional',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_foreign_term' => 'boolean',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id');
    }
}

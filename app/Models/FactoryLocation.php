<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['slug', 'company_name', 'subtitle', 'address', 'maps_url', 'image', 'sort_order', 'is_active'])]
class FactoryLocation extends Model
{
    use HasTranslations;

    protected $table = 'factories';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'subtitle' => 'array',
            'address' => 'array',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    #[Scope]
    protected function active(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }
}

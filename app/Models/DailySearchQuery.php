<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

#[Fillable(['search_date', 'query', 'locale', 'searches', 'last_results_count'])]
class DailySearchQuery extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'searches' => 'integer',
            'last_results_count' => 'integer',
        ];
    }

    /**
     * Store pure YYYY-MM-DD strings so B-tree date range queries behave identically on MariaDB and SQLite.
     *
     * @return Attribute<string|null, string|\DateTimeInterface|null>
     */
    protected function searchDate(): Attribute
    {
        return Attribute::make(
            set: static fn (mixed $value): ?string => $value !== null && $value !== ''
                ? Carbon::parse($value)->toDateString()
                : null,
        );
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['search_date', 'query', 'locale', 'searches', 'last_results_count'])]
class DailySearchQuery extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'search_date' => 'date',
            'searches' => 'integer',
            'last_results_count' => 'integer',
        ];
    }
}

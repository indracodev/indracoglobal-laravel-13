<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['visit_date', 'route_name', 'locale', 'views', 'unique_visitors'])]
class DailyPageView extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
            'views' => 'integer',
            'unique_visitors' => 'integer',
        ];
    }
}

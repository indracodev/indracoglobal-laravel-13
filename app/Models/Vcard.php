<?php

namespace App\Models;

use App\Support\SiteData;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'slug',
    'short_name',
    'full_name',
    'job_title',
    'email',
    'phone',
    'photo',
    'is_active',
])]
class Vcard extends Model
{
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'views_count' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'id';
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function photoUrl(): ?string
    {
        return SiteData::mediaUrl($this->photo);
    }

    public function publicUrl(): string
    {
        return route('vcards.show', ['vcard' => $this->slug]);
    }

    public function vcfUrl(): string
    {
        return route('vcards.vcf', ['vcard' => $this->slug]);
    }

    public function telHref(): string
    {
        $raw = trim((string) $this->phone);
        $hasLeadingPlus = str_starts_with($raw, '+');
        $digits = preg_replace('/[^0-9]/', '', $raw) ?? '';

        if ($digits === '') {
            return '#';
        }

        return 'tel:'.($hasLeadingPlus ? '+' : '').$digits;
    }
}

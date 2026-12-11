<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['group', 'key', 'value', 'is_translatable', 'type', 'sort_order'])]
class SiteSetting extends Model
{
    use HasTranslations;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'value' => 'array',
            'is_translatable' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function resolvedValue(?string $locale = null, string $default = ''): string
    {
        if ($this->is_translatable) {
            return $this->translated('value', $locale, $default);
        }

        $value = $this->value;
        if (is_array($value)) {
            if ($value === []) {
                return $default;
            }

            $scalar = $value['value'] ?? $value['id'] ?? reset($value);

            return is_scalar($scalar) && $scalar !== false ? (string) $scalar : $default;
        }

        return is_scalar($value) ? (string) $value : $default;
    }
}

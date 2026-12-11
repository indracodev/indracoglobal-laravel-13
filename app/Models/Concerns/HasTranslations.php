<?php

namespace App\Models\Concerns;

trait HasTranslations
{
    /**
     * Resolve a localized string from a JSON bilingual attribute with automatic fallback to 'id'.
     */
    public function translated(string $attribute, ?string $locale = null, string $default = ''): string
    {
        $value = $this->getAttribute($attribute);

        if (is_string($value)) {
            return $value;
        }

        if (! is_array($value)) {
            return $default;
        }

        $targetLocale = $locale ?? app()->getLocale();
        $fallbackLocale = (string) config('company.default_locale', 'id');

        $localized = $value[$targetLocale] ?? null;
        if (is_string($localized) && trim($localized) !== '') {
            return $localized;
        }

        $fallback = $value[$fallbackLocale] ?? null;
        if (is_string($fallback) && trim($fallback) !== '') {
            return $fallback;
        }

        foreach ($value as $candidate) {
            if (is_string($candidate) && trim($candidate) !== '') {
                return $candidate;
            }
        }

        return $default;
    }

    /**
     * Get the raw translation string for an exact locale without fallback (useful in admin forms).
     */
    public function rawTranslation(string $attribute, string $locale): string
    {
        $value = $this->getAttribute($attribute);

        if (! is_array($value)) {
            return '';
        }

        $localized = $value[$locale] ?? '';

        return is_string($localized) ? $localized : '';
    }
}

<?php

namespace App\Support;

class CsvHelper
{
    public const string UTF8_BOM = "\xEF\xBB\xBF";

    /**
     * Neutralize spreadsheet formula injection characters (=, +, -, @, tab, CR, LF).
     */
    public static function sanitizeCell(string $value): string
    {
        if (
            preg_match('/^[\t\r\n]/', $value) === 1
            || preg_match('/^[=+\-@]/', ltrim($value)) === 1
        ) {
            return "'".$value;
        }

        return $value;
    }

    /**
     * @param  resource  $handle
     * @param  array<int, mixed>  $row
     */
    public static function writeRow($handle, array $row): void
    {
        $sanitized = array_map(
            static fn (mixed $cell): string => self::sanitizeCell((string) $cell),
            $row,
        );

        fputcsv($handle, $sanitized, ',', '"', '');
    }
}

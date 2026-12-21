<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('grammages')) {
            return;
        }

        if (! Schema::hasColumn('grammages', 'label_en')) {
            Schema::table('grammages', static function (Blueprint $table): void {
                $table->string('label_en', 64)->nullable()->after('label');
            });
        }

        $rows = DB::table('grammages')->get(['id', 'label', 'label_en']);
        foreach ($rows as $row) {
            $raw = trim((string) $row->label);
            if ($raw === '') {
                continue;
            }

            // Ganti pemisah perkalian " x " / " X " menjadi " * "
            $normalized = (string) preg_replace('/(?<=\s)[xX](?=\s)/', '*', $raw);

            $hasInnerPackTerm = preg_match('/\b(sachets?|capsules?|saset|kapsul)\b/i', $normalized) === 1;

            if ($hasInnerPackTerm) {
                $idLabel = (string) preg_replace(
                    ['/\bsachets?\b/i', '/\bcapsules?\b/i'],
                    ['saset', 'kapsul'],
                    $normalized,
                );
                $enLabel = (string) preg_replace(
                    ['/\bsaset\b/i', '/\bkapsul\b/i'],
                    ['sachets', 'capsules'],
                    $normalized,
                );

                DB::table('grammages')
                    ->where('id', $row->id)
                    ->update([
                        'label' => $idLabel,
                        'label_en' => trim((string) ($row->label_en ?? '')) !== '' ? $row->label_en : $enLabel,
                    ]);
            } elseif ($normalized !== $raw) {
                DB::table('grammages')
                    ->where('id', $row->id)
                    ->update(['label' => $normalized]);
            }
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('grammages') || ! Schema::hasColumn('grammages', 'label_en')) {
            return;
        }

        Schema::table('grammages', static function (Blueprint $table): void {
            $table->dropColumn('label_en');
        });
    }
};

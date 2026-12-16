<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Schema;

Artisan::command('inspire', function (): void {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('analytics:prune-expired-cache', function (): void {
    if (config('cache.default') !== 'database') {
        $this->info('Cache driver bukan database; tidak ada baris cache yang perlu dibersihkan.');

        return;
    }

    $table = (string) config('cache.stores.database.table', 'cache');
    if (! Schema::hasTable($table)) {
        $this->warn("Tabel cache [{$table}] tidak ditemukan.");

        return;
    }

    $deleted = DB::table($table)
        ->where('expiration', '<=', now()->timestamp)
        ->delete();

    $this->info("Berhasil menghapus {$deleted} entri cache kadaluarsa.");
})->purpose('Hapus entri cache database yang sudah kadaluarsa (termasuk kunci deduplikasi analitik)');

Schedule::command('analytics:prune-expired-cache')->dailyAt('03:15');

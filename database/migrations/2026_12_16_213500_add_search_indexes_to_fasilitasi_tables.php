<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();

        $indexes = [
            'database_hki_mereks' => [
                'idx_hki_nomor_transaksi' => 'nomor_transaksi',
                'idx_hki_nomor_permohonan' => 'nomor_permohonan',
                'idx_hki_merek' => 'merek',
            ],
            'database_halals' => [
                'idx_halal_no_daftar' => 'no_daftar',
                'idx_halal_no_sertifikat' => 'no_sertifikat',
                'idx_halal_nama_pu' => 'nama_pu',
                'idx_halal_merk_dagang' => 'merk_dagang',
            ],
        ];

        foreach ($indexes as $table => $cols) {
            if (!Schema::hasTable($table)) {
                continue;
            }
            foreach ($cols as $indexName => $column) {
                if (!Schema::hasColumn($table, $column)) {
                    continue;
                }
                try {
                    if ($driver === 'pgsql') {
                        DB::statement("CREATE INDEX IF NOT EXISTS {$indexName} ON {$table} ({$column})");
                    } else {
                        Schema::table($table, function ($t) use ($column, $indexName) {
                            $t->index($column, $indexName);
                        });
                    }
                } catch (\Throwable $e) {
                    // Abaikan jika index sudah ada
                }
            }
        }
    }

    public function down(): void
    {
        $driver = DB::getDriverName();
        $indexMap = [
            'database_hki_mereks' => ['idx_hki_nomor_transaksi', 'idx_hki_nomor_permohonan', 'idx_hki_merek'],
            'database_halals' => ['idx_halal_no_daftar', 'idx_halal_no_sertifikat', 'idx_halal_nama_pu', 'idx_halal_merk_dagang'],
        ];

        foreach ($indexMap as $table => $names) {
            if (!Schema::hasTable($table)) {
                continue;
            }
            foreach ($names as $indexName) {
                try {
                    if ($driver === 'pgsql') {
                        DB::statement("DROP INDEX IF EXISTS {$indexName}");
                    } else {
                        Schema::table($table, function ($t) use ($indexName) {
                            $t->dropIndex($indexName);
                        });
                    }
                } catch (\Throwable $e) {
                }
            }
        }
    }
};

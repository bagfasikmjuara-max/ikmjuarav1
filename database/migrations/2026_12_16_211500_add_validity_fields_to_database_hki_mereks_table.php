<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('database_hki_mereks', function (Blueprint $table) {
            if (!Schema::hasColumn('database_hki_mereks', 'nomor_pendaftaran')) {
                $table->string('nomor_pendaftaran')->nullable()->after('nomor_permohonan');
            }
            if (!Schema::hasColumn('database_hki_mereks', 'tanggal_penerimaan')) {
                $table->string('tanggal_penerimaan')->nullable()->after('nomor_pendaftaran');
            }
            if (!Schema::hasColumn('database_hki_mereks', 'tanggal_berakhir')) {
                $table->date('tanggal_berakhir')->nullable()->after('tanggal_penerimaan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('database_hki_mereks', function (Blueprint $table) {
            $cols = [];
            foreach (['nomor_pendaftaran', 'tanggal_penerimaan', 'tanggal_berakhir'] as $col) {
                if (Schema::hasColumn('database_hki_mereks', $col)) {
                    $cols[] = $col;
                }
            }
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};

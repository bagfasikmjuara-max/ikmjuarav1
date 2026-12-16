<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('survei_kepuasan_layanans')) {
            Schema::create('survei_kepuasan_layanans', function (Blueprint $table) {
                $table->id();
                $table->string('layanan', 120)->default('Cek Fasilitasi');
                $table->string('referensi', 255)->nullable();
                $table->string('aksi', 60)->nullable();
                $table->smallInteger('rating'); // 1 s/d 5
                $table->text('kritik_saran')->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->string('user_agent', 255)->nullable();
                $table->timestamps();

                $table->index('rating', 'idx_skl_rating');
                $table->index('layanan', 'idx_skl_layanan');
                $table->index('created_at', 'idx_skl_created_at');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('survei_kepuasan_layanans');
    }
};

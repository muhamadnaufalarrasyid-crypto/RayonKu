<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_seni_budaya', function (Blueprint $table) {
            $table->id();
            $table->string('nama_seni');
            $table->string('pembimbing_guru');
            $table->timestamps();
        });

        Schema::create('tb_seni_budaya_presentase', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('tb_siswa')->cascadeOnDelete();
            $table->foreignId('seni_id')->constrained('tb_seni_budaya')->cascadeOnDelete();
            $table->date('sesi_tanggal');
            $table->string('status'); // Hadir, Izin, Sakit, Alpa
            $table->integer('skor_aktivitas')->default(0);
            $table->text('deskripsi')->nullable();
            $table->timestamps();

            $table->unique(['siswa_id', 'seni_id', 'sesi_tanggal'], 'seni_presensi_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_seni_budaya_presentase');
        Schema::dropIfExists('tb_seni_budaya');
    }
};

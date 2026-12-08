<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_eskul', function (Blueprint $table) {
            $table->id();
            $table->string('nama_eskul');
            $table->string('pembimbing_guru');
            $table->timestamps();
        });

        Schema::create('tb_eskul_presentase', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('tb_siswa')->cascadeOnDelete();
            $table->foreignId('eskul_id')->constrained('tb_eskul')->cascadeOnDelete();
            $table->date('sesi_tanggal');
            $table->string('status'); // Hadir, Izin, Sakit, Alpa
            $table->integer('poin_keaktifan')->default(0);
            $table->timestamps();

            $table->unique(['siswa_id', 'eskul_id', 'sesi_tanggal'], 'eskul_presensi_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_eskul_presentase');
        Schema::dropIfExists('tb_eskul');
    }
};

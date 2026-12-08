<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_siswa_presentase', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('tb_siswa')->cascadeOnDelete();
            $table->date('bulan_tahun');
            $table->integer('total_poin_pelanggaran')->default(0);
            $table->float('persentase_kehadiran_eskul')->default(0);
            $table->float('persentase_kehadiran_seni')->default(0);
            $table->float('total_index')->default(0);
            $table->string('tren')->default('Stabil'); // Positif, Negatif, Stabil
            $table->timestamps();

            $table->unique(['siswa_id', 'bulan_tahun'], 'siswa_presentase_bulan_unique');
        });

        Schema::create('tb_laporan_orang_tua', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('tb_siswa')->cascadeOnDelete();
            $table->date('bulan_tahun');
            $table->string('file_pdf_path')->nullable();
            $table->text('catatan_pembimbing')->nullable();
            $table->string('status_dikirim')->default('Pending'); // Pending, Terkirim, Gagal
            $table->string('dikirim_via')->nullable();
            $table->string('public_token')->nullable()->unique();
            $table->timestamp('dikirim_pada')->nullable();
            $table->timestamps();

            $table->unique(['siswa_id', 'bulan_tahun'], 'laporan_ortu_bulan_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_laporan_orang_tua');
        Schema::dropIfExists('tb_siswa_presentase');
    }
};

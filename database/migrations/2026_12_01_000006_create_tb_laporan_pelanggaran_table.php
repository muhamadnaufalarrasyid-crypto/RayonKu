<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_laporan_pelanggaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('tb_siswa')->cascadeOnDelete();
            $table->foreignId('jenis_id')->constrained('jenis_pelanggaran')->restrictOnDelete();
            $table->dateTime('tanggal_waktu');
            $table->integer('poin');
            $table->text('deskripsi')->nullable();
            $table->string('bukti_foto')->nullable();
            $table->timestamps();

            $table->index(['student_id', 'tanggal_waktu']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_laporan_pelanggaran');
    }
};

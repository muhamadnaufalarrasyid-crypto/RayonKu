<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_rayon', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pembimbing_id')->nullable()->constrained('tb_pembimbing_siswa')->nullOnDelete();
            $table->string('nama_rayon');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_rayon');
    }
};

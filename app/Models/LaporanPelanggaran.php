<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaporanPelanggaran extends Model
{
    protected $table = 'tb_laporan_pelanggaran';

    protected $fillable = [
        'student_id',
        'jenis_id',
        'tanggal_waktu',
        'poin',
        'deskripsi',
        'bukti_foto',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_waktu' => 'datetime',
            'poin' => 'integer',
        ];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'student_id');
    }

    public function jenis(): BelongsTo
    {
        return $this->belongsTo(JenisPelanggaran::class, 'jenis_id');
    }
}

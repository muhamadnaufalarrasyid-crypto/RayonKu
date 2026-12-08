<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaporanOrangTua extends Model
{
    protected $table = 'tb_laporan_orang_tua';

    protected $fillable = [
        'siswa_id',
        'bulan_tahun',
        'file_pdf_path',
        'catatan_pembimbing',
        'status_dikirim',
        'dikirim_via',
        'public_token',
        'dikirim_pada',
    ];

    protected function casts(): array
    {
        return [
            'bulan_tahun' => 'date',
            'dikirim_pada' => 'datetime',
        ];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }
}

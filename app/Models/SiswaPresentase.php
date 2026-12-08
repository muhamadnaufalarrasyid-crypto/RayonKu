<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SiswaPresentase extends Model
{
    protected $table = 'tb_siswa_presentase';

    protected $fillable = [
        'siswa_id',
        'bulan_tahun',
        'total_poin_pelanggaran',
        'persentase_kehadiran_eskul',
        'persentase_kehadiran_seni',
        'total_index',
        'tren',
    ];

    protected function casts(): array
    {
        return [
            'bulan_tahun' => 'date',
            'total_poin_pelanggaran' => 'integer',
            'persentase_kehadiran_eskul' => 'float',
            'persentase_kehadiran_seni' => 'float',
            'total_index' => 'float',
        ];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SeniBudayaPresentase extends Model
{
    protected $table = 'tb_seni_budaya_presentase';

    protected $fillable = [
        'siswa_id',
        'seni_id',
        'sesi_tanggal',
        'status',
        'skor_aktivitas',
        'deskripsi',
    ];

    protected function casts(): array
    {
        return [
            'sesi_tanggal' => 'date',
            'skor_aktivitas' => 'integer',
        ];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function seni(): BelongsTo
    {
        return $this->belongsTo(SeniBudaya::class, 'seni_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EskulPresentase extends Model
{
    protected $table = 'tb_eskul_presentase';

    protected $fillable = [
        'siswa_id',
        'eskul_id',
        'sesi_tanggal',
        'status',
        'alasan',
        'poin_keaktifan',
    ];

    protected function casts(): array
    {
        return [
            'sesi_tanggal' => 'date',
            'poin_keaktifan' => 'integer',
        ];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function eskul(): BelongsTo
    {
        return $this->belongsTo(Eskul::class, 'eskul_id');
    }
}

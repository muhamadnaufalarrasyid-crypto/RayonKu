<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisPelanggaran extends Model
{
    protected $table = 'jenis_pelanggaran';

    protected $fillable = [
        'nama_pelanggaran',
        'poin_dasar',
        'kategori',
    ];

    public function laporans(): HasMany
    {
        return $this->hasMany(LaporanPelanggaran::class, 'jenis_id');
    }
}

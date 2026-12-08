<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rayon extends Model
{
    protected $table = 'tb_rayon';

    protected $fillable = [
        'pembimbing_id',
        'nama_rayon',
        'deskripsi',
    ];

    public function pembimbing(): BelongsTo
    {
        return $this->belongsTo(PembimbingSiswa::class, 'pembimbing_id');
    }

    public function siswas(): HasMany
    {
        return $this->hasMany(Siswa::class, 'rayon_id');
    }
}

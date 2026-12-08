<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PembimbingSiswa extends Model
{
    protected $table = 'tb_pembimbing_siswa';

    protected $fillable = [
        'user_id',
        'nama_lengkap',
        'nip',
        'nomor_hp',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function rayons(): HasMany
    {
        return $this->hasMany(Rayon::class, 'pembimbing_id');
    }
}

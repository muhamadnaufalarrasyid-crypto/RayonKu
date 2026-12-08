<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Siswa extends Model
{
    protected $table = 'tb_siswa';

    protected $fillable = [
        'rayon_id',
        'nis',
        'nama',
        'kelas',
        'ortu_nama',
        'ortu_wa',
        'ortu_email',
    ];

    public function rayon(): BelongsTo
    {
        return $this->belongsTo(Rayon::class, 'rayon_id');
    }

    public function pelanggarans(): HasMany
    {
        return $this->hasMany(LaporanPelanggaran::class, 'student_id');
    }

    public function eskulPresensis(): HasMany
    {
        return $this->hasMany(EskulPresentase::class, 'siswa_id');
    }

    public function seniPresensis(): HasMany
    {
        return $this->hasMany(SeniBudayaPresentase::class, 'siswa_id');
    }

    public function presentases(): HasMany
    {
        return $this->hasMany(SiswaPresentase::class, 'siswa_id');
    }

    public function laporanOrangTuas(): HasMany
    {
        return $this->hasMany(LaporanOrangTua::class, 'siswa_id');
    }
}

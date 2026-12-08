<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Eskul extends Model
{
    protected $table = 'tb_eskul';

    protected $fillable = [
        'nama_eskul',
        'pembimbing_guru',
    ];

    public function presensis(): HasMany
    {
        return $this->hasMany(EskulPresentase::class, 'eskul_id');
    }
}

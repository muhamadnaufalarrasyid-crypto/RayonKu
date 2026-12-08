<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SeniBudaya extends Model
{
    protected $table = 'tb_seni_budaya';

    protected $fillable = [
        'nama_seni',
        'pembimbing_guru',
    ];

    public function presensis(): HasMany
    {
        return $this->hasMany(SeniBudayaPresentase::class, 'seni_id');
    }
}

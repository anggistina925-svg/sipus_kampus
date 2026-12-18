<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RuangBaca extends Model
{
    use HasFactory;

    protected $table = 'ruang_bacas';

    protected $fillable = [
        'nama_ruang',
        'lokasi',
        'kapasitas',
        'fasilitas',
        'status',
    ];

    public function pemesanans(): HasMany
    {
        return $this->hasMany(PemesananRuang::class, 'ruang_baca_id');
    }
}

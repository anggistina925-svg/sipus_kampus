<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PemesananRuang extends Model
{
    use HasFactory;

    protected $table = 'pemesanan_ruangs';

    protected $fillable = [
        'anggota_id',
        'ruang_baca_id',
        'tanggal_pemesanan',
        'jam_mulai',
        'jam_selesai',
        'jumlah_orang',
        'keperluan',
        'status',
    ];

    public function anggota(): BelongsTo
    {
        return $this->belongsTo(Anggota::class);
    }

    public function ruangBaca(): BelongsTo
    {
        return $this->belongsTo(RuangBaca::class, 'ruang_baca_id');
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Anggota extends Model
{
    use HasFactory;

    protected $table = 'anggotas';

    protected $fillable = [
        'nama',
        'nim',
        'kelas',
        'jurusan',
        'email',
        'no_telepon',
        'alamat',
    ];

    // Relasi peminjaman anggota
    public function peminjamans(): HasMany
    {
        return $this->hasMany(Peminjaman::class);
    }

    // Relasi reservasi buku anggota
    public function reservasis(): HasMany
    {
        return $this->hasMany(Reservasi::class);
    }

    // Relasi notifikasi anggota
    public function notifikasis(): HasMany
    {
        return $this->hasMany(Notifikasi::class);
    }

    // Relasi pemesanan ruang baca anggota
    public function pemesananRuangs(): HasMany
    {
        return $this->hasMany(PemesananRuang::class);
    }
}

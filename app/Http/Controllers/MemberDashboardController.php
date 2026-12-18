<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Peminjaman;
use App\Models\Reservasi;
use Illuminate\Support\Facades\Auth;

class MemberDashboardController extends Controller
{
    public function index()
    {
        // Mengambil data anggota berdasarkan email akun login
        $anggota = Anggota::where(
            'email',
            Auth::user()->email
        )->firstOrFail();

        // Jumlah seluruh peminjaman
        $totalPeminjaman = Peminjaman::where(
            'anggota_id',
            $anggota->id
        )->count();

        // Jumlah peminjaman aktif
        $peminjamanAktif = Peminjaman::where(
            'anggota_id',
            $anggota->id
        )->where('status', 'Dipinjam')->count();

        // Jumlah buku yang sudah dikembalikan
        $totalPengembalian = Peminjaman::where(
            'anggota_id',
            $anggota->id
        )->where('status', 'Dikembalikan')->count();

        // Jumlah denda yang belum dibayar
        $dendaBelumDibayar = Peminjaman::where(
            'anggota_id',
            $anggota->id
        )
        ->where('jumlah_denda', '>', 0)
        ->where('status_denda', '!=', 'Lunas')
        ->count();

        // Jumlah reservasi yang masih menunggu
        $reservasiMenunggu = Reservasi::where(
            'anggota_id',
            $anggota->id
        )->where('status', 'Menunggu')->count();

        // Riwayat peminjaman terbaru
        $riwayat = Peminjaman::with([
            'buku',
            'perpanjangans'
        ])
        ->where('anggota_id', $anggota->id)
        ->latest()
        ->take(5)
        ->get();

        return view('member.dashboard', compact(
            'anggota',
            'totalPeminjaman',
            'peminjamanAktif',
            'totalPengembalian',
            'dendaBelumDibayar',
            'reservasiMenunggu',
            'riwayat'
        ));
    }
}

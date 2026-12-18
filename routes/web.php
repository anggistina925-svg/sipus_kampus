<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\DendaController;
use App\Http\Controllers\OpacController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\PerpanjanganController;
use App\Http\Controllers\MemberDashboardController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\RuangBacaController;
use App\Http\Controllers\PemesananRuangController;

use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Peminjaman;


// ========================================
// HALAMAN PUBLIK
// ========================================

Route::get('/opac', [OpacController::class, 'index'])
    ->name('opac.index');

Route::get('/detail-buku/{id}', function ($id) {
    $buku = Buku::findOrFail($id);

    return view('detail-buku', compact('buku'));
})->name('detail-buku');


// ========================================
// LOGIN DAN REGISTER
// ========================================

Route::get('/login', [AuthController::class, 'login'])
    ->name('login');

Route::post('/login', [AuthController::class, 'authenticate'])
    ->name('login.process');

Route::get('/register', [AuthController::class, 'register'])
    ->name('register');

Route::post('/register', [AuthController::class, 'store'])
    ->name('register.store');


// ========================================
// ADMIN DAN PETUGAS
// ========================================

Route::middleware(['auth', 'role:admin,petugas'])->group(function () {

    // Dashboard Admin dan Petugas
    Route::get('/', function () {

        $totalBuku = Buku::count();
        $totalAnggota = Anggota::count();
        $totalPeminjaman = Peminjaman::count();

        $peminjamanAktif = Peminjaman::where(
            'status',
            'Dipinjam'
        )->count();

        $totalPengembalian = Peminjaman::where(
            'status',
            'Dikembalikan'
        )->count();

        $dendaBelumDibayar = Peminjaman::where(
            'jumlah_denda',
            '>',
            0
        )->where('status_denda', '!=', 'Lunas')->count();

        return view('dashboard', compact(
            'totalBuku',
            'totalAnggota',
            'totalPeminjaman',
            'peminjamanAktif',
            'totalPengembalian',
            'dendaBelumDibayar'
        ));

    })->name('dashboard');


    // Manajemen Buku
    Route::resource('buku', BukuController::class);


    // Manajemen Anggota
    Route::resource('anggota', AnggotaController::class);


    // Manajemen Peminjaman
    Route::resource('peminjaman', PeminjamanController::class);


    // Pengembalian Buku
    Route::get('/pengembalian', [PengembalianController::class, 'index'])
        ->name('pengembalian.index');

    Route::post('/pengembalian/{id}', [PengembalianController::class, 'store'])
        ->name('pengembalian.store');


    // Manajemen Denda
    Route::get('/denda', [DendaController::class, 'index'])
        ->name('denda.index');

    Route::post('/denda/{id}/bayar', [DendaController::class, 'bayar'])
        ->name('denda.bayar');


    // Pengelolaan Reservasi Buku
    Route::get('/reservasi', [ReservasiController::class, 'index'])
        ->name('reservasi.index');

    Route::patch('/reservasi/{id}/status', [ReservasiController::class, 'updateStatus'])
        ->name('reservasi.updateStatus');


    // Pengelolaan Perpanjangan
    Route::get('/perpanjangan', [PerpanjanganController::class, 'index'])
        ->name('perpanjangan.index');

    Route::patch('/perpanjangan/{id}/status', [PerpanjanganController::class, 'updateStatus'])
        ->name('perpanjangan.updateStatus');


    // Manajemen Ruang Baca
    Route::get('/ruang-baca', [RuangBacaController::class, 'index'])
        ->name('ruang-baca.index');

    Route::post('/ruang-baca', [RuangBacaController::class, 'store'])
        ->name('ruang-baca.store');

    Route::put('/ruang-baca/{id}', [RuangBacaController::class, 'update'])
        ->name('ruang-baca.update');

    Route::delete('/ruang-baca/{id}', [RuangBacaController::class, 'destroy'])
        ->name('ruang-baca.destroy');


    // Persetujuan Pemesanan Ruang
    Route::get('/pemesanan-ruang', [PemesananRuangController::class, 'index'])
        ->name('pemesanan-ruang.index');

    Route::patch('/pemesanan-ruang/{id}/status', [PemesananRuangController::class, 'updateStatus'])
        ->name('pemesanan-ruang.updateStatus');

});


// ========================================
// KHUSUS ADMIN
// ========================================

Route::middleware(['auth', 'role:admin'])->group(function () {

    // Manajemen Pengguna
    Route::get('/users', [UserController::class, 'index'])
        ->name('users.index');

    Route::put('/users/{id}', [UserController::class, 'update'])
        ->name('users.update');

    Route::delete('/users/{id}', [UserController::class, 'destroy'])
        ->name('users.destroy');

});


// ========================================
// KHUSUS ANGGOTA
// ========================================

Route::middleware(['auth', 'role:anggota'])->group(function () {

    // Dashboard Anggota
    Route::get('/dashboard-anggota', [MemberDashboardController::class, 'index'])
        ->name('member.dashboard');


    // Notifikasi Anggota
    Route::get('/notifikasi', [NotifikasiController::class, 'index'])
        ->name('notifikasi.index');

    Route::patch('/notifikasi/{id}/dibaca', [NotifikasiController::class, 'tandaiDibaca'])
        ->name('notifikasi.dibaca');


    // Reservasi Buku Anggota
    Route::post('/reservasi/{buku_id}', [ReservasiController::class, 'store'])
        ->name('reservasi.store');


    // Riwayat Peminjaman
    Route::get('/riwayat-peminjaman', [PerpanjanganController::class, 'riwayat'])
        ->name('perpanjangan.history');


    // Pengajuan Perpanjangan
    Route::post('/perpanjangan/{id}', [PerpanjanganController::class, 'store'])
        ->name('perpanjangan.store');


    // Daftar Ruang Baca
    Route::get('/daftar-ruang-baca', [RuangBacaController::class, 'daftarAnggota'])
        ->name('ruang-baca.anggota');


    // Pemesanan Ruang Baca
    Route::post('/pemesanan-ruang', [PemesananRuangController::class, 'store'])
        ->name('pemesanan-ruang.store');

});


// ========================================
// LOGOUT
// ========================================

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

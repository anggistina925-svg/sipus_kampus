<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PengembalianController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with(['buku', 'anggota'])
            ->where('status', 'Dipinjam')
            ->latest()
            ->get();

        return view('pengembalian.index', compact('peminjamans'));
    }

    public function store($id)
    {
        DB::transaction(function () use ($id) {

            $peminjaman = Peminjaman::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($peminjaman->status !== 'Dipinjam') {
                return;
            }

            $buku = Buku::whereKey($peminjaman->buku_id)
                ->lockForUpdate()
                ->firstOrFail();

            $tanggalKembali = Carbon::today();

            $tanggalJatuhTempo = Carbon::parse(
                $peminjaman->tanggal_jatuh_tempo
            );

            $hariTerlambat = 0;

            if ($tanggalKembali->gt($tanggalJatuhTempo)) {
                $hariTerlambat = (int) $tanggalJatuhTempo
                    ->diffInDays($tanggalKembali);
            }

            $denda = $hariTerlambat * 1000;

            $peminjaman->update([
                'status' => 'Dikembalikan',
                'tanggal_kembali' => $tanggalKembali->toDateString(),
                'jumlah_denda' => $denda,
                'status_denda' => $denda > 0
                    ? 'Belum Dibayar'
                    : 'Belum Ada',
            ]);

            $buku->increment('stok');
        });

        return redirect()->route('pengembalian.index')
            ->with('success', 'Buku berhasil dikembalikan dan denda telah dihitung.');
    }
}
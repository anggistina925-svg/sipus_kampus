<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;

class DendaController extends Controller
{
    // Menampilkan daftar denda
    public function index()
    {
        $peminjamans = Peminjaman::with(['buku', 'anggota'])
            ->where('jumlah_denda', '>', 0)
            ->latest()
            ->get();

        return view('denda.index', compact('peminjamans'));
    }

    // Memproses pembayaran denda
    public function bayar($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->jumlah_denda <= 0) {
            return back()->with('error', 'Tidak ada denda yang harus dibayar.');
        }

        if ($peminjaman->status_denda === 'Lunas') {
            return back()->with('error', 'Denda sudah dibayar.');
        }

        $peminjaman->update([
            'status_denda' => 'Lunas',
            'tanggal_bayar_denda' => now()->toDateString(),
        ]);

        return redirect()->route('denda.index')
            ->with('success', 'Pembayaran denda berhasil dicatat.');
    }
}


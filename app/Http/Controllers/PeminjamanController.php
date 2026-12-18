<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    // Menampilkan daftar peminjaman
    public function index()
    {
        $peminjamans = Peminjaman::with(['buku', 'anggota'])
            ->latest()
            ->get();

        return view('peminjaman.index', compact('peminjamans'));
    }

    // Menampilkan formulir peminjaman
    public function create()
    {
        $bukus = Buku::where('stok', '>', 0)->get();
        $anggotas = Anggota::latest()->get();

        return view('peminjaman.create', compact('bukus', 'anggotas'));
    }

    // Menyimpan peminjaman baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'buku_id' => 'required|exists:bukus,id',
            'anggota_id' => 'required|exists:anggotas,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_jatuh_tempo' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        try {
            DB::transaction(function () use ($validated) {
                $buku = Buku::whereKey($validated['buku_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($buku->stok < 1) {
                    throw new \RuntimeException('Stok buku tidak tersedia.');
                }

                Peminjaman::create($validated);

                $buku->decrement('stok');
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors([
                'buku_id' => $e->getMessage()
            ]);
        }

        return redirect()->route('peminjaman.index')
            ->with('success', 'Peminjaman buku berhasil disimpan.');
    }

    // Menampilkan detail peminjaman
    public function show($id)
    {
        $peminjaman = Peminjaman::with(['buku', 'anggota'])
            ->findOrFail($id);

        return view('peminjaman.show', compact('peminjaman'));
    }

    // Form edit tidak digunakan
    public function edit($id)
    {
        return redirect()->route('peminjaman.index');
    }

    // Update tidak digunakan
    public function update(Request $request, $id)
    {
        return redirect()->route('peminjaman.index');
    }

    // Menghapus data peminjaman
    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        DB::transaction(function () use ($peminjaman) {
            $peminjaman = Peminjaman::whereKey($peminjaman->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($peminjaman->status === 'Dipinjam') {
                Buku::whereKey($peminjaman->buku_id)
                    ->increment('stok');
            }

            $peminjaman->delete();
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Data peminjaman berhasil dihapus.');
    }
}

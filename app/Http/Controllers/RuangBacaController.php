<?php

namespace App\Http\Controllers;

use App\Models\RuangBaca;
use Illuminate\Http\Request;

class RuangBacaController extends Controller
{
    // Menampilkan daftar ruang baca untuk admin dan petugas
    public function index()
    {
        $ruangBacas = RuangBaca::latest()->get();

        return view('ruang-baca.index', compact('ruangBacas'));
    }

    // Menampilkan ruang baca yang tersedia untuk anggota
    public function daftarAnggota()
    {
        $ruangBacas = RuangBaca::where('status', 'Tersedia')
            ->latest()
            ->get();

        return view('ruang-baca.anggota', compact('ruangBacas'));
    }

    // Menambahkan ruang baca
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_ruang' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'kapasitas' => 'required|integer|min:1',
            'fasilitas' => 'nullable|string',
            'status' => 'required|in:Tersedia,Tidak Tersedia',
        ]);

        RuangBaca::create($data);

        return redirect()->route('ruang-baca.index')
            ->with('success', 'Data ruang baca berhasil ditambahkan.');
    }

    // Memperbarui ruang baca
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'nama_ruang' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'kapasitas' => 'required|integer|min:1',
            'fasilitas' => 'nullable|string',
            'status' => 'required|in:Tersedia,Tidak Tersedia',
        ]);

        $ruangBaca = RuangBaca::findOrFail($id);

        $ruangBaca->update($data);

        return redirect()->route('ruang-baca.index')
            ->with('success', 'Data ruang baca berhasil diperbarui.');
    }

    // Menghapus ruang baca
    public function destroy($id)
    {
        $ruangBaca = RuangBaca::findOrFail($id);

        $ruangBaca->delete();

        return redirect()->route('ruang-baca.index')
            ->with('success', 'Data ruang baca berhasil dihapus.');
    }
}

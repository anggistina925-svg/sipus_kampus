<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservasi;
use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Notifikasi;
use Illuminate\Support\Facades\Auth;

class ReservasiController extends Controller
{
    // Menampilkan daftar reservasi untuk admin dan petugas
    public function index()
    {
        $reservasis = Reservasi::with(['anggota', 'buku'])
            ->orderBy('id', 'desc')
            ->get();

        return view('reservasi.index', compact('reservasis'));
    }

    // Anggota mengajukan reservasi buku
    public function store(Request $request, $buku_id)
    {
        $buku = Buku::findOrFail($buku_id);

        $user = Auth::user();

        if (!$user || $user->role !== 'anggota') {
            abort(403, 'Hanya anggota yang dapat melakukan reservasi.');
        }

        $anggota = Anggota::where('email', $user->email)->first();

        if (!$anggota) {
            return back()->with('error', 'Data anggota belum terhubung dengan akun Anda.');
        }

        if ($buku->stok > 0) {
            return back()->with('error', 'Buku masih tersedia. Silakan lakukan peminjaman.');
        }

        $sudahReservasi = Reservasi::where('anggota_id', $anggota->id)
            ->where('buku_id', $buku->id)
            ->where('status', 'Menunggu')
            ->exists();

        if ($sudahReservasi) {
            return back()->with('error', 'Anda sudah memiliki reservasi aktif untuk buku ini.');
        }

        Reservasi::create([
            'anggota_id' => $anggota->id,
            'buku_id' => $buku->id,
            'tanggal_reservasi' => now()->toDateString(),
            'status' => 'Menunggu',
        ]);

        return back()->with('success', 'Reservasi buku berhasil diajukan.');
    }

    // Admin atau petugas memperbarui status reservasi
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Disetujui,Ditolak'
        ]);

        $reservasi = Reservasi::with(['anggota', 'buku'])
            ->findOrFail($id);

        if ($reservasi->status !== 'Menunggu') {
            return back()->with('error', 'Reservasi ini sudah diproses sebelumnya.');
        }

        $reservasi->update([
            'status' => $request->status
        ]);

        $judul = $request->status === 'Disetujui'
            ? 'Reservasi Buku Disetujui'
            : 'Reservasi Buku Ditolak';

        $pesan = $request->status === 'Disetujui'
            ? 'Reservasi buku "' . $reservasi->buku->judul . '" telah disetujui oleh petugas.'
            : 'Mohon maaf, reservasi buku "' . $reservasi->buku->judul . '" ditolak oleh petugas.';

        Notifikasi::create([
            'anggota_id' => $reservasi->anggota_id,
            'judul' => $judul,
            'pesan' => $pesan,
            'jenis' => 'Reservasi',
            'dibaca' => false,
        ]);

        return back()->with('success', 'Status reservasi berhasil diperbarui dan notifikasi telah dikirim.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Perpanjangan;
use App\Models\Peminjaman;
use App\Models\Anggota;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PerpanjanganController extends Controller
{
    // Menampilkan daftar pengajuan perpanjangan untuk petugas
    public function index()
    {
        $perpanjangans = Perpanjangan::with([
            'peminjaman.buku',
            'peminjaman.anggota'
        ])->latest()->get();

        return view('perpanjangan.index', compact('perpanjangans'));
    }

    // Menampilkan riwayat peminjaman anggota
    public function riwayat()
    {
        $anggota = Anggota::where(
            'email',
            Auth::user()->email
        )->firstOrFail();

        $peminjamans = Peminjaman::with([
            'buku',
            'perpanjangans'
        ])
        ->where('anggota_id', $anggota->id)
        ->latest()
        ->get();

        return view('riwayat-peminjaman.index', compact('peminjamans'));
    }

    // Anggota mengajukan perpanjangan
    public function store(Request $request, $id)
    {
        $anggota = Anggota::where(
            'email',
            Auth::user()->email
        )->firstOrFail();

        try {
            DB::transaction(function () use ($anggota, $id) {

                $peminjaman = Peminjaman::where(
                    'anggota_id',
                    $anggota->id
                )
                ->whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

                if ($peminjaman->status !== 'Dipinjam') {
                    throw new \RuntimeException(
                        'Hanya peminjaman aktif yang dapat diperpanjang.'
                    );
                }

                // Mencegah pengajuan ganda yang masih menunggu
                $masihMenunggu = Perpanjangan::where(
                    'peminjaman_id',
                    $peminjaman->id
                )
                ->where('status', 'Menunggu')
                ->exists();

                if ($masihMenunggu) {
                    throw new \RuntimeException(
                        'Masih ada pengajuan perpanjangan yang menunggu persetujuan petugas.'
                    );
                }

                // Perpanjangan selama 7 hari
                $tanggalLama = Carbon::parse(
                    $peminjaman->tanggal_jatuh_tempo
                );

                $tanggalBaru = $tanggalLama->copy()->addDays(7);

                Perpanjangan::create([
                    'peminjaman_id' => $peminjaman->id,
                    'tanggal_pengajuan' => now()->toDateString(),
                    'tanggal_jatuh_tempo_lama' => $tanggalLama->toDateString(),
                    'tanggal_jatuh_tempo_baru' => $tanggalBaru->toDateString(),
                    'status' => 'Menunggu',
                ]);
            });

        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with(
            'success',
            'Pengajuan perpanjangan berhasil dikirim. Menunggu persetujuan petugas.'
        );
    }

    // Petugas menyetujui atau menolak perpanjangan
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Disetujui,Ditolak'
        ]);

        try {
            DB::transaction(function () use ($request, $id) {

                $perpanjangan = Perpanjangan::whereKey($id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($perpanjangan->status !== 'Menunggu') {
                    throw new \RuntimeException(
                        'Pengajuan ini sudah diproses sebelumnya.'
                    );
                }

                $peminjaman = Peminjaman::with('buku')
                    ->whereKey($perpanjangan->peminjaman_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($request->status === 'Disetujui') {

                    if ($peminjaman->status !== 'Dipinjam') {
                        throw new \RuntimeException(
                            'Peminjaman tidak lagi aktif.'
                        );
                    }

                    $peminjaman->update([
                        'tanggal_jatuh_tempo' =>
                            $perpanjangan->tanggal_jatuh_tempo_baru
                    ]);
                }

                $perpanjangan->update([
                    'status' => $request->status
                ]);

                // Membuat notifikasi untuk anggota
                $judul = $request->status === 'Disetujui'
                    ? 'Perpanjangan Peminjaman Disetujui'
                    : 'Perpanjangan Peminjaman Ditolak';

                $namaBuku = $peminjaman->buku->judul ?? 'Buku';

                $pesan = $request->status === 'Disetujui'
                    ? 'Perpanjangan buku "' . $namaBuku .
                      '" telah disetujui. Tanggal jatuh tempo baru adalah ' .
                      Carbon::parse($perpanjangan->tanggal_jatuh_tempo_baru)
                          ->format('d-m-Y') . '.'
                    : 'Mohon maaf, pengajuan perpanjangan buku "' .
                      $namaBuku . '" ditolak oleh petugas.';

                Notifikasi::create([
                    'anggota_id' => $peminjaman->anggota_id,
                    'judul' => $judul,
                    'pesan' => $pesan,
                    'jenis' => 'Perpanjangan',
                    'dibaca' => false,
                ]);
            });

        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with(
            'success',
            'Status perpanjangan berhasil diperbarui dan notifikasi telah dikirim.'
        );
    }
}

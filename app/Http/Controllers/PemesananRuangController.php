<?php

namespace App\Http\Controllers;

use App\Models\PemesananRuang;
use App\Models\RuangBaca;
use App\Models\Anggota;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PemesananRuangController extends Controller
{
    // Menampilkan daftar pemesanan untuk petugas
    public function index()
    {
        $pemesanans = PemesananRuang::with([
            'anggota',
            'ruangBaca'
        ])->latest()->get();

        return view('pemesanan-ruang.index', compact('pemesanans'));
    }

    // Pengajuan pemesanan oleh anggota
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ruang_baca_id' => 'required|exists:ruang_bacas,id',
            'tanggal_pemesanan' => 'required|date|after_or_equal:today',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'jumlah_orang' => 'required|integer|min:1',
            'keperluan' => 'required|string|max:1000',
        ], [
            'ruang_baca_id.required' => 'Silakan pilih ruang baca.',
            'tanggal_pemesanan.after_or_equal' => 'Tanggal pemesanan tidak boleh sebelum hari ini.',
            'jam_selesai.after' => 'Jam selesai harus lebih besar daripada jam mulai.',
            'jumlah_orang.min' => 'Jumlah orang minimal 1.',
            'keperluan.required' => 'Keperluan pemesanan wajib diisi.',
        ]);

        $user = Auth::user();

        $anggota = Anggota::where('email', $user->email)
            ->firstOrFail();

        $hasil = DB::transaction(function () use ($validated, $anggota) {

            $ruang = RuangBaca::where('id', $validated['ruang_baca_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($ruang->status !== 'Tersedia') {
                return 'Ruang baca sedang tidak tersedia.';
            }

            if ($validated['jumlah_orang'] > $ruang->kapasitas) {
                return 'Jumlah orang melebihi kapasitas ruang baca.';
            }

            $bentrok = PemesananRuang::where(
                    'ruang_baca_id',
                    $ruang->id
                )
                ->whereDate(
                    'tanggal_pemesanan',
                    $validated['tanggal_pemesanan']
                )
                ->whereIn('status', ['Menunggu', 'Disetujui'])
                ->where('jam_mulai', '<', $validated['jam_selesai'])
                ->where('jam_selesai', '>', $validated['jam_mulai'])
                ->exists();

            if ($bentrok) {
                return 'Jadwal ruang sudah dipesan atau sedang menunggu persetujuan.';
            }

            PemesananRuang::create([
                'anggota_id' => $anggota->id,
                'ruang_baca_id' => $ruang->id,
                'tanggal_pemesanan' => $validated['tanggal_pemesanan'],
                'jam_mulai' => $validated['jam_mulai'],
                'jam_selesai' => $validated['jam_selesai'],
                'jumlah_orang' => $validated['jumlah_orang'],
                'keperluan' => $validated['keperluan'],
                'status' => 'Menunggu',
            ]);

            return null;
        });

        if ($hasil !== null) {
            return back()->withInput()->with('error', $hasil);
        }

        return back()->with(
            'success',
            'Pemesanan ruang baca berhasil diajukan. Menunggu persetujuan petugas.'
        );
    }

    // Persetujuan atau penolakan oleh petugas
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Disetujui,Ditolak'
        ]);

        $pemesanan = PemesananRuang::with([
            'anggota',
            'ruangBaca'
        ])->findOrFail($id);

        if ($pemesanan->status !== 'Menunggu') {
            return back()->with(
                'error',
                'Pemesanan ini sudah diproses sebelumnya.'
            );
        }

        if ($request->status === 'Disetujui') {
            $bentrok = PemesananRuang::where(
                    'ruang_baca_id',
                    $pemesanan->ruang_baca_id
                )
                ->whereDate(
                    'tanggal_pemesanan',
                    $pemesanan->tanggal_pemesanan
                )
                ->where('id', '!=', $pemesanan->id)
                ->whereIn('status', ['Menunggu', 'Disetujui'])
                ->where('jam_mulai', '<', $pemesanan->jam_selesai)
                ->where('jam_selesai', '>', $pemesanan->jam_mulai)
                ->exists();

            if ($bentrok) {
                return back()->with(
                    'error',
                    'Jadwal sudah digunakan oleh pemesanan lain.'
                );
            }
        }

        $pemesanan->update([
            'status' => $request->status
        ]);

        $judul = $request->status === 'Disetujui'
            ? 'Pemesanan Ruang Baca Disetujui'
            : 'Pemesanan Ruang Baca Ditolak';

        $namaRuang = $pemesanan->ruangBaca->nama_ruang;

        $pesan = $request->status === 'Disetujui'
            ? 'Pemesanan ruang "' . $namaRuang . '" tanggal ' .
                Carbon::parse($pemesanan->tanggal_pemesanan)->format('d-m-Y') .
                ' telah disetujui.'
            : 'Mohon maaf, pemesanan ruang "' . $namaRuang .
                '" telah ditolak oleh petugas.';

        Notifikasi::create([
            'anggota_id' => $pemesanan->anggota_id,
            'judul' => $judul,
            'pesan' => $pesan,
            'jenis' => 'Pemesanan Ruang',
            'dibaca' => false,
        ]);

        return back()->with(
            'success',
            'Status pemesanan berhasil diperbarui dan notifikasi telah dikirim.'
        );
    }
}

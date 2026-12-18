<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Models\Anggota;
use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    // Menampilkan notifikasi milik anggota yang sedang login
    public function index()
    {
        $anggota = Anggota::where(
            'email',
            Auth::user()->email
        )->firstOrFail();

        $notifikasis = Notifikasi::where(
            'anggota_id',
            $anggota->id
        )
        ->latest()
        ->get();

        $jumlahBelumDibaca = Notifikasi::where(
            'anggota_id',
            $anggota->id
        )
        ->where('dibaca', false)
        ->count();

        return view('notifikasi.index', compact(
            'notifikasis',
            'jumlahBelumDibaca'
        ));
    }

    // Menandai notifikasi sebagai sudah dibaca
    public function tandaiDibaca($id)
    {
        $anggota = Anggota::where(
            'email',
            Auth::user()->email
        )->firstOrFail();

        $notifikasi = Notifikasi::where(
            'anggota_id',
            $anggota->id
        )
        ->whereKey($id)
        ->firstOrFail();

        $notifikasi->update([
            'dibaca' => true
        ]);

        return back()->with(
            'success',
            'Notifikasi berhasil ditandai sudah dibaca.'
        );
    }
}

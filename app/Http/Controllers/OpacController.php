<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;

class OpacController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->input('cari');
        $kategori = $request->input('kategori');
        $ketersediaan = $request->input('ketersediaan');

        $bukus = Buku::query()

            // Pencarian berdasarkan berbagai informasi buku
            ->when($keyword, function ($query, $keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('judul', 'like', '%' . $keyword . '%')
                      ->orWhere('penulis', 'like', '%' . $keyword . '%')
                      ->orWhere('kategori', 'like', '%' . $keyword . '%')
                      ->orWhere('isbn', 'like', '%' . $keyword . '%')
                      ->orWhere('penerbit', 'like', '%' . $keyword . '%')
                      ->orWhere('tahun_terbit', 'like', '%' . $keyword . '%');
                });
            })

            // Filter berdasarkan kategori
            ->when($kategori, function ($query, $kategori) {
                $query->where('kategori', $kategori);
            })

            // Filter berdasarkan ketersediaan stok
            ->when($ketersediaan === 'tersedia', function ($query) {
                $query->where('stok', '>', 0);
            })

            ->when($ketersediaan === 'habis', function ($query) {
                $query->where('stok', '<=', 0);
            })

            ->orderBy('judul')
            ->get();

        $kategoris = Buku::select('kategori')
            ->whereNotNull('kategori')
            ->where('kategori', '!=', '')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        return view('opac.index', compact(
            'bukus',
            'keyword',
            'kategori',
            'ketersediaan',
            'kategoris'
        ));
    }
}

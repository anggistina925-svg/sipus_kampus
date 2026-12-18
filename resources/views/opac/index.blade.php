<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku - SiPus Kampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-slate-50 min-h-screen text-slate-800">

<header class="bg-blue-950 text-white shadow-lg">
    <div class="max-w-7xl mx-auto px-6 py-5 flex flex-wrap justify-between items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold">
                <i class="fas fa-book-open mr-2"></i> SiPus Kampus
            </h1>
            <p class="text-blue-200 text-sm mt-1">Sistem Informasi Perpustakaan Kampus</p>
        </div>

        <nav class="flex flex-wrap items-center gap-4 text-sm">
            <a href="{{ route('opac.index') }}" class="text-blue-200 hover:text-white">Katalog Buku</a>

            @auth
                <span class="font-semibold">{{ auth()->user()->name }}</span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="bg-red-600 hover:bg-red-700 px-4 py-2 rounded-lg">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}"
                   class="bg-green-600 hover:bg-green-700 px-4 py-2 rounded-lg">
                    Login Anggota
                </a>
            @endauth
        </nav>
    </div>
</header>

<section class="bg-gradient-to-r from-blue-900 to-blue-700 text-white">
    <div class="max-w-7xl mx-auto px-6 py-14">
        <div class="max-w-2xl">
            <p class="text-blue-200 font-semibold mb-3">PERPUSTAKAAN DIGITAL KAMPUS</p>
            <h2 class="text-3xl md:text-4xl font-bold mb-4">
                Temukan Buku Favoritmu
            </h2>
            <p class="text-blue-100 leading-relaxed">
                Jelajahi berbagai koleksi buku perpustakaan kampus.
                Cari buku berdasarkan judul, penulis, kategori, dan penerbit.
            </p>
        </div>
    </div>
</section>

<main class="max-w-7xl mx-auto px-6 py-8">

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-4 rounded-xl mb-5">
            <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 text-red-800 p-4 rounded-xl mb-5">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 text-red-800 p-4 rounded-xl mb-5">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <section class="bg-white rounded-2xl shadow-sm border p-6 mb-8">
        <h3 class="text-xl font-bold mb-5">
            <i class="fas fa-search text-blue-700 mr-2"></i>
            Cari Koleksi Buku
        </h3>

        <form action="{{ route('opac.index') }}" method="GET">
            <div class="mb-5">
                <input
                    type="text"
                    name="cari"
                    value="{{ $keyword }}"
                    placeholder="Masukkan judul buku, penulis, ISBN, atau penerbit..."
                    class="w-full border border-slate-300 rounded-xl p-4 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="grid md:grid-cols-2 gap-5 mb-5">
                <div>
                    <label class="block font-semibold mb-2">Kategori Buku</label>
                    <select name="kategori" class="w-full border rounded-xl p-3">
                        <option value="">Semua Kategori</option>
                        @foreach($kategoris as $item)
                            <option value="{{ $item }}"
                                {{ $kategori == $item ? 'selected' : '' }}>
                                {{ $item }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-semibold mb-2">Ketersediaan</label>
                    <select name="ketersediaan" class="w-full border rounded-xl p-3">
                        <option value="">Semua Stok</option>
                        <option value="tersedia" {{ $ketersediaan == 'tersedia' ? 'selected' : '' }}>
                            Tersedia
                        </option>
                        <option value="habis" {{ $ketersediaan == 'habis' ? 'selected' : '' }}>
                            Stok Habis
                        </option>
                    </select>
                </div>
            </div>

            <div class="flex flex-wrap gap-3">
                <button type="submit"
                    class="bg-blue-700 hover:bg-blue-800 text-white px-6 py-3 rounded-xl font-semibold">
                    <i class="fas fa-search mr-2"></i>Cari Buku
                </button>

                <a href="{{ route('opac.index') }}"
                    class="bg-slate-200 hover:bg-slate-300 px-6 py-3 rounded-xl font-semibold">
                    Reset
                </a>
            </div>
        </form>
    </section>

    <section>
        <div class="flex flex-wrap justify-between items-center mb-6 gap-3">
            <div>
                <h3 class="text-2xl font-bold">Koleksi Buku</h3>
                <p class="text-slate-500 mt-1">
                    Temukan koleksi bacaan yang tersedia di perpustakaan.
                </p>
            </div>

            <span class="bg-blue-100 text-blue-800 px-4 py-2 rounded-full font-semibold">
                {{ $bukus->count() }} Buku ditemukan
            </span>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

            @forelse($bukus as $buku)

                <div class="bg-white rounded-2xl shadow-sm border overflow-hidden hover:shadow-lg transition">

                    <div class="h-52 bg-gradient-to-br from-blue-800 to-indigo-600 flex items-center justify-center">
                        <div class="text-center text-white px-5">
                            <i class="fas fa-book text-5xl mb-4"></i>
                            <p class="font-bold text-lg">{{ $buku->judul }}</p>
                        </div>
                    </div>

                    <div class="p-5">

                        <span class="text-xs bg-blue-100 text-blue-700 px-3 py-1 rounded-full">
                            {{ $buku->kategori }}
                        </span>

                        <h4 class="text-lg font-bold mt-3 mb-2">
                            {{ $buku->judul }}
                        </h4>

                        <p class="text-sm text-slate-500 mb-3">
                            <i class="fas fa-user-pen mr-2"></i>
                            {{ $buku->penulis }}
                        </p>

                        <p class="text-sm text-slate-500 mb-3">
                            <i class="fas fa-building mr-2"></i>
                            {{ $buku->penerbit }}
                        </p>

                        <div class="flex justify-between items-center border-t pt-4 mb-4">
                            <span class="text-sm text-slate-500">Stok Buku</span>

                            @if($buku->stok > 0)
                                <span class="text-green-700 bg-green-100 px-3 py-1 rounded-full text-xs font-bold">
                                    {{ $buku->stok }} Tersedia
                                </span>
                            @else
                                <span class="text-red-700 bg-red-100 px-3 py-1 rounded-full text-xs font-bold">
                                    Stok Habis
                                </span>
                            @endif
                        </div>

                        <div class="flex flex-col gap-2">

                            <a href="{{ route('detail-buku', $buku->id) }}"
                               class="text-center bg-blue-700 hover:bg-blue-800 text-white py-2.5 rounded-lg font-semibold">
                                Lihat Detail
                            </a>

                            @if($buku->stok <= 0)

                                @if(auth()->check() && auth()->user()->role === 'anggota')
                                    <form action="{{ route('reservasi.store', $buku->id) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                            class="w-full bg-orange-600 hover:bg-orange-700 text-white py-2.5 rounded-lg font-semibold">
                                            <i class="fas fa-bookmark mr-2"></i>Reservasi Buku
                                        </button>
                                    </form>
                                @elseif(!auth()->check())
                                    <a href="{{ route('login') }}"
                                       class="text-center bg-orange-100 text-orange-800 py-2.5 rounded-lg font-semibold">
                                        Login untuk Reservasi
                                    </a>
                                @else
                                    <p class="text-center text-xs text-slate-500">
                                        Reservasi hanya untuk anggota.
                                    </p>
                                @endif

                            @endif

                        </div>

                    </div>
                </div>

            @empty

                <div class="col-span-full bg-white p-10 rounded-2xl text-center border">
                    <i class="fas fa-book-open text-5xl text-slate-300 mb-4"></i>
                    <h4 class="text-xl font-bold">Buku Tidak Ditemukan</h4>
                    <p class="text-slate-500 mt-2">
                        Coba gunakan kata kunci pencarian yang berbeda.
                    </p>
                </div>

            @endforelse

        </div>
    </section>

    @if(auth()->check() && in_array(auth()->user()->role, ['admin', 'petugas']))
        <div class="mt-8">
            <a href="{{ route('dashboard') }}"
               class="inline-block bg-slate-800 hover:bg-slate-900 text-white px-5 py-3 rounded-xl">
                <i class="fas fa-arrow-left mr-2"></i>Kembali ke Dashboard
            </a>
        </div>
    @endif

</main>

<footer class="bg-blue-950 text-blue-100 text-center py-6 mt-12">
    <p class="font-semibold">SiPus Kampus</p>
    <p class="text-sm mt-1">Sistem Informasi Perpustakaan Kampus</p>
    <p class="text-xs mt-2">&copy; 2026 SiPus Kampus. Semua Hak Dilindungi.</p>
</footer>

</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Buku - SiPus Kampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    <div class="max-w-4xl mx-auto px-4 py-8">

        <div class="bg-white rounded-xl shadow-md p-6 md:p-8">

            <h1 class="text-3xl font-bold text-blue-800 mb-2">
                Detail Buku
            </h1>

            <p class="text-gray-600 mb-6">
                Informasi lengkap koleksi perpustakaan SiPus Kampus.
            </p>

            <div class="border-b pb-5 mb-5">

                <h2 class="text-2xl font-bold text-gray-800">
                    {{ $buku->judul }}
                </h2>

                <p class="text-gray-500 mt-2">
                    Kategori: {{ $buku->kategori }}
                </p>

            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <p class="text-sm text-gray-500">Penulis</p>
                    <p class="font-semibold text-gray-800">
                        {{ $buku->penulis }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Penerbit</p>
                    <p class="font-semibold text-gray-800">
                        {{ $buku->penerbit }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Tahun Terbit</p>
                    <p class="font-semibold text-gray-800">
                        {{ $buku->tahun_terbit }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">ISBN</p>
                    <p class="font-semibold text-gray-800">
                        {{ $buku->isbn }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Kategori</p>
                    <p class="font-semibold text-gray-800">
                        {{ $buku->kategori }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Stok Buku</p>

                    @if ($buku->stok > 0)
                        <p class="font-semibold text-green-600">
                            {{ $buku->stok }} tersedia
                        </p>
                    @else
                        <p class="font-semibold text-red-600">
                            Stok habis
                        </p>
                    @endif

                </div>

            </div>

            <div class="mt-6">

                <p class="text-sm text-gray-500 mb-2">
                    Deskripsi Buku
                </p>

                <p class="text-gray-700 leading-relaxed">
                    {{ $buku->deskripsi ?: 'Tidak ada deskripsi buku.' }}
                </p>

            </div>

            <div class="mt-8 flex flex-wrap gap-3">

                <a href="{{ route('opac.index') }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg">
                    Kembali ke Katalog
                </a>

                <a href="{{ route('dashboard') }}"
                   class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-3 rounded-lg">
                    Dashboard
                </a>

            </div>

        </div>

    </div>

</body>
</html>

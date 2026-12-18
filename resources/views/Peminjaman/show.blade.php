<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Peminjaman - SiPus Kampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <header class="bg-blue-900 text-white p-5">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-2xl font-bold">SiPus Kampus</h1>
            <p class="text-blue-200">Detail Peminjaman Buku</p>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 py-8">

        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Detail Peminjaman</h2>
                <p class="text-gray-500">Informasi lengkap transaksi peminjaman.</p>
            </div>

            <a href="{{ route('peminjaman.index') }}"
               class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg">
                Kembali
            </a>
        </div>

        <!-- INFORMASI ANGGOTA -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Informasi Anggota</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500">Nama Anggota</p>
                    <p class="font-semibold">{{ $peminjaman->anggota->nama ?? '-' }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">NIM</p>
                    <p class="font-semibold">{{ $peminjaman->anggota->nim ?? '-' }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Kelas</p>
                    <p class="font-semibold">{{ $peminjaman->anggota->kelas ?? '-' }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Jurusan</p>
                    <p class="font-semibold">{{ $peminjaman->anggota->jurusan ?? '-' }}</p>
                </div>
            </div>
        </div>

        <!-- INFORMASI BUKU -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Informasi Buku</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500">Judul Buku</p>
                    <p class="font-semibold">{{ $peminjaman->buku->judul ?? '-' }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Penulis</p>
                    <p class="font-semibold">{{ $peminjaman->buku->penulis ?? '-' }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Penerbit</p>
                    <p class="font-semibold">{{ $peminjaman->buku->penerbit ?? '-' }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Kategori</p>
                    <p class="font-semibold">{{ $peminjaman->buku->kategori ?? '-' }}</p>
                </div>
            </div>
        </div>

        <!-- INFORMASI TRANSAKSI -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Informasi Transaksi</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <p class="text-sm text-gray-500">Tanggal Pinjam</p>
                    <p class="font-semibold">
                        {{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d-m-Y') }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Tanggal Jatuh Tempo</p>
                    <p class="font-semibold">
                        {{ \Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->format('d-m-Y') }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Status Peminjaman</p>

                    @if($peminjaman->status === 'Dipinjam')
                        <span class="inline-block bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">
                            Dipinjam
                        </span>
                    @else
                        <span class="inline-block bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                            {{ $peminjaman->status ?? '-' }}
                        </span>
                    @endif
                </div>

                <div>
                    <p class="text-sm text-gray-500">Jumlah Denda</p>
                    <p class="font-semibold">
                        Rp{{ number_format($peminjaman->jumlah_denda ?? 0, 0, ',', '.') }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Status Denda</p>
                    <p class="font-semibold">
                        {{ $peminjaman->status_denda ?? 'Belum Ada' }}
                    </p>
                </div>

            </div>
        </div>

        <div class="text-center text-sm text-gray-500 mt-6">
            SiPus Kampus - Sistem Informasi Perpustakaan Kampus
        </div>

    </main>

</body>
</html>

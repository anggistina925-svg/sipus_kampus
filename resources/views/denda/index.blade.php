<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Denda - SiPus Kampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<header class="bg-blue-900 text-white p-5">
    <div class="max-w-6xl mx-auto">
        <h1 class="text-2xl font-bold">SiPus Kampus</h1>
        <p class="text-blue-200">Pembayaran Denda Perpustakaan</p>
    </div>
</header>

<main class="max-w-6xl mx-auto p-6">

    <h2 class="text-2xl font-bold text-gray-800 mb-2">
        Daftar Denda Anggota
    </h2>

    <p class="text-gray-600 mb-6">
        Kelola dan catat pembayaran denda keterlambatan buku.
    </p>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 text-red-800 p-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-3">No.</th>
                    <th class="p-3">Nama Anggota</th>
                    <th class="p-3">Judul Buku</th>
                    <th class="p-3">Tanggal Kembali</th>
                    <th class="p-3">Jumlah Denda</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($peminjamans as $index => $peminjaman)
                    <tr class="border-t hover:bg-gray-50">

                        <td class="p-3">{{ $index + 1 }}</td>

                        <td class="p-3">
                            {{ $peminjaman->anggota->nama ?? '-' }}
                        </td>

                        <td class="p-3">
                            {{ $peminjaman->buku->judul ?? '-' }}
                        </td>

                        <td class="p-3">
                            {{ $peminjaman->tanggal_kembali ?? '-' }}
                        </td>

                        <td class="p-3 font-semibold">
                            Rp{{ number_format($peminjaman->jumlah_denda, 0, ',', '.') }}
                        </td>

                        <td class="p-3">
                            @if($peminjaman->status_denda === 'Lunas')
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-semibold">
                                    Lunas
                                </span>
                            @else
                                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm font-semibold">
                                    Belum Dibayar
                                </span>
                            @endif
                        </td>

                        <td class="p-3">
                            @if($peminjaman->jumlah_denda > 0 && $peminjaman->status_denda !== 'Lunas')

                                <form action="{{ route('denda.bayar', $peminjaman->id) }}" method="POST">
                                    @csrf

                                    <button type="submit"
                                        onclick="return confirm('Catat pembayaran denda ini?')"
                                        class="bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded">
                                        Bayar
                                    </button>
                                </form>

                            @else
                                <span class="text-green-700 font-semibold">
                                    Lunas
                                </span>
                            @endif
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-6 text-center text-gray-500">
                            Belum ada anggota yang memiliki denda.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <a href="{{ route('dashboard') }}"
       class="inline-block mt-5 text-blue-700 hover:underline">
        ← Kembali ke Dashboard
    </a>

</main>

</body>
</html>
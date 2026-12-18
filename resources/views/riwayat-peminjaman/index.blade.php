<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman - SiPus Kampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

<header class="bg-blue-800 text-white p-6">
    <div class="max-w-6xl mx-auto flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold">Riwayat Peminjaman</h1>
            <p>SiPus Kampus</p>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="bg-red-600 px-4 py-2 rounded">
                Logout
            </button>
        </form>
    </div>
</header>

<main class="max-w-6xl mx-auto p-6">

    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h2 class="text-xl font-bold mb-2">
            Halo, {{ auth()->user()->name }}
        </h2>
        <p class="text-gray-600">
            Berikut daftar peminjaman buku milik Anda.
        </p>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow overflow-x-auto">

        <table class="w-full text-sm text-left">
            <thead class="bg-blue-700 text-white">
                <tr>
                    <th class="p-3">No.</th>
                    <th class="p-3">Judul Buku</th>
                    <th class="p-3">Tanggal Pinjam</th>
                    <th class="p-3">Jatuh Tempo</th>
                    <th class="p-3">Status Peminjaman</th>
                    <th class="p-3">Pengajuan Perpanjangan</th>
                </tr>
            </thead>

            <tbody>
                @forelse($peminjamans as $item)
                    <tr class="border-b">

                        <td class="p-3">
                            {{ $loop->iteration }}
                        </td>

                        <td class="p-3">
                            {{ $item->buku->judul ?? '-' }}
                        </td>

                        <td class="p-3">
                            {{ $item->tanggal_pinjam }}
                        </td>

                        <td class="p-3">
                            {{ $item->tanggal_jatuh_tempo }}
                        </td>

                        <td class="p-3">
                            {{ $item->status }}
                        </td>

                        <td class="p-3">

                            @php
                                $pengajuan = $item->perpanjangans
                                    ->sortByDesc('id')
                                    ->first();
                            @endphp

                            @if($item->status !== 'Dipinjam')

                                <span class="text-gray-500">
                                    Tidak tersedia
                                </span>

                            @elseif($pengajuan && $pengajuan->status === 'Menunggu')

                                <span class="text-yellow-700 font-semibold">
                                    Menunggu persetujuan
                                </span>

                            @else

                                @if($pengajuan && $pengajuan->status === 'Disetujui')
                                    <span class="text-green-700 font-semibold block mb-2">
                                        Perpanjangan sebelumnya Disetujui
                                    </span>
                                @elseif($pengajuan && $pengajuan->status === 'Ditolak')
                                    <span class="text-red-700 font-semibold block mb-2">
                                        Pengajuan sebelumnya Ditolak
                                    </span>
                                @endif

                                <form action="{{ route('perpanjangan.store', $item->id) }}"
                                      method="POST">
                                    @csrf

                                    <button type="submit"
                                        class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded">
                                        Ajukan Perpanjangan
                                    </button>
                                </form>

                            @endif

                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="p-6 text-center text-gray-500">
                            Belum ada riwayat peminjaman.
                        </td>
                    </tr>

                @endforelse
            </tbody>
        </table>

    </div>

    <a href="{{ route('opac.index') }}"
       class="inline-block mt-6 bg-gray-600 text-white px-5 py-2 rounded">
        Kembali ke Katalog Buku
    </a>

</main>

</body>
</html>

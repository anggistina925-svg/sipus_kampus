<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpanjangan Peminjaman - SiPus Kampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<div class="container mx-auto px-6 py-8">

    <h1 class="text-2xl font-bold text-gray-800 mb-2">
        Perpanjangan Masa Peminjaman
    </h1>

    <p class="text-gray-600 mb-6">
        SiPus Kampus - Sistem Informasi Perpustakaan Kampus
    </p>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="bg-white rounded-lg shadow overflow-x-auto">

        <table class="w-full text-sm text-left">
            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="p-3">No.</th>
                    <th class="p-3">Nama Anggota</th>
                    <th class="p-3">Judul Buku</th>
                    <th class="p-3">Jatuh Tempo Lama</th>
                    <th class="p-3">Jatuh Tempo Baru</th>
                    <th class="p-3">Tanggal Pengajuan</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($perpanjangans as $item)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3">{{ $loop->iteration }}</td>

                        <td class="p-3">
                            {{ $item->peminjaman->anggota->nama ?? '-' }}
                        </td>

                        <td class="p-3">
                            {{ $item->peminjaman->buku->judul ?? '-' }}
                        </td>

                        <td class="p-3">
                            {{ $item->tanggal_jatuh_tempo_lama }}
                        </td>

                        <td class="p-3">
                            {{ $item->tanggal_jatuh_tempo_baru }}
                        </td>

                        <td class="p-3">
                            {{ $item->tanggal_pengajuan }}
                        </td>

                        <td class="p-3">
                            @if($item->status === 'Menunggu')
                                <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded">
                                    Menunggu
                                </span>
                            @elseif($item->status === 'Disetujui')
                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded">
                                    Disetujui
                                </span>
                            @else
                                <span class="bg-red-100 text-red-700 px-2 py-1 rounded">
                                    Ditolak
                                </span>
                            @endif
                        </td>

                        <td class="p-3">
                            @if($item->status === 'Menunggu')
                                <div class="flex gap-2">

                                    <form action="{{ route('perpanjangan.updateStatus', $item->id) }}"
                                          method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <input type="hidden" name="status" value="Disetujui">

                                        <button type="submit"
                                            onclick="return confirm('Setujui pengajuan ini?')"
                                            class="bg-green-600 text-white px-3 py-1 rounded">
                                            Setujui
                                        </button>
                                    </form>

                                    <form action="{{ route('perpanjangan.updateStatus', $item->id) }}"
                                          method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <input type="hidden" name="status" value="Ditolak">

                                        <button type="submit"
                                            onclick="return confirm('Tolak pengajuan ini?')"
                                            class="bg-red-600 text-white px-3 py-1 rounded">
                                            Tolak
                                        </button>
                                    </form>

                                </div>
                            @else
                                <span class="text-gray-500">
                                    Sudah diproses
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="p-6 text-center text-gray-500">
                            Belum ada pengajuan perpanjangan peminjaman.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

    <a href="{{ route('dashboard') }}"
       class="inline-block mt-6 bg-gray-700 text-white px-4 py-2 rounded">
        Kembali ke Dashboard
    </a>

</div>

</body>
</html>

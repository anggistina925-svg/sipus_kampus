<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi Buku - SiPus Kampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    <div class="max-w-6xl mx-auto px-6 py-10">

        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-blue-800">
                    Reservasi Buku
                </h1>
                <p class="text-gray-600 mt-2">
                    Kelola daftar pemesanan buku perpustakaan.
                </p>
            </div>

            <a href="{{ route('dashboard') }}"
               class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-2 rounded-lg">
                Kembali ke Dashboard
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-5">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-5">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-5">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="bg-white rounded-xl shadow overflow-x-auto">

            <table class="w-full text-left border-collapse">

                <thead class="bg-blue-800 text-white">
                    <tr>
                        <th class="p-4">No.</th>
                        <th class="p-4">Nama Anggota</th>
                        <th class="p-4">Judul Buku</th>
                        <th class="p-4">Tanggal Reservasi</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($reservasis as $reservasi)

                        <tr class="border-b hover:bg-gray-50">

                            <td class="p-4">
                                {{ $loop->iteration }}
                            </td>

                            <td class="p-4">
                                {{ $reservasi->anggota->nama ?? '-' }}
                            </td>

                            <td class="p-4">
                                {{ $reservasi->buku->judul ?? '-' }}
                            </td>

                            <td class="p-4">
                                {{ $reservasi->tanggal_reservasi }}
                            </td>

                            <td class="p-4">

                                @if($reservasi->status === 'Menunggu')
                                    <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm">
                                        Menunggu
                                    </span>
                                @elseif($reservasi->status === 'Disetujui')
                                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">
                                        Disetujui
                                    </span>
                                @elseif($reservasi->status === 'Ditolak')
                                    <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm">
                                        Ditolak
                                    </span>
                                @else
                                    <span class="bg-gray-100 text-gray-800 px-3 py-1 rounded-full text-sm">
                                        {{ $reservasi->status }}
                                    </span>
                                @endif

                            </td>

                            <td class="p-4">

                                @if($reservasi->status === 'Menunggu')

                                    <div class="flex flex-wrap gap-2">

                                        <form action="{{ route('reservasi.updateStatus', $reservasi->id) }}"
                                              method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden" name="status" value="Disetujui">

                                            <button type="submit"
                                                onclick="return confirm('Apakah Anda yakin ingin menyetujui reservasi ini?')"
                                                class="bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded">
                                                Setujui
                                            </button>
                                        </form>

                                        <form action="{{ route('reservasi.updateStatus', $reservasi->id) }}"
                                              method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden" name="status" value="Ditolak">

                                            <button type="submit"
                                                onclick="return confirm('Apakah Anda yakin ingin menolak reservasi ini?')"
                                                class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded">
                                                Tolak
                                            </button>
                                        </form>

                                    </div>

                                @else

                                    <span class="text-gray-500 text-sm">
                                        Sudah diproses
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6"
                                class="p-6 text-center text-gray-500">
                                Belum ada data reservasi buku.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengembalian Buku - SiPus Kampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    <header class="bg-blue-900 text-white p-5">
        <div class="max-w-6xl mx-auto">
            <h1 class="text-2xl font-bold">SiPus Kampus</h1>
            <p class="text-blue-200">Pengembalian Buku</p>
        </div>
    </header>

    <main class="max-w-6xl mx-auto p-6">

        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-800">
                Daftar Pengembalian Buku
            </h2>

            <p class="text-gray-600 mt-1">
                Pilih buku yang sudah dikembalikan oleh anggota.
            </p>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow overflow-x-auto">

            <table class="w-full text-left">

                <thead class="bg-gray-200">
                    <tr>
                        <th class="p-3">No.</th>
                        <th class="p-3">Nama Anggota</th>
                        <th class="p-3">Judul Buku</th>
                        <th class="p-3">Tanggal Pinjam</th>
                        <th class="p-3">Jatuh Tempo</th>
                        <th class="p-3">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($peminjamans as $index => $peminjaman)

                        <tr class="border-t">

                            <td class="p-3">
                                {{ $index + 1 }}
                            </td>

                            <td class="p-3">
                                {{ $peminjaman->anggota->nama ?? '-' }}
                            </td>

                            <td class="p-3">
                                {{ $peminjaman->buku->judul ?? '-' }}
                            </td>

                            <td class="p-3">
                                {{ $peminjaman->tanggal_pinjam }}
                            </td>

                            <td class="p-3">
                                {{ $peminjaman->tanggal_jatuh_tempo }}
                            </td>

                            <td class="p-3">

                                <form action="{{ route('pengembalian.store', $peminjaman->id) }}"
                                      method="POST">

                                    @csrf

                                    <button type="submit"
                                            onclick="return confirm('Apakah buku ini sudah dikembalikan?')"
                                            class="bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded">
                                        Kembalikan
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6"
                                class="p-6 text-center text-gray-500">
                                Tidak ada buku yang sedang dipinjam.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <a href="{{ route('dashboard') }}"
           class="inline-block mt-5 text-blue-700">
            ← Kembali ke Dashboard
        </a>

    </main>

</body>
</html>
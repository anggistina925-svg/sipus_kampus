<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Buku - SiPus Kampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <header class="bg-blue-900 text-white p-5">
        <div class="max-w-6xl mx-auto">
            <h1 class="text-2xl font-bold">SiPus Kampus</h1>
            <p class="text-blue-200">Sistem Informasi Perpustakaan Kampus</p>
        </div>
    </header>

    <main class="max-w-6xl mx-auto p-6">

        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Daftar Buku</h2>
                <p class="text-gray-600">Kelola koleksi buku perpustakaan.</p>
            </div>

            <a href="{{ route('buku.create') }}"
               class="bg-blue-700 text-white px-4 py-2 rounded-lg hover:bg-blue-800">
                + Tambah Buku
            </a>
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
                        <th class="p-3">Judul Buku</th>
                        <th class="p-3">Penulis</th>
                        <th class="p-3">Kategori</th>
                        <th class="p-3">Stok</th>
                        <th class="p-3">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($bukus as $index => $buku)
                        <tr class="border-t">
                            <td class="p-3">{{ $index + 1 }}</td>
                            <td class="p-3 font-semibold">{{ $buku->judul }}</td>
                            <td class="p-3">{{ $buku->penulis }}</td>
                            <td class="p-3">{{ $buku->kategori ?? '-' }}</td>
                            <td class="p-3">{{ $buku->stok }}</td>
                            <td class="p-3">
                                <a href="{{ route('buku.show', $buku->id) }}"
                                   class="text-blue-600">Detail</a>
                                |
                                <a href="{{ route('buku.edit', $buku->id) }}"
                                   class="text-yellow-600">Edit</a>
                                |
                                <form action="{{ route('buku.destroy', $buku->id) }}"
                                      method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            onclick="return confirm('Hapus buku ini?')"
                                            class="text-red-600">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-6 text-center text-gray-500">
                                Belum ada data buku.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </main>

</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota - SiPus Kampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <header class="bg-blue-900 text-white p-5">
        <div class="max-w-6xl mx-auto">
            <h1 class="text-2xl font-bold">SiPus Kampus</h1>
            <p class="text-blue-200">Data Anggota Perpustakaan</p>
        </div>
    </header>

    <main class="max-w-6xl mx-auto p-6">

        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    Daftar Anggota
                </h2>
                <p class="text-gray-600">
                    Kelola data anggota perpustakaan kampus.
                </p>
            </div>

            <a href="{{ route('anggota.create') }}"
               class="bg-blue-700 text-white px-4 py-2 rounded-lg">
                + Tambah Anggota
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
                        <th class="p-3">Nama</th>
                        <th class="p-3">NIM</th>
                        <th class="p-3">Kelas</th>
                        <th class="p-3">Jurusan</th>
                        <th class="p-3">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($anggotas as $index => $anggota)
                        <tr class="border-t">
                            <td class="p-3">{{ $index + 1 }}</td>
                            <td class="p-3 font-semibold">
                                {{ $anggota->nama }}
                            </td>
                            <td class="p-3">{{ $anggota->nim }}</td>
                            <td class="p-3">{{ $anggota->kelas ?? '-' }}</td>
                            <td class="p-3">{{ $anggota->jurusan ?? '-' }}</td>
                            <td class="p-3">
                                <a href="{{ route('anggota.show', $anggota->id) }}"
                                   class="text-blue-600">Detail</a>
                                |
                                <a href="{{ route('anggota.edit', $anggota->id) }}"
                                   class="text-yellow-600">Edit</a>
                                |
                                <form action="{{ route('anggota.destroy', $anggota->id) }}"
                                      method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            onclick="return confirm('Hapus anggota ini?')"
                                            class="text-red-600">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6"
                                class="p-6 text-center text-gray-500">
                                Belum ada data anggota.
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

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku - SiPus Kampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <header class="bg-blue-900 text-white p-5">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-2xl font-bold">SiPus Kampus</h1>
            <p class="text-blue-200">Edit Koleksi Buku</p>
        </div>
    </header>

    <main class="max-w-4xl mx-auto p-6">
        <div class="bg-white p-6 rounded-xl shadow">
            <h2 class="text-2xl font-bold mb-6">Form Edit Buku</h2>

            @if($errors->any())
                <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('buku.update', $buku->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block mb-2 font-semibold">Judul Buku</label>
                    <input type="text" name="judul"
                           value="{{ old('judul', $buku->judul) }}"
                           class="w-full border rounded-lg p-3" required>
                </div>

                <div class="mb-4">
                    <label class="block mb-2 font-semibold">Penulis</label>
                    <input type="text" name="penulis"
                           value="{{ old('penulis', $buku->penulis) }}"
                           class="w-full border rounded-lg p-3" required>
                </div>

                <div class="mb-4">
                    <label class="block mb-2 font-semibold">Penerbit</label>
                    <input type="text" name="penerbit"
                           value="{{ old('penerbit', $buku->penerbit) }}"
                           class="w-full border rounded-lg p-3">
                </div>

                <div class="mb-4">
                    <label class="block mb-2 font-semibold">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit"
                           value="{{ old('tahun_terbit', $buku->tahun_terbit) }}"
                           class="w-full border rounded-lg p-3">
                </div>

                <div class="mb-4">
                    <label class="block mb-2 font-semibold">ISBN</label>
                    <input type="text" name="isbn"
                           value="{{ old('isbn', $buku->isbn) }}"
                           class="w-full border rounded-lg p-3">
                </div>

                <div class="mb-4">
                    <label class="block mb-2 font-semibold">Kategori</label>
                    <input type="text" name="kategori"
                           value="{{ old('kategori', $buku->kategori) }}"
                           class="w-full border rounded-lg p-3">
                </div>

                <div class="mb-4">
                    <label class="block mb-2 font-semibold">Stok</label>
                    <input type="number" name="stok"
                           value="{{ old('stok', $buku->stok) }}"
                           min="0" class="w-full border rounded-lg p-3" required>
                </div>

                <div class="mb-6">
                    <label class="block mb-2 font-semibold">Deskripsi</label>
                    <textarea name="deskripsi" rows="4"
                              class="w-full border rounded-lg p-3">{{ old('deskripsi', $buku->deskripsi) }}</textarea>
                </div>

                <div class="flex gap-3">
                    <button type="submit"
                            class="bg-blue-700 text-white px-5 py-3 rounded-lg">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('buku.index') }}"
                       class="bg-gray-300 px-5 py-3 rounded-lg">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Buku - SiPus Kampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <header class="bg-blue-900 text-white p-5">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-2xl font-bold">SiPus Kampus</h1>
            <p class="text-blue-200">Detail Koleksi Buku</p>
        </div>
    </header>

    <main class="max-w-4xl mx-auto p-6">
        <div class="bg-white p-6 rounded-xl shadow">
            <h2 class="text-2xl font-bold mb-5">Detail Buku</h2>

            <p class="mb-3"><strong>Judul:</strong> {{ $buku->judul }}</p>
            <p class="mb-3"><strong>Penulis:</strong> {{ $buku->penulis }}</p>
            <p class="mb-3"><strong>Penerbit:</strong> {{ $buku->penerbit ?? '-' }}</p>
            <p class="mb-3"><strong>Tahun Terbit:</strong> {{ $buku->tahun_terbit ?? '-' }}</p>
            <p class="mb-3"><strong>ISBN:</strong> {{ $buku->isbn ?? '-' }}</p>
            <p class="mb-3"><strong>Kategori:</strong> {{ $buku->kategori ?? '-' }}</p>
            <p class="mb-3"><strong>Stok:</strong> {{ $buku->stok }}</p>
            <p class="mb-3"><strong>Deskripsi:</strong> {{ $buku->deskripsi ?? '-' }}</p>

            <a href="{{ route('buku.index') }}"
               class="inline-block bg-blue-700 text-white px-5 py-3 rounded-lg mt-4">
                Kembali ke Daftar Buku
            </a>
        </div>
    </main>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Anggota - SiPus Kampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <header class="bg-blue-900 text-white p-5">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-2xl font-bold">SiPus Kampus</h1>
            <p class="text-blue-200">Detail Anggota Perpustakaan</p>
        </div>
    </header>

    <main class="max-w-4xl mx-auto p-6">
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-2xl font-bold mb-5">
                Detail Anggota
            </h2>

            <div class="space-y-4">
                <p><strong>Nama:</strong> {{ $anggota->nama }}</p>
                <p><strong>NIM:</strong> {{ $anggota->nim }}</p>
                <p><strong>Kelas:</strong> {{ $anggota->kelas ?? '-' }}</p>
                <p><strong>Jurusan:</strong> {{ $anggota->jurusan ?? '-' }}</p>
                <p><strong>Email:</strong> {{ $anggota->email ?? '-' }}</p>
                <p><strong>No. Telepon:</strong> {{ $anggota->no_telepon ?? '-' }}</p>
                <p><strong>Alamat:</strong> {{ $anggota->alamat ?? '-' }}</p>
            </div>

            <a href="{{ route('anggota.index') }}"
               class="inline-block mt-6 bg-blue-700 text-white px-4 py-2 rounded-lg">
                Kembali ke Daftar Anggota
            </a>
        </div>
    </main>

</body>
</html>

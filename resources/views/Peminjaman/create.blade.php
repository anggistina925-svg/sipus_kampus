<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Peminjaman - SiPus Kampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <header class="bg-blue-900 text-white p-5">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-2xl font-bold">SiPus Kampus</h1>
            <p class="text-blue-200">Form Peminjaman Buku</p>
        </div>
    </header>

    <main class="max-w-4xl mx-auto p-6">
        <div class="bg-white rounded-lg shadow p-6">

            <h2 class="text-2xl font-bold mb-5">
                Tambah Peminjaman
            </h2>

            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if($bukus->isEmpty())
                <p class="bg-yellow-100 text-yellow-800 p-3 rounded mb-4">
                    Belum ada buku yang tersedia. Tambahkan buku atau periksa stok terlebih dahulu.
                </p>
            @endif

            @if($anggotas->isEmpty())
                <p class="bg-yellow-100 text-yellow-800 p-3 rounded mb-4">
                    Belum ada anggota terdaftar. Tambahkan anggota terlebih dahulu.
                </p>
            @endif

            <form action="{{ route('peminjaman.store') }}" method="POST">
                @csrf

                <div class="space-y-4">

                    <div>
                        <label class="block font-semibold mb-1">
                            Pilih Buku
                        </label>
                        <select name="buku_id"
                                class="w-full border rounded p-2"
                                required>
                            <option value="">-- Pilih Buku --</option>

                            @foreach($bukus as $buku)
                                <option value="{{ $buku->id }}"
                                    {{ old('buku_id') == $buku->id ? 'selected' : '' }}>
                                    {{ $buku->judul }} (Stok: {{ $buku->stok }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold mb-1">
                            Pilih Anggota
                        </label>
                        <select name="anggota_id"
                                class="w-full border rounded p-2"
                                required>
                            <option value="">-- Pilih Anggota --</option>

                            @foreach($anggotas as $anggota)
                                <option value="{{ $anggota->id }}"
                                    {{ old('anggota_id') == $anggota->id ? 'selected' : '' }}>
                                    {{ $anggota->nama }} - {{ $anggota->nim }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold mb-1">
                            Tanggal Pinjam
                        </label>
                        <input type="date"
                               name="tanggal_pinjam"
                               value="{{ old('tanggal_pinjam', date('Y-m-d')) }}"
                               class="w-full border rounded p-2"
                               required>
                    </div>

                    <div>
                        <label class="block font-semibold mb-1">
                            Tanggal Jatuh Tempo
                        </label>
                        <input type="date"
                               name="tanggal_jatuh_tempo"
                               value="{{ old('tanggal_jatuh_tempo') }}"
                               class="w-full border rounded p-2"
                               required>
                    </div>

                </div>

                <div class="mt-6">
                    <button type="submit"
                            class="bg-blue-700 text-white px-5 py-2 rounded-lg"
                            {{ $bukus->isEmpty() || $anggotas->isEmpty() ? 'disabled' : '' }}>
                        Simpan Peminjaman
                    </button>

                    <a href="{{ route('peminjaman.index') }}"
                       class="inline-block ml-2 text-blue-700">
                        Batal
                    </a>
                </div>

            </form>
        </div>
    </main>

</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Anggota - SiPus Kampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <header class="bg-blue-900 text-white p-5">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-2xl font-bold">SiPus Kampus</h1>
            <p class="text-blue-200">Tambah Anggota Perpustakaan</p>
        </div>
    </header>

    <main class="max-w-4xl mx-auto p-6">
        <div class="bg-white p-6 rounded-xl shadow">

            <h2 class="text-2xl font-bold mb-6">
                Form Tambah Anggota
            </h2>

            @if($errors->any())
                <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('anggota.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="block mb-2 font-semibold">Nama Lengkap</label>
                    <input type="text" name="nama"
                           value="{{ old('nama') }}"
                           class="w-full border rounded-lg p-3" required>
                </div>

                <div class="mb-4">
                    <label class="block mb-2 font-semibold">NIM</label>
                    <input type="text" name="nim"
                           value="{{ old('nim') }}"
                           class="w-full border rounded-lg p-3" required>
                </div>

                <div class="mb-4">
                    <label class="block mb-2 font-semibold">Kelas</label>
                    <input type="text" name="kelas"
                           value="{{ old('kelas') }}"
                           class="w-full border rounded-lg p-3">
                </div>

                <div class="mb-4">
                    <label class="block mb-2 font-semibold">Jurusan</label>
                    <input type="text" name="jurusan"
                           value="{{ old('jurusan') }}"
                           class="w-full border rounded-lg p-3">
                </div>

                <div class="mb-4">
                    <label class="block mb-2 font-semibold">Email</label>
                    <input type="email" name="email"
                           value="{{ old('email') }}"
                           class="w-full border rounded-lg p-3">
                </div>

                <div class="mb-4">
                    <label class="block mb-2 font-semibold">Nomor Telepon</label>
                    <input type="text" name="no_telepon"
                           value="{{ old('no_telepon') }}"
                           class="w-full border rounded-lg p-3">
                </div>

                <div class="mb-6">
                    <label class="block mb-2 font-semibold">Alamat</label>
                    <textarea name="alamat" rows="4"
                              class="w-full border rounded-lg p-3">{{ old('alamat') }}</textarea>
                </div>

                <div class="flex gap-3">
                    <button type="submit"
                            class="bg-blue-700 text-white px-5 py-3 rounded-lg">
                        Simpan Anggota
                    </button>

                    <a href="{{ route('anggota.index') }}"
                       class="bg-gray-300 px-5 py-3 rounded-lg">
                        Kembali
                    </a>
                </div>
            </form>

        </div>
    </main>

</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Anggota - SiPus Kampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <header class="bg-blue-900 text-white p-5">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-2xl font-bold">SiPus Kampus</h1>
            <p class="text-blue-200">Edit Data Anggota</p>
        </div>
    </header>

    <main class="max-w-4xl mx-auto p-6">
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-2xl font-bold mb-5">Edit Anggota</h2>

            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('anggota.update', $anggota->id) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div class="space-y-4">
                    <div>
                        <label>Nama</label>
                        <input type="text" name="nama"
                            value="{{ old('nama', $anggota->nama) }}"
                            class="w-full border rounded p-2" required>
                    </div>

                    <div>
                        <label>NIM</label>
                        <input type="text" name="nim"
                            value="{{ old('nim', $anggota->nim) }}"
                            class="w-full border rounded p-2" required>
                    </div>

                    <div>
                        <label>Kelas</label>
                        <input type="text" name="kelas"
                            value="{{ old('kelas', $anggota->kelas) }}"
                            class="w-full border rounded p-2">
                    </div>

                    <div>
                        <label>Jurusan</label>
                        <input type="text" name="jurusan"
                            value="{{ old('jurusan', $anggota->jurusan) }}"
                            class="w-full border rounded p-2">
                    </div>

                    <div>
                        <label>Email</label>
                        <input type="email" name="email"
                            value="{{ old('email', $anggota->email) }}"
                            class="w-full border rounded p-2">
                    </div>

                    <div>
                        <label>No. Telepon</label>
                        <input type="text" name="no_telepon"
                            value="{{ old('no_telepon', $anggota->no_telepon) }}"
                            class="w-full border rounded p-2">
                    </div>

                    <div>
                        <label>Alamat</label>
                        <textarea name="alamat"
                            class="w-full border rounded p-2">{{ old('alamat', $anggota->alamat) }}</textarea>
                    </div>
                </div>

                <button type="submit"
                    class="mt-5 bg-blue-700 text-white px-5 py-2 rounded-lg">
                    Simpan Perubahan
                </button>

                <a href="{{ route('anggota.index') }}"
                    class="inline-block ml-2 text-blue-700">
                    Batal
                </a>
            </form>
        </div>
    </main>

</body>
</html>

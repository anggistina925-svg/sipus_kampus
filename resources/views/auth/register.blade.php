<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - SiPus Kampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white w-full max-w-xl rounded-2xl shadow-lg p-8">

        <div class="text-center mb-6">
            <h1 class="text-3xl font-bold text-blue-700">SiPus Kampus</h1>
            <p class="text-gray-500 mt-2">Sistem Informasi Perpustakaan Kampus</p>
            <h2 class="text-xl font-semibold mt-6">Registrasi Anggota Baru</h2>
            <p class="text-sm text-gray-500 mt-1">Lengkapi data diri untuk membuat akun.</p>
        </div>

        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register.store') }}" method="POST">
            @csrf

            <h3 class="font-semibold text-gray-700 mb-4">Identitas Anggota</h3>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-3"
                    placeholder="Masukkan nama lengkap">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">NIM</label>
                <input type="text" name="nim" value="{{ old('nim') }}" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-3"
                    placeholder="Masukkan NIM">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Kelas</label>
                    <input type="text" name="kelas" value="{{ old('kelas') }}" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-3"
                        placeholder="Contoh: 3A">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Jurusan</label>
                    <input type="text" name="jurusan" value="{{ old('jurusan') }}" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-3"
                        placeholder="Masukkan jurusan">
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-3"
                    placeholder="Masukkan email aktif">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Nomor Telepon</label>
                <input type="text" name="no_telepon" value="{{ old('no_telepon') }}" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-3"
                    placeholder="Masukkan nomor telepon">
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">Alamat</label>
                <textarea name="alamat" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-3"
                    rows="3" placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>
            </div>

            <hr class="my-6">

            <h3 class="font-semibold text-gray-700 mb-4">Informasi Akun</h3>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Password</label>
                <input type="password" name="password" required minlength="8"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3"
                    placeholder="Minimal 8 karakter">
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required minlength="8"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3"
                    placeholder="Ulangi password">
            </div>

            <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg">
                Daftar Sekarang
            </button>
        </form>

        <p class="text-center text-gray-600 mt-6">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-blue-600 font-semibold hover:underline">
                Login di sini
            </a>
        </p>

    </div>

</body>
</html>

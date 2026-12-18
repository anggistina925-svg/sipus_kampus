<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SiPus Kampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white w-full max-w-md rounded-2xl shadow-lg p-8">

        <div class="text-center mb-6">
            <h1 class="text-3xl font-bold text-blue-700">SiPus Kampus</h1>
            <p class="text-gray-500 mt-2">Sistem Informasi Perpustakaan Kampus</p>
            <h2 class="text-xl font-semibold mt-6">Login Akun</h2>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <!-- EMAIL -->
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Masukkan email"
                >
            </div>

            <!-- PASSWORD -->
            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">
                    Password
                </label>

                <div class="relative">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 pr-12 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Masukkan password"
                    >

                    <!-- TOMBOL TAMPILKAN PASSWORD -->
                    <button
                        type="button"
                        id="togglePassword"
                        class="absolute inset-y-0 right-0 flex items-center px-4 text-gray-500 hover:text-blue-600"
                        aria-label="Tampilkan password"
                        aria-pressed="false"
                    >
                        <!-- IKON MATA TERTUTUP -->
                        <svg
                            id="eyeClosed"
                            xmlns="http://www.w3.org/2000/svg"
                            width="22"
                            height="22"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="M3 3l18 18"/>
                            <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                            <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c5 0 9 5 9 7a9.8 9.8 0 0 1-2.1 3.2"/>
                            <path d="M6.2 6.2C4.2 7.5 3 9.8 3 12c0 2 4 7 9 7 1 0 2-.2 2.9-.6"/>
                        </svg>

                        <!-- IKON MATA TERBUKA -->
                        <svg
                            id="eyeOpen"
                            xmlns="http://www.w3.org/2000/svg"
                            width="22"
                            height="22"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="hidden"
                        >
                            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- LOGIN BUTTON -->
            <button
                type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition"
            >
                Login
            </button>

        </form>

        <p class="text-center text-gray-600 mt-6">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-blue-600 font-semibold hover:underline">
                Daftar di sini
            </a>
        </p>

        <div class="text-center mt-4">
            <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-blue-600 text-sm">
                Kembali ke Dashboard
            </a>
        </div>

    </div>

    <!-- JAVASCRIPT TOGGLE PASSWORD -->
    <script>
        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');
        const eyeOpen = document.getElementById('eyeOpen');
        const eyeClosed = document.getElementById('eyeClosed');

        togglePassword.addEventListener('click', function () {

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';

                eyeOpen.classList.remove('hidden');
                eyeClosed.classList.add('hidden');

                togglePassword.setAttribute('aria-label', 'Sembunyikan password');
                togglePassword.setAttribute('aria-pressed', 'true');

            } else {
                passwordInput.type = 'password';

                eyeOpen.classList.add('hidden');
                eyeClosed.classList.remove('hidden');

                togglePassword.setAttribute('aria-label', 'Tampilkan password');
                togglePassword.setAttribute('aria-pressed', 'false');
            }

        });
    </script>

</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi - SiPus Kampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <div class="max-w-4xl mx-auto px-4 py-8">

        <div class="bg-white rounded-xl shadow p-6 mb-6 flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-blue-700">
                    Notifikasi SiPus Kampus
                </h1>
                <p class="text-gray-600 mt-1">
                    Informasi terbaru mengenai aktivitas perpustakaan Anda.
                </p>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg">
                    Logout
                </button>
            </form>
        </div>

        <div class="mb-5 flex justify-between items-center">
            <a href="{{ route('member.dashboard') }}"
                class="text-blue-600 hover:underline">
                &larr; Kembali ke Dashboard
            </a>

            <span class="bg-blue-100 text-blue-700 px-3 py-2 rounded-lg">
                Belum dibaca: {{ $jumlahBelumDibaca }}
            </span>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if($notifikasis->count() > 0)

            @foreach($notifikasis as $notifikasi)
                <div class="bg-white rounded-xl shadow p-5 mb-4
                    {{ $notifikasi->dibaca ? 'opacity-70' : 'border-l-4 border-blue-500' }}">

                    <div class="flex justify-between items-start gap-3">
                        <div>
                            <h2 class="font-bold text-lg text-gray-800">
                                {{ $notifikasi->judul }}
                            </h2>

                            <p class="text-gray-600 mt-2">
                                {{ $notifikasi->pesan }}
                            </p>

                            <p class="text-sm text-gray-400 mt-3">
                                Jenis: {{ $notifikasi->jenis }}
                            </p>

                            <p class="text-sm text-gray-400">
                                {{ $notifikasi->created_at->format('d-m-Y H:i') }}
                            </p>
                        </div>

                        @if(!$notifikasi->dibaca)
                            <form action="{{ route('notifikasi.dibaca', $notifikasi->id) }}"
                                method="POST">
                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg text-sm">
                                    Tandai Dibaca
                                </button>
                            </form>
                        @else
                            <span class="text-green-600 text-sm font-semibold">
                                Sudah Dibaca
                            </span>
                        @endif
                    </div>
                </div>
            @endforeach

        @else

            <div class="bg-white rounded-xl shadow p-10 text-center">
                <h2 class="text-xl font-bold text-gray-700">
                    Belum Ada Notifikasi
                </h2>

                <p class="text-gray-500 mt-2">
                    Notifikasi Anda akan muncul di halaman ini.
                </p>
            </div>

        @endif

    </div>

</body>
</html>

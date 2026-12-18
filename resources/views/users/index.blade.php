<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pengguna - SiPus Kampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <div class="max-w-6xl mx-auto px-6 py-10">

        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-blue-800">
                    Manajemen Pengguna
                </h1>
                <p class="text-gray-600 mt-2">
                    Kelola akun Admin, Petugas, dan Anggota SiPus Kampus.
                </p>
            </div>

            <a href="{{ route('dashboard') }}"
               class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-2 rounded-lg">
                Kembali ke Dashboard
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-5">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-5">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-5">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="bg-white rounded-xl shadow overflow-x-auto">

            <table class="w-full text-left border-collapse">

                <thead class="bg-blue-800 text-white">
                    <tr>
                        <th class="p-4">No.</th>
                        <th class="p-4">Nama Pengguna</th>
                        <th class="p-4">Email</th>
                        <th class="p-4">Role</th>
                        <th class="p-4">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $user)
                        <tr class="border-b hover:bg-gray-50">

                            <td class="p-4">
                                {{ $loop->iteration }}
                            </td>

                            <td class="p-4 font-semibold">
                                {{ $user->name }}
                            </td>

                            <td class="p-4">
                                {{ $user->email }}
                            </td>

                            <td class="p-4">
                                <span class="px-3 py-1 rounded-full text-sm
                                    @if($user->role === 'admin')
                                        bg-purple-100 text-purple-800
                                    @elseif($user->role === 'petugas')
                                        bg-blue-100 text-blue-800
                                    @else
                                        bg-green-100 text-green-800
                                    @endif">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>

                            <td class="p-4">

                                @if($user->id !== Auth::id())

                                    <form action="{{ route('users.update', $user->id) }}"
                                          method="POST"
                                          class="flex flex-wrap gap-2 mb-2">

                                        @csrf
                                        @method('PUT')

                                        <select name="role"
                                                class="border rounded-lg px-3 py-2">

                                            <option value="admin"
                                                {{ $user->role === 'admin' ? 'selected' : '' }}>
                                                Admin
                                            </option>

                                            <option value="petugas"
                                                {{ $user->role === 'petugas' ? 'selected' : '' }}>
                                                Petugas
                                            </option>

                                            <option value="anggota"
                                                {{ $user->role === 'anggota' ? 'selected' : '' }}>
                                                Anggota
                                            </option>

                                        </select>

                                        <button type="submit"
                                                class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg">
                                            Simpan Role
                                        </button>

                                    </form>

                                    <form action="{{ route('users.destroy', $user->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus akun ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg">
                                            Hapus Akun
                                        </button>

                                    </form>

                                @else

                                    <span class="text-gray-500 text-sm">
                                        Akun Admin aktif
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5"
                                class="p-6 text-center text-gray-500">
                                Belum ada akun pengguna.
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>

        </div>

    </div>

</body>
</html>

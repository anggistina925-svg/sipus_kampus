<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengelolaan Ruang Baca - SiPus Kampus</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f6fa;
            margin: 0;
            padding: 25px;
            color: #243247;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .header {
            background: #174a78;
            color: white;
            padding: 22px;
            border-radius: 9px;
            margin-bottom: 22px;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 9px;
            margin-bottom: 22px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
        }

        input, textarea, select {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            margin-bottom: 14px;
            border: 1px solid #ccd3dc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        label {
            font-weight: bold;
        }

        button {
            padding: 10px 15px;
            background: #174a78;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .delete {
            background: #bd3030;
        }

        .alert {
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .success {
            background: #d8f5df;
            color: #17652b;
        }

        .error {
            background: #ffe0e0;
            color: #a51d1d;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 11px;
            text-align: left;
        }

        th {
            background: #174a78;
            color: white;
        }

        .actions form {
            display: inline-block;
            margin: 3px;
        }
    </style>
</head>

<body>
<div class="container">

    <div class="header">
        <h1>Pengelolaan Ruang Baca</h1>
        <p>SiPus Kampus - Sistem Informasi Perpustakaan Kampus</p>
    </div>

    @if(session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert error">
            <strong>Periksa kembali data:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <h2>Tambah Ruang Baca</h2>

        <form action="{{ route('ruang-baca.store') }}" method="POST">
            @csrf

            <label>Nama Ruang</label>
            <input type="text" name="nama_ruang"
                value="{{ old('nama_ruang') }}" required>

            <label>Lokasi</label>
            <input type="text" name="lokasi"
                value="{{ old('lokasi') }}" required>

            <label>Kapasitas</label>
            <input type="number" name="kapasitas"
                min="1" value="{{ old('kapasitas') }}" required>

            <label>Fasilitas</label>
            <textarea name="fasilitas" rows="3">{{ old('fasilitas') }}</textarea>

            <label>Status</label>
            <select name="status" required>
                <option value="Tersedia">Tersedia</option>
                <option value="Tidak Tersedia">Tidak Tersedia</option>
            </select>

            <button type="submit">Simpan Ruang Baca</button>
        </form>
    </div>

    <div class="card">
        <h2>Daftar Ruang Baca</h2>

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Ruang</th>
                    <th>Lokasi</th>
                    <th>Kapasitas</th>
                    <th>Fasilitas</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($ruangBacas as $ruang)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $ruang->nama_ruang }}</td>
                        <td>{{ $ruang->lokasi }}</td>
                        <td>{{ $ruang->kapasitas }} orang</td>
                        <td>{{ $ruang->fasilitas ?: '-' }}</td>
                        <td>{{ $ruang->status }}</td>

                        <td class="actions">
                            <form action="{{ route('ruang-baca.update', $ruang->id) }}"
                                method="POST">
                                @csrf
                                @method('PUT')

                                <input type="hidden" name="nama_ruang"
                                    value="{{ $ruang->nama_ruang }}">
                                <input type="hidden" name="lokasi"
                                    value="{{ $ruang->lokasi }}">
                                <input type="hidden" name="kapasitas"
                                    value="{{ $ruang->kapasitas }}">
                                <input type="hidden" name="fasilitas"
                                    value="{{ $ruang->fasilitas }}">
                                <input type="hidden" name="status"
                                    value="{{ $ruang->status == 'Tersedia' ? 'Tidak Tersedia' : 'Tersedia' }}">

                                <button type="submit">
                                    Ubah Status
                                </button>
                            </form>

                            <form action="{{ route('ruang-baca.destroy', $ruang->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus ruang ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="delete">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center">
                            Belum ada data ruang baca.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
</body>
</html>

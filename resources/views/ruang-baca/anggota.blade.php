<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Ruang Baca - SiPus Kampus</title>

    <style>
        * {
            box-sizing: border-box;
        }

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
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0 0 8px;
        }

        .header p {
            margin: 0;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #174a78;
            text-decoration: none;
            font-weight: bold;
        }

        .alert {
            padding: 14px;
            border-radius: 7px;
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

        .rooms {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }

        .room {
            background: white;
            padding: 22px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .room h2 {
            color: #174a78;
            margin-top: 0;
        }

        .room p {
            line-height: 1.6;
        }

        .form-group {
            margin-top: 14px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccd3dc;
            border-radius: 6px;
            font-family: Arial, sans-serif;
        }

        button {
            width: 100%;
            margin-top: 18px;
            padding: 12px;
            background: #174a78;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #103657;
        }

        .empty {
            background: white;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
        }

        .field-error {
            color: #a51d1d;
            font-size: 13px;
            margin-top: 5px;
        }
    </style>
</head>

<body>
<div class="container">

    <a href="{{ route('member.dashboard') }}" class="back">
        &larr; Kembali ke Dashboard
    </a>

    <div class="header">
        <h1>Daftar Ruang Baca</h1>
        <p>SiPus Kampus - Sistem Informasi Perpustakaan Kampus</p>
    </div>

    {{-- Pesan berhasil --}}
    @if(session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Pesan kesalahan --}}
    @if(session('error'))
        <div class="alert error">
            {{ session('error') }}
        </div>
    @endif

    {{-- Pesan validasi --}}
    @if($errors->any())
        <div class="alert error">
            <strong>Pemesanan gagal:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($ruangBacas->count() > 0)

        <div class="rooms">

            @foreach($ruangBacas as $ruang)

                <div class="room">

                    <h2>{{ $ruang->nama_ruang }}</h2>

                    <p>
                        <strong>Lokasi:</strong>
                        {{ $ruang->lokasi }}
                    </p>

                    <p>
                        <strong>Kapasitas:</strong>
                        {{ $ruang->kapasitas }} orang
                    </p>

                    <p>
                        <strong>Fasilitas:</strong>
                        {{ $ruang->fasilitas ?: 'Belum ada informasi' }}
                    </p>

                    <form action="{{ route('pemesanan-ruang.store') }}" method="POST">
                        @csrf

                        <input type="hidden"
                            name="ruang_baca_id"
                            value="{{ $ruang->id }}">

                        <div class="form-group">
                            <label>Tanggal Pemesanan</label>
                            <input
                                type="date"
                                name="tanggal_pemesanan"
                                min="{{ date('Y-m-d') }}"
                                value="{{ old('tanggal_pemesanan') }}"
                                required>
                            @error('tanggal_pemesanan')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Jam Mulai</label>
                            <input
                                type="time"
                                name="jam_mulai"
                                value="{{ old('jam_mulai') }}"
                                required>
                            @error('jam_mulai')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Jam Selesai</label>
                            <input
                                type="time"
                                name="jam_selesai"
                                value="{{ old('jam_selesai') }}"
                                required>
                            @error('jam_selesai')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Jumlah Orang</label>
                            <input
                                type="number"
                                name="jumlah_orang"
                                min="1"
                                max="{{ $ruang->kapasitas }}"
                                value="{{ old('jumlah_orang', 1) }}"
                                required>
                            @error('jumlah_orang')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Keperluan</label>
                            <textarea
                                name="keperluan"
                                rows="3"
                                placeholder="Tuliskan keperluan pemesanan">{{ old('keperluan') }}</textarea>
                            @error('keperluan')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit">
                            Ajukan Pemesanan
                        </button>

                    </form>

                </div>

            @endforeach

        </div>

    @else

        <div class="empty">
            <h3>Belum Ada Ruang Baca</h3>
            <p>Saat ini belum ada ruang baca yang tersedia untuk dipesan.</p>
        </div>

    @endif

</div>
</body>
</html>

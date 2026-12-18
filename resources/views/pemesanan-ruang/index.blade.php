<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Persetujuan Pemesanan Ruang - SiPus Kampus</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f6fa;
            padding: 25px;
            color: #243247;
        }

        .container {
            max-width: 1200px;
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
            padding: 20px;
            border-radius: 9px;
            overflow-x: auto;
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
            min-width: 950px;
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

        button {
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            color: white;
            cursor: pointer;
            margin: 3px;
        }

        .approve {
            background: #218838;
        }

        .reject {
            background: #bd3030;
        }

        .pending {
            color: #b7791f;
            font-weight: bold;
        }

        .approved {
            color: #218838;
            font-weight: bold;
        }

        .rejected {
            color: #bd3030;
            font-weight: bold;
        }
    </style>
</head>

<body>
<div class="container">

    <div class="header">
        <h1>Persetujuan Pemesanan Ruang Baca</h1>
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
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card">

        <h2>Daftar Pengajuan Pemesanan</h2>

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Anggota</th>
                    <th>Ruang Baca</th>
                    <th>Tanggal</th>
                    <th>Jam Mulai</th>
                    <th>Jam Selesai</th>
                    <th>Jumlah Orang</th>
                    <th>Keperluan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pemesanans as $pemesanan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ $pemesanan->anggota->nama ?? '-' }}
                        </td>

                        <td>
                            {{ $pemesanan->ruangBaca->nama_ruang ?? '-' }}
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse($pemesanan->tanggal_pemesanan)->format('d-m-Y') }}
                        </td>

                        <td>{{ $pemesanan->jam_mulai }}</td>

                        <td>{{ $pemesanan->jam_selesai }}</td>

                        <td>{{ $pemesanan->jumlah_orang }} orang</td>

                        <td>{{ $pemesanan->keperluan ?: '-' }}</td>

                        <td>
                            @if($pemesanan->status == 'Menunggu')
                                <span class="pending">Menunggu</span>
                            @elseif($pemesanan->status == 'Disetujui')
                                <span class="approved">Disetujui</span>
                            @else
                                <span class="rejected">Ditolak</span>
                            @endif
                        </td>

                        <td>
                            @if($pemesanan->status == 'Menunggu')

                                <form action="{{ route('pemesanan-ruang.updateStatus', $pemesanan->id) }}"
                                    method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <input type="hidden" name="status"
                                        value="Disetujui">

                                    <button type="submit" class="approve">
                                        Setujui
                                    </button>
                                </form>

                                <form action="{{ route('pemesanan-ruang.updateStatus', $pemesanan->id) }}"
                                    method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <input type="hidden" name="status"
                                        value="Ditolak">

                                    <button type="submit" class="reject">
                                        Tolak
                                    </button>
                                </form>

                            @else
                                Sudah diproses
                            @endif
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="10" style="text-align:center">
                            Belum ada pengajuan pemesanan ruang baca.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

</div>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Anggota - SiPus Kampus</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f6fb;
            color: #263247;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100vh;
            background: #172b4d;
            color: white;
            padding: 25px 18px;
            overflow-y: auto;
            z-index: 100;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .brand-icon {
            width: 39px;
            height: 39px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #31568b;
            border-radius: 10px;
        }

        .brand-icon svg {
            width: 23px;
            height: 23px;
            stroke: white;
            fill: none;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .subtitle {
            color: #b8c7dc;
            font-size: 11px;
            margin-left: 50px;
            margin-bottom: 32px;
        }

        .menu-title {
            font-size: 10px;
            color: #9fb0ca;
            margin: 23px 10px 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: bold;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            margin-bottom: 5px;
            color: #dce6f5;
            text-decoration: none;
            border-radius: 8px;
            font-size: 13px;
            transition: .2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #31568b;
            color: white;
        }

        .side-icon {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }

        .side-icon svg {
            width: 20px;
            height: 20px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .logout-button {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            padding: 12px;
            background: #e74c3c;
            color: white;
            border: 0;
            border-radius: 8px;
            cursor: pointer;
            text-align: left;
            font-size: 13px;
            transition: .2s;
        }

        .logout-button:hover {
            background: #c0392b;
        }

        .main {
            margin-left: 250px;
            padding: 28px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 28px;
        }

        .topbar h1 {
            font-size: 25px;
            margin-bottom: 7px;
            color: #243b60;
        }

        .topbar p {
            color: #718096;
            font-size: 13px;
        }

        .user-area {
            color: #526078;
            font-size: 14px;
        }

        .welcome {
            background: linear-gradient(120deg, #2456a6, #4285d4);
            color: white;
            padding: 30px;
            border-radius: 13px;
            margin-bottom: 28px;
            box-shadow: 0 5px 15px rgba(36,86,166,.12);
        }

        .welcome h2 {
            font-size: 22px;
            margin-bottom: 12px;
        }

        .welcome p {
            font-size: 13px;
            line-height: 1.8;
        }

        .section-title {
            font-size: 18px;
            color: #243b60;
            margin: 28px 0 16px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .stat-card {
            background: white;
            padding: 21px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
            border: 1px solid #edf0f5;
            transition: .2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(36,86,166,.08);
        }

        .stat-icon {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eaf1fc;
            color: #2456a6;
            border-radius: 10px;
            margin-bottom: 16px;
        }

        .stat-icon svg {
            width: 24px;
            height: 24px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .stat-card h3 {
            color: #718096;
            font-size: 13px;
            font-weight: normal;
            margin-bottom: 9px;
        }

        .number {
            font-size: 29px;
            font-weight: bold;
            color: #243b60;
        }

        .quick-menu {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 28px;
        }

        .quick-menu a {
            display: block;
            padding: 21px;
            background: white;
            border: 1px solid #edf0f5;
            border-radius: 12px;
            text-decoration: none;
            color: #263247;
            transition: .2s;
        }

        .quick-menu a:hover {
            border-color: #4285d4;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(36,86,166,.08);
        }

        .quick-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eaf1fc;
            color: #2456a6;
            border-radius: 10px;
            margin-bottom: 14px;
            transition: .2s;
        }

        .quick-menu a:hover .quick-icon {
            background: #2456a6;
            color: white;
        }

        .quick-icon svg {
            width: 23px;
            height: 23px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .quick-menu strong {
            display: block;
            margin-bottom: 8px;
            font-size: 15px;
        }

        .quick-menu span {
            color: #718096;
            font-size: 12px;
            line-height: 1.6;
        }

        .table-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
            border: 1px solid #edf0f5;
        }

        .table-header {
            padding: 20px;
            border-bottom: 1px solid #edf0f5;
        }

        .table-header h2 {
            font-size: 18px;
            color: #243b60;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #edf0f5;
        }

        th {
            background: #f5f7fb;
            color: #526078;
        }

        td {
            color: #526078;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            background: #e8eef8;
            color: #2456a6;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #718096;
        }

        .footer {
            margin-top: 35px;
            padding: 18px 0;
            text-align: center;
            color: #8a96a8;
            font-size: 12px;
            border-top: 1px solid #e5eaf1;
        }

        @media(max-width: 1100px) {
            .stats,
            .quick-menu {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 900px) {
            .sidebar {
                width: 210px;
            }

            .main {
                margin-left: 210px;
                padding: 22px;
            }
        }

        @media(max-width: 600px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 18px;
            }

            .stats,
            .quick-menu {
                grid-template-columns: 1fr;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .welcome {
                padding: 23px;
            }

            .topbar h1 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="brand">
        <div class="brand-icon">
            <svg viewBox="0 0 24 24">
                <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21z"/>
                <path d="M4 5.5v15"/>
                <path d="M8 7h8M8 11h8"/>
            </svg>
        </div>
        SiPus Kampus
    </div>

    <div class="subtitle">Sistem Informasi Perpustakaan</div>

    <div class="menu-title">Menu Utama</div>

    <a href="{{ route('member.dashboard') }}" class="active">
        <span class="side-icon">
            <svg viewBox="0 0 24 24">
                <path d="m3 10 9-7 9 7"/>
                <path d="M5 9v12h14V9"/>
                <path d="M9 21v-7h6v7"/>
            </svg>
        </span>
        Dashboard
    </a>

    <a href="{{ route('opac.index') }}">
        <span class="side-icon">
            <svg viewBox="0 0 24 24">
                <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21z"/>
                <path d="M4 5.5v15"/>
                <path d="M8 7h8M8 11h8"/>
            </svg>
        </span>
        Katalog Buku
    </a>

    <a href="{{ route('perpanjangan.history') }}">
        <span class="side-icon">
            <svg viewBox="0 0 24 24">
                <path d="M7 3h8l4 4v14H7z"/>
                <path d="M15 3v5h4"/>
                <path d="M10 13h6M10 17h6"/>
            </svg>
        </span>
        Riwayat Peminjaman
    </a>

    <div class="menu-title">Layanan Anggota</div>

    <!-- MENU RESERVASI SUDAH DIPERBAIKI -->
    <a href="{{ route('opac.index', ['ketersediaan' => 'habis']) }}">
        <span class="side-icon">
            <svg viewBox="0 0 24 24">
                <path d="M6 3h12v18l-6-4-6 4z"/>
                <path d="M9 8h6M9 12h6"/>
            </svg>
        </span>
        Reservasi Buku
    </a>

    <a href="{{ route('notifikasi.index') }}">
        <span class="side-icon">
            <svg viewBox="0 0 24 24">
                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                <path d="M10 21h4"/>
            </svg>
        </span>
        Notifikasi
    </a>

    <div class="menu-title">Ruang Baca</div>

    <a href="{{ route('ruang-baca.anggota') }}">
        <span class="side-icon">
            <svg viewBox="0 0 24 24">
                <path d="m3 10 9-7 9 7"/>
                <path d="M5 9v12h14V9"/>
                <path d="M9 21v-7h6v7"/>
            </svg>
        </span>
        Daftar Ruang Baca
    </a>

    <div class="menu-title">Akun</div>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="logout-button">
            <span class="side-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M10 17l5-5-5-5"/>
                    <path d="M15 12H3"/>
                    <path d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/>
                </svg>
            </span>
            Logout
        </button>
    </form>

</aside>

<main class="main">

    <div class="topbar">
        <div>
            <h1>Dashboard Anggota</h1>
            <p>Ringkasan aktivitas perpustakaan Anda.</p>
        </div>

        <div class="user-area">
            Halo, {{ auth()->user()->name }}
        </div>
    </div>

    <section class="welcome">
        <h2>Selamat Datang, {{ $anggota->nama }}</h2>

        <p>
            NIM: {{ $anggota->nim }} |
            Kelas: {{ $anggota->kelas }} |
            Jurusan: {{ $anggota->jurusan }}
        </p>

        <p>
            Selamat menggunakan layanan SiPus Kampus.
            Pantau aktivitas peminjaman dan manfaatkan layanan perpustakaan
            melalui satu aplikasi.
        </p>
    </section>

    <h2 class="section-title">Ringkasan Aktivitas</h2>

    <section class="stats">

        <div class="stat-card">
            <div class="stat-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21z"/>
                    <path d="M4 5.5v15"/>
                    <path d="M8 7h8M8 11h8"/>
                </svg>
            </div>
            <h3>Total Peminjaman</h3>
            <div class="number">{{ $totalPeminjaman }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M7 3h8l4 4v14H7z"/>
                    <path d="M15 3v5h4"/>
                    <path d="M10 13h6M10 17h6"/>
                </svg>
            </div>
            <h3>Peminjaman Aktif</h3>
            <div class="number">{{ $peminjamanAktif }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M12 3v12"/>
                    <path d="m7 10 5 5 5-5"/>
                    <path d="M5 17v4h14v-4"/>
                </svg>
            </div>
            <h3>Buku Dikembalikan</h3>
            <div class="number">{{ $totalPengembalian }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <svg viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M15 8.5c-.7-.6-1.6-.9-2.7-.9-1.5 0-2.5.7-2.5 1.8 0 3 5.4 1.2 5.4 4.5 0 1.2-1.1 2.1-2.8 2.1-1.1 0-2.2-.4-3-1.1M12 5.5v13"/>
                </svg>
            </div>
            <h3>Denda Belum Dibayar</h3>
            <div class="number">{{ $dendaBelumDibayar }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M6 3h12v18l-6-4-6 4z"/>
                    <path d="M9 8h6M9 12h6"/>
                </svg>
            </div>
            <h3>Reservasi Menunggu</h3>
            <div class="number">{{ $reservasiMenunggu }}</div>
        </div>

    </section>

    <h2 class="section-title">Layanan Perpustakaan</h2>

    <section class="quick-menu">

        <a href="{{ route('opac.index') }}">
            <div class="quick-icon">
                <svg viewBox="0 0 24 24">
                    <circle cx="10.5" cy="10.5" r="6.5"/>
                    <path d="m16 16 5 5"/>
                    <path d="M8 10.5h5"/>
                </svg>
            </div>
            <strong>Katalog Buku</strong>
            <span>Cari dan lihat koleksi buku perpustakaan.</span>
        </a>

        <a href="{{ route('perpanjangan.history') }}">
            <div class="quick-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M7 3h8l4 4v14H7z"/>
                    <path d="M15 3v5h4"/>
                    <path d="M10 13h6M10 17h6"/>
                </svg>
            </div>
            <strong>Riwayat Peminjaman</strong>
            <span>Pantau riwayat transaksi peminjaman.</span>
        </a>

        <a href="{{ route('notifikasi.index') }}">
            <div class="quick-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                    <path d="M10 21h4"/>
                </svg>
            </div>
            <strong>Notifikasi</strong>
            <span>Lihat informasi terbaru dari perpustakaan.</span>
        </a>

        <a href="{{ route('ruang-baca.anggota') }}">
            <div class="quick-icon">
                <svg viewBox="0 0 24 24">
                    <path d="m3 10 9-7 9 7"/>
                    <path d="M5 9v12h14V9"/>
                    <path d="M9 21v-7h6v7"/>
                </svg>
            </div>
            <strong>Daftar Ruang Baca</strong>
            <span>Lihat ruang baca dan ajukan pemesanan.</span>
        </a>

    </section>

    <section class="table-card">

        <div class="table-header">
            <h2>Riwayat Peminjaman Terbaru</h2>
        </div>

        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Judul Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($riwayat as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->buku->judul ?? '-' }}</td>
                            <td>{{ $item->tanggal_pinjam }}</td>
                            <td>{{ $item->tanggal_jatuh_tempo }}</td>
                            <td>
                                <span class="status">
                                    {{ $item->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">
                                Belum ada riwayat peminjaman.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </section>

    <div class="footer">
        © 2026 SiPus Kampus — Sistem Informasi Perpustakaan Kampus
    </div>

</main>

</body>
</html>
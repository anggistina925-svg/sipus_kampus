<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SiPus Kampus</title>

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

        /* SIDEBAR */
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
            background: #31568b;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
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

        /* MAIN */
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

        .logout button {
            border: none;
            background: #e74c3c;
            color: white;
            padding: 11px 19px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
            transition: .2s;
        }

        .logout button:hover {
            background: #c0392b;
        }

        /* WELCOME */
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
            margin-bottom: 10px;
        }

        .welcome p {
            font-size: 13px;
            line-height: 1.7;
            opacity: .95;
        }

        /* SECTION */
        .section-title {
            font-size: 18px;
            color: #243b60;
            margin: 28px 0 16px;
        }

        /* STATISTICS */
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

        .stat-card .number {
            font-size: 29px;
            font-weight: bold;
            color: #243b60;
        }

        /* QUICK MENU */
        .quick-menu {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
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
            margin-bottom: 7px;
            font-size: 15px;
        }

        .quick-menu span {
            color: #718096;
            font-size: 12px;
            line-height: 1.6;
        }

        /* FOOTER */
        .footer {
            margin-top: 35px;
            padding: 18px 0;
            text-align: center;
            color: #8a96a8;
            font-size: 12px;
            border-top: 1px solid #e5eaf1;
        }

        /* RESPONSIVE */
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

<!-- SIDEBAR -->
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

    <a href="{{ route('dashboard') }}" class="active">
        <span class="side-icon">
            <svg viewBox="0 0 24 24">
                <path d="m3 10 9-7 9 7"/>
                <path d="M5 9v12h14V9"/>
                <path d="M9 21v-7h6v7"/>
            </svg>
        </span>
        Dashboard
    </a>

    <a href="{{ route('buku.index') }}">
        <span class="side-icon">
            <svg viewBox="0 0 24 24">
                <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21z"/>
                <path d="M4 5.5v15"/>
                <path d="M8 7h8M8 11h8"/>
            </svg>
        </span>
        Data Buku
    </a>

    <a href="{{ route('anggota.index') }}">
        <span class="side-icon">
            <svg viewBox="0 0 24 24">
                <circle cx="9" cy="8" r="3"/>
                <path d="M3 20v-2a6 6 0 0 1 12 0v2"/>
                <path d="M16 5a3 3 0 0 1 0 6"/>
                <path d="M18 14a5 5 0 0 1 3 4v2"/>
            </svg>
        </span>
        Data Anggota
    </a>

    <div class="menu-title">Transaksi</div>

    <a href="{{ route('peminjaman.index') }}">
        <span class="side-icon">
            <svg viewBox="0 0 24 24">
                <path d="M7 3h8l4 4v14H7z"/>
                <path d="M15 3v5h4"/>
                <path d="M10 13h6M10 17h6"/>
            </svg>
        </span>
        Peminjaman
    </a>

    <a href="{{ route('pengembalian.index') }}">
        <span class="side-icon">
            <svg viewBox="0 0 24 24">
                <path d="M12 3v12"/>
                <path d="m7 10 5 5 5-5"/>
                <path d="M5 17v4h14v-4"/>
            </svg>
        </span>
        Pengembalian
    </a>

    <a href="{{ route('denda.index') }}">
        <span class="side-icon">
            <svg viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="9"/>
                <path d="M15 8.5c-.7-.6-1.6-.9-2.7-.9-1.5 0-2.5.7-2.5 1.8 0 3 5.4 1.2 5.4 4.5 0 1.2-1.1 2.1-2.8 2.1-1.1 0-2.2-.4-3-1.1M12 5.5v13"/>
            </svg>
        </span>
        Denda
    </a>

    <a href="{{ route('reservasi.index') }}">
        <span class="side-icon">
            <svg viewBox="0 0 24 24">
                <path d="M6 3h12v18l-6-4-6 4z"/>
                <path d="M9 8h6M9 12h6"/>
            </svg>
        </span>
        Reservasi Buku
    </a>

    <a href="{{ route('perpanjangan.index') }}">
        <span class="side-icon">
            <svg viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 7v5l3 2"/>
                <path d="M5 4 3 7"/>
            </svg>
        </span>
        Perpanjangan
    </a>

    <div class="menu-title">Ruang Baca</div>

    <a href="{{ route('ruang-baca.index') }}">
        <span class="side-icon">
            <svg viewBox="0 0 24 24">
                <path d="m3 10 9-7 9 7"/>
                <path d="M5 9v12h14V9"/>
                <path d="M9 21v-7h6v7"/>
            </svg>
        </span>
        Kelola Ruang Baca
    </a>

    <a href="{{ route('pemesanan-ruang.index') }}">
        <span class="side-icon">
            <svg viewBox="0 0 24 24">
                <rect x="3" y="5" width="18" height="16" rx="2"/>
                <path d="M16 3v4M8 3v4M3 10h18"/>
                <path d="m9 15 2 2 4-4"/>
            </svg>
        </span>
        Pemesanan Ruang
    </a>

    <div class="menu-title">Lainnya</div>

    <a href="{{ route('opac.index') }}">
        <span class="side-icon">
            <svg viewBox="0 0 24 24">
                <circle cx="10.5" cy="10.5" r="6.5"/>
                <path d="m16 16 5 5"/>
                <path d="M8 10.5h5"/>
            </svg>
        </span>
        Katalog Buku OPAC
    </a>

    @if(auth()->user()->role === 'admin')
        <a href="{{ route('users.index') }}">
            <span class="side-icon">
                <svg viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="3"/>
                    <path d="m19.4 15 .1.1 1.4 1.1-1.4 2.4-1.7-.7a8 8 0 0 1-1.7 1l-.3 1.8h-2.8l-.3-1.8a8 8 0 0 1-1.7-1l-1.7.7-1.4-2.4 1.4-1.1a8 8 0 0 1 0-2l-1.4-1.1 1.4-2.4 1.7.7a8 8 0 0 1 1.7-1l.3-1.8h2.8l.3 1.8a8 8 0 0 1 1.7 1l1.7-.7 1.4 2.4-1.4 1.1a8 8 0 0 1 0 2z"/>
                </svg>
            </span>
            Kelola Pengguna
        </a>
    @endif

</aside>

<!-- MAIN CONTENT -->
<main class="main">

    <div class="topbar">
        <div>
            <h1>Dashboard Admin/Petugas</h1>
            <p>Ringkasan aktivitas perpustakaan kampus.</p>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="logout">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>

    <!-- WELCOME -->
    <section class="welcome">
        <h2>Selamat Datang di SiPus Kampus</h2>
        <p>
            Kelola seluruh kegiatan perpustakaan melalui satu sistem
            informasi yang terintegrasi.
        </p>
    </section>

    <!-- STATISTIK -->
    <h2 class="section-title">Statistik Perpustakaan</h2>

    <section class="stats">

        <div class="stat-card">
            <div class="stat-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21z"/>
                    <path d="M4 5.5v15"/>
                    <path d="M8 7h8M8 11h8"/>
                </svg>
            </div>
            <h3>Total Buku</h3>
            <div class="number">{{ $totalBuku }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <svg viewBox="0 0 24 24">
                    <circle cx="9" cy="8" r="3"/>
                    <path d="M3 20v-2a6 6 0 0 1 12 0v2"/>
                    <path d="M16 5a3 3 0 0 1 0 6"/>
                    <path d="M18 14a5 5 0 0 1 3 4v2"/>
                </svg>
            </div>
            <h3>Total Anggota</h3>
            <div class="number">{{ $totalAnggota }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M7 3h8l4 4v14H7z"/>
                    <path d="M15 3v5h4"/>
                    <path d="M10 13h6M10 17h6"/>
                </svg>
            </div>
            <h3>Total Peminjaman</h3>
            <div class="number">{{ $totalPeminjaman }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21z"/>
                    <path d="M4 5.5v15"/>
                    <path d="M8 7h8"/>
                    <path d="m9 14 2 2 4-4"/>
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
            <h3>Total Pengembalian</h3>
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

    </section>

    <!-- AKSES CEPAT -->
    <h2 class="section-title">Akses Cepat</h2>

    <section class="quick-menu">

        <a href="{{ route('buku.index') }}">
            <div class="quick-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21z"/>
                    <path d="M4 5.5v15"/>
                    <path d="M8 7h8M8 11h8"/>
                </svg>
            </div>
            <strong>Kelola Buku</strong>
            <span>Tambah, ubah, dan lihat koleksi buku.</span>
        </a>

        <a href="{{ route('anggota.index') }}">
            <div class="quick-icon">
                <svg viewBox="0 0 24 24">
                    <circle cx="9" cy="8" r="3"/>
                    <path d="M3 20v-2a6 6 0 0 1 12 0v2"/>
                    <path d="M16 5a3 3 0 0 1 0 6"/>
                    <path d="M18 14a5 5 0 0 1 3 4v2"/>
                </svg>
            </div>
            <strong>Kelola Anggota</strong>
            <span>Informasi data anggota perpustakaan.</span>
        </a>

        <a href="{{ route('peminjaman.index') }}">
            <div class="quick-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M7 3h8l4 4v14H7z"/>
                    <path d="M15 3v5h4"/>
                    <path d="M10 13h6M10 17h6"/>
                </svg>
            </div>
            <strong>Peminjaman</strong>
            <span>Kelola transaksi peminjaman buku.</span>
        </a>

        <a href="{{ route('pengembalian.index') }}">
            <div class="quick-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M12 3v12"/>
                    <path d="m7 10 5 5 5-5"/>
                    <path d="M5 17v4h14v-4"/>
                </svg>
            </div>
            <strong>Pengembalian</strong>
            <span>Proses pengembalian buku.</span>
        </a>

        <a href="{{ route('ruang-baca.index') }}">
            <div class="quick-icon">
                <svg viewBox="0 0 24 24">
                    <path d="m3 10 9-7 9 7"/>
                    <path d="M5 9v12h14V9"/>
                    <path d="M9 21v-7h6v7"/>
                </svg>
            </div>
            <strong>Kelola Ruang Baca</strong>
            <span>Tambah, ubah, dan lihat data ruang baca.</span>
        </a>

        <a href="{{ route('pemesanan-ruang.index') }}">
            <div class="quick-icon">
                <svg viewBox="0 0 24 24">
                    <rect x="3" y="5" width="18" height="16" rx="2"/>
                    <path d="M16 3v4M8 3v4M3 10h18"/>
                    <path d="m9 15 2 2 4-4"/>
                </svg>
            </div>
            <strong>Pemesanan Ruang</strong>
            <span>Periksa dan setujui pemesanan ruang baca.</span>
        </a>

        <a href="{{ route('reservasi.index') }}">
            <div class="quick-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M6 3h12v18l-6-4-6 4z"/>
                    <path d="M9 8h6M9 12h6"/>
                </svg>
            </div>
            <strong>Reservasi Buku</strong>
            <span>Kelola pengajuan reservasi buku.</span>
        </a>

    </section>

    <!-- FOOTER -->
    <div class="footer">
        © 2026 SiPus Kampus — Sistem Informasi Perpustakaan Kampus
    </div>

</main>

</body>
</html>
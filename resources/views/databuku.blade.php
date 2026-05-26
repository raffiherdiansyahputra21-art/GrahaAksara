<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Generate Laporan</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/css/admin-ui.css">

<style>
/* CSS Unified loaded from /css/admin-ui.css */

/* Dropdown menu */
.menu-dropdown-wrapper {
    margin-top: 0;
}

.menu-dropdown-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 14px 20px;
    color: #E5E7EB;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
    background: transparent;
    border-left: 3px solid transparent;
    margin: 0 8px 0 0;
}

.menu-dropdown-header:hover {
    background: rgba(59,130,246,0.05);
    color: #F3F4F6;
}

.dropdown-arrow {
    transition: transform 0.3s ease;
    font-size: 13px;
}

.dropdown-arrow.open {
    transform: rotate(180deg);
}

.submenu {
    list-style: none;
    background: rgba(0,0,0,0.3);
    overflow: hidden;
    max-height: 0;
    transition: max-height 0.3s ease;
}

.submenu.open {
    max-height: 300px;
}

.submenu li a {
    display: block;
    padding: 12px 20px 12px 45px;
    color: #D1D5DB;
    text-decoration: none;
    font-size: 13px;
    border-bottom: 1px solid rgba(255,255,255,0.05);
    transition: all 0.2s ease;
}

.submenu li a:hover {
    background: rgba(59,130,246,0.1);
    color: #93C5FD;
    padding-left: 50px;
}

.submenu li.active-sub a {
    background: rgba(59,130,246,0.2);
    color: #60A5FA;
    font-weight: 600;
}

/* Card styling */
.card {
    background: white;
    border-radius: 12px;
    padding: 30px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    border: 1px solid #E5E7EB;
}

/* Header section */
.laporan-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 25px;
    gap: 20px;
}

.laporan-title h2 {
    font-size: 22px;
    font-weight: 600;
    color: var(--dark);
    margin-bottom: 5px;
}

.laporan-title p {
    font-size: 13px;
    color: var(--gray);
}

.btn-cetak {
    padding: 11px 24px;
    background: var(--primary);
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    white-space: nowrap;
    box-shadow: 0 2px 8px rgba(59,130,246,0.3);
}

.btn-cetak:hover {
    background: var(--primary-dark);
    box-shadow: 0 4px 12px rgba(59,130,246,0.4);
}

.btn-cetak:active {
    transform: scale(0.98);
}

/* Kop Surat (for printing) */
.kop-surat {
    display: none;
    border-bottom: 3px solid #222;
    padding-bottom: 15px;
    margin-bottom: 20px;
}

.kop-inner {
    display: flex;
    align-items: center;
    gap: 20px;
}

.kop-logo {
    width: 80px;
    height: 80px;
    object-fit: contain;
    flex-shrink: 0;
}

.kop-text {
    text-align: center;
    flex: 1;
}

.kop-text h1 {
    font-size: 18px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: #111;
    margin-bottom: 4px;
}

.kop-text h2 {
    font-size: 14px;
    font-weight: 600;
    color: #333;
    margin-bottom: 4px;
}

.kop-text p {
    font-size: 12px;
    color: #555;
    line-height: 1.6;
}

.kop-sub {
    margin-top: 15px;
    text-align: center;
}

.kop-sub h3 {
    font-size: 14px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    text-decoration: underline;
    color: #111;
    margin-bottom: 4px;
}

.kop-sub p {
    font-size: 12px;
    color: #555;
}

/* Table styling */
thead th {
    background: #F3F4F6;
    padding: 14px 16px;
    text-align: left;
    font-size: 13px;
    color: var(--gray);
    font-weight: 700;
    border-bottom: 2px solid var(--border);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

tbody td {
    padding: 16px;
    vertical-align: middle;
    font-size: 14px;
    color: #4B5563;
}

tbody tr {
    border-bottom: 1px solid #F3F4F6;
    transition: all 0.2s ease;
}

tbody tr:hover {
    background: var(--light);
}

tbody tr:last-child {
    border-bottom: none;
}

.cover {
    width: 45px;
    height: 60px;
    object-fit: cover;
    border-radius: 4px;
}

/* TTD (for printing) */
.ttd-wrapper {
    display: none;
    margin-top: 50px;
    justify-content: flex-end;
    padding-right: 30px;
}

.ttd-box {
    text-align: center;
    width: 200px;
}

.ttd-box .ttd-kota {
    font-size: 13px;
    color: #333;
    margin-bottom: 80px;
}

.ttd-box .ttd-nama {
    font-weight: 700;
    font-size: 14px;
    border-top: 1px solid #222;
    padding-top: 6px;
}

.ttd-box .ttd-jabatan {
    font-size: 12px;
    color: #555;
    margin-top: 3px;
}

/* Print styling */
@media print {
    .sidebar,
    .btn-cetak,
    .topbar,
    .laporan-header {
        display: none !important;
    }

    .main {
        width: 100%;
        margin-left: 0;
    }

    .content {
        padding: 10px 20px;
    }

    .card {
        box-shadow: none;
        border: none;
        padding: 10px;
    }

    .kop-surat {
        display: block !important;
    }

    .cover {
        display: none;
    }

    thead {
        background: #ddd !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    thead th {
        border: 1px solid #999;
    }

    tbody td {
        border: 1px solid #ccc;
    }

    .ttd-wrapper {
        display: flex !important;
    }
}

@media (max-width: 768px) {
    .laporan-header {
        flex-direction: column;
    }
    .card {
        padding: 20px;
    }
}
</style>
</head>

<body>

<div class="container">

    <!-- SIDEBAR -->
    <div class="sidebar">

        <div>

            <div class="logo">
                <img src="/aset/logo1.png" alt="Logo">
            </div>

            <ul class="menu">

                <li><a href="/dash-admin">Dashboard</a></li>
                <li><a href="/kategori">Kelola Kategori</a></li>
                <li><a href="/kelolabuku">Kelola Buku</a></li>
                <li><a href="/kelolauser">Kelola User</a></li>
                <li><a href="/peminjaman-admin">Peminjaman</a></li>
                <li><a href="/pengembalian">Pengembalian</a></li>
                <li><a href="/kelolapetugas">Kelola Petugas</a></li>
                <li><a href="/ulasan">Kelola Ulasan</a></li>

            </ul>

            <!-- DROPDOWN -->
            <div class="menu-dropdown-wrapper">

                <div class="menu-dropdown-header" onclick="toggleDropdown()">
                    <span>Generate Laporan</span>
                    <span class="dropdown-arrow open" id="dropdownArrow">⌄</span>
                </div>

                <ul class="submenu open" id="submenu">
                    <li class="active-sub"><a href="/laporan/buku">Data Buku</a></li>
                    <li><a href="/laporan/user">Data User</a></li>
                    <li><a href="/laporan/peminjaman">Data Peminjaman</a></li>
                    <li><a href="/laporan/pengembalian">Data Pengembalian</a></li>
                </ul>

            </div>

        </div>

        <div class="bottom-sidebar">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout">Log Out</button>
            </form>
        </div>

    </div>

    <!-- MAIN -->
    <div class="main">

        <div class="topbar">
            <h2>Generate Laporan</h2>
        </div>

        <div class="content">

            <div class="card">

                <!-- TOMBOL CETAK (hanya tampil di layar) -->
                <div class="laporan-header">
                    <div class="laporan-title">
                        <h2>Laporan Data Buku</h2>
                        <p>Kelola Generate atau Peminjaman Buku</p>
                    </div>
                    <button class="btn-cetak" onclick="window.print()">🖨 Cetak Laporan</button>
                </div>

                <!-- KOP SURAT (hanya muncul saat print) -->
                <div class="kop-surat">
                    <div class="kop-inner">
                        <img src="/aset/logo1.png" class="kop-logo" alt="Logo">
                        <div class="kop-text">
                            <h1>Perpustakaan Daerah</h1>
                            <h2>Kota / Kabupaten Anda</h2>
                            <p>
                                Jl. Nama Jalan No. 123, Kecamatan, Kota, Provinsi 12345<br>
                                Telp: (021) 000-0000 &nbsp;|&nbsp; Email: perpustakaan@email.com
                            </p>
                        </div>
                    </div>
                    <div class="kop-sub">
                        <h3>Laporan Data Buku</h3>
                        <p>Periode: {{ now()->format('d F Y') }}</p>
                    </div>
                </div>

                <!-- TABLE -->
                <table>

                    <thead>
                        <tr>
                            <th>Cover</th>
                            <th>Judul Buku</th>
                            <th>Penulis</th>
                            <th>Stok</th>
                            <th>Tersedia</th>
                            <th>Dipinjam</th>
                            <th>Tanggal Ditambahkan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($bukus as $buku)
                        <tr>
                            <td>
                                <img src="{{ asset('storage/' . $buku->cover) }}"
                                     class="cover"
                                     onerror="this.src='{{ asset('aset/no-cover.png') }}'">
                            </td>
                            <td>{{ $buku->judul }}</td>
                            <td>{{ $buku->penulis }}</td>
                            <td>{{ $buku->stok }}</td>
                            <td>{{ $buku->tersedia }}</td>
                            <td>{{ $buku->dipinjam }}</td>
                            <td>{{ \Carbon\Carbon::parse($buku->tanggal)->format('d/m/Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" style="text-align:center;color:#999;padding:40px;">
                                Belum ada data buku.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>

                <!-- TANDA TANGAN (hanya muncul saat print) -->
                <div class="ttd-wrapper">
                    <div class="ttd-box">
                        <p class="ttd-kota">Kota, {{ now()->format('d F Y') }}</p>
                        <p class="ttd-nama">Nama Kepala Perpustakaan</p>
                        <p class="ttd-jabatan">Kepala Perpustakaan</p>
                    </div>
                </div>

            </div>

        </div>

    </div>

</div>

<script>
const submenu = document.getElementById('submenu');
const arrow = document.getElementById('dropdownArrow');

function toggleDropdown(){
    submenu.classList.toggle('open');
    arrow.classList.toggle('open');
}
</script>

</body>
</html>
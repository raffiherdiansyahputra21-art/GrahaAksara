<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Generate Laporan</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

body{
    background:#F9FAFB;
    color:#1F2937;
}

.container{
    display:flex;
    min-height:100vh;
}

/* ================= SIDEBAR ================= */

.sidebar{
    width:260px;
    background:#9b9494;
    display:flex;
    flex-direction:column;
    justify-content:space-between;
    flex-shrink:0;
}

.logo{
    height:130px;
    display:flex;
    justify-content:center;
    align-items:center;
    border-bottom:1px solid rgba(255,255,255,0.2);
}

.logo img{
    width:110px;
    height:110px;
    object-fit:contain;
}

/* ================= MENU ================= */

.menu{
    list-style:none;
    margin-top:10px;
}

.menu li{
    transition:0.2s;
}

.menu li a{
    display:block;
    padding:18px 25px;
    color:white;
    text-decoration:none;
    font-size:15px;
}

.menu li.active{
    background:#e3e3e3;
}

.menu li.active a{
    color:black;
    font-weight:500;
}

.menu li:hover{
    background:#d5d5d5;
}

.menu li:hover a{
    color:black;
}

/* ================= DROPDOWN ================= */

.menu-dropdown-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:18px 25px;
    color:white;
    font-size:15px;
    cursor:pointer;
    transition:0.2s;
    background:#e3e3e3;
    color:black;
    font-weight:500;
}

.menu-dropdown-header:hover{
    background:#d5d5d5;
}

.dropdown-arrow{
    transition:transform 0.3s ease;
    font-size:13px;
}

.dropdown-arrow.open{
    transform:rotate(180deg);
}

.submenu{
    list-style:none;
    background:#877f7f;
    overflow:hidden;
    max-height:0;
    transition:max-height 0.3s ease;
}

.submenu.open{
    max-height:300px;
}

.submenu li a{
    display:block;
    padding:14px 25px 14px 40px;
    color:white;
    text-decoration:none;
    font-size:14px;
    border-bottom:1px solid rgba(255,255,255,0.08);
    transition:0.2s;
}

.submenu li a:hover{
    background:#756e6e;
    color:white;
}

.submenu li.active-sub a{
    background:#e3e3e3;
    color:black;
    font-weight:500;
}

/* ================= LOGOUT ================= */

.bottom-sidebar{
    padding:25px 20px;
    border-top:1px solid rgba(255,255,255,0.2);
}

.logout{
    width:100%;
    padding:12px;
    border:none;
    border-radius:25px;
    background:#ececec;
    cursor:pointer;
    font-size:15px;
    font-family:'Segoe UI', sans-serif;
    box-shadow:0 3px 6px rgba(0,0,0,0.15);
    transition:0.2s;
}

.logout:hover{
    background:white;
}

/* ================= MAIN ================= */

.main{
    flex:1;
    display:flex;
    flex-direction:column;
}

/* ================= TOPBAR ================= */

.topbar{
    height:75px;
    background:#f5f5f5;
    border-bottom:2px solid #cfcfcf;
    display:flex;
    align-items:center;
    padding:0 40px;
}

.topbar h2{
    font-size:30px;
    color:#222;
    font-weight:600;
}

/* ================= CONTENT ================= */

.content{
    padding:30px 40px;
    flex:1;
}

/* ================= CARD ================= */

.card{
    background:white;
    border-radius:12px;
    padding:30px;
    box-shadow:0 4px 10px rgba(0,0,0,0.08);
}

.laporan-header{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    margin-bottom:25px;
}

.laporan-title h2{
    font-size:22px;
    font-weight:600;
    color:#222;
    margin-bottom:5px;
}

.laporan-title p{
    font-size:13px;
    color:#888;
}

.btn-cetak{
    padding:11px 24px;
    background:#4a90d9;
    color:white;
    border:none;
    border-radius:8px;
    font-size:14px;
    font-weight:500;
    cursor:pointer;
    font-family:'Segoe UI', sans-serif;
    transition:0.2s;
    white-space:nowrap;
}

.btn-cetak:hover{
    background:#3a7bc8;
}

/* ================= KOP SURAT ================= */

.kop-surat{
    display:none;
    border-bottom:3px solid #222;
    padding-bottom:15px;
    margin-bottom:20px;
}

.kop-inner{
    display:flex;
    align-items:center;
    gap:20px;
}

.kop-logo{
    width:80px;
    height:80px;
    object-fit:contain;
    flex-shrink:0;
}

.kop-text{
    text-align:center;
    flex:1;
}

.kop-text h1{
    font-size:18px;
    font-weight:700;
    text-transform:uppercase;
    letter-spacing:1px;
    color:#111;
    margin-bottom:4px;
}

.kop-text h2{
    font-size:14px;
    font-weight:600;
    color:#333;
    margin-bottom:4px;
}

.kop-text p{
    font-size:12px;
    color:#555;
    line-height:1.6;
}

.kop-sub{
    margin-top:15px;
    text-align:center;
}

.kop-sub h3{
    font-size:14px;
    font-weight:700;
    text-transform:uppercase;
    letter-spacing:1px;
    text-decoration:underline;
    color:#111;
    margin-bottom:4px;
}

.kop-sub p{
    font-size:12px;
    color:#555;
}

/* ================= TABLE ================= */

table{
    width:100%;
    border-collapse:collapse;
}

thead{
    background:#f3f3f3;
}

thead th{
    padding:14px 16px;
    text-align:left;
    font-size:14px;
    color:#222;
    font-weight:600;
    border-bottom:1px solid #ddd;
}

tbody td{
    padding:16px;
    vertical-align:middle;
    font-size:14px;
    color:#333;
}

tbody tr{
    border-bottom:1px solid #eee;
    transition:0.15s;
}

tbody tr:hover{
    background:#fafafa;
}

tbody tr:last-child{
    border-bottom:none;
}

/* ================= STATUS ================= */

.status{font-weight:500;}
.status-tepat{color:#27ae60;}
.status-terlambat{color:#c0392b;}
.status-menunggu{color:#2980b9;}

/* ================= TANDA TANGAN ================= */

.ttd-wrapper{
    display:none;
    margin-top:50px;
    justify-content:flex-end;
    padding-right:30px;
}

.ttd-box{
    text-align:center;
    width:200px;
}

.ttd-box .ttd-kota{
    font-size:13px;
    color:#333;
    margin-bottom:80px;
}

.ttd-box .ttd-nama{
    font-weight:700;
    font-size:14px;
    border-top:1px solid #222;
    padding-top:6px;
}

.ttd-box .ttd-jabatan{
    font-size:12px;
    color:#555;
    margin-top:3px;
}

/* ================= PRINT ================= */

@media print{
    .sidebar,
    .btn-cetak,
    .topbar,
    .laporan-header{
        display:none !important;
    }

    .main{width:100%;}

    .content{
        padding:10px 20px;
    }

    .card{
        box-shadow:none;
        padding:10px;
    }

    .kop-surat{
        display:block !important;
    }

    thead{
        background:#ddd !important;
        -webkit-print-color-adjust:exact;
        print-color-adjust:exact;
    }

    thead th{
        border:1px solid #999;
    }

    tbody td{
        border:1px solid #ccc;
    }

    .ttd-wrapper{
        display:flex !important;
    }
}

@media(max-width:900px){
    .sidebar{width:220px;}
}

@media(max-width:768px){
    .container{flex-direction:column;}
    .sidebar{width:100%;}
    .content{padding:20px;}
    table{min-width:700px;}
    .card{overflow-x:auto;}
    .laporan-header{flex-direction:column;gap:15px;}
    .topbar{padding:0 20px;}
    .topbar h2{font-size:22px;}
}
</style>
</head>

<body>

<div class="container">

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

            <div class="menu-dropdown-wrapper">
                <div class="menu-dropdown-header" onclick="toggleDropdown()">
                    <span>Generate Laporan</span>
                    <span class="dropdown-arrow" id="dropdownArrow">⌄</span>
                </div>

                <ul class="submenu" id="submenu">
                    <li class="{{ request()->is('laporan/buku') ? 'active-sub' : '' }}">
                        <a href="/laporan/buku">Data Buku</a>
                    </li>

                    <li class="{{ request()->is('laporan/user') ? 'active-sub' : '' }}">
                        <a href="/laporan/user">Data User</a>
                    </li>

                    <li class="{{ request()->is('laporan/peminjaman') ? 'active-sub' : '' }}">
                        <a href="/laporan/peminjaman">Data Peminjaman</a>
                    </li>

                    <li class="{{ request()->is('laporan/pengembalian') ? 'active-sub' : '' }}">
                        <a href="/laporan/pengembalian">Data Pengembalian</a>
                    </li>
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

    <div class="main">

        <div class="topbar">
            <h2>Generate Laporan</h2>
        </div>

        <div class="content">

            <div class="card">

                <div class="laporan-header">
                    <div class="laporan-title">
                        <h2>Laporan Data Peminjaman</h2>
                        <p>Kelola Generate Data Peminjaman Buku</p>
                    </div>

                    <button class="btn-cetak" onclick="window.print()">
                        🖨 Cetak Laporan
                    </button>
                </div>

                <div class="kop-surat">
                    <div class="kop-inner">

                        <img src="/aset/logo1.png" class="kop-logo" alt="Logo">

                        <div class="kop-text">
                            <h1>Perpustakaan Daerah</h1>
                            <h2>Kota / Kabupaten Anda</h2>

                            <p>
                                Jl. Nama Jalan No. 123, Kecamatan, Kota, Provinsi 12345<br>
                                Telp: (021) 000-0000 |
                                Email: perpustakaan@email.com
                            </p>
                        </div>
                    </div>

                    <div class="kop-sub">
                        <h3>Laporan Data Peminjaman Buku</h3>
                        <p>Periode: {{ now()->format('d F Y') }}</p>
                    </div>
                </div>

                <table>

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Peminjam</th>
                            <th>Judul Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Harus Kembali</th>
                            <th>Tgl Dikembalikan</th>
                            <th>Denda</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($peminjamans as $index => $item)

                        <tr>

                            <td>{{ $index + 1 }}</td>

                            <td>{{ $item->nama ?? '-' }}</td>

                            <td>{{ $item->judul_buku ?? '-' }}</td>

                            <td>{{ $item->tanggal_pinjam ?? '-' }}</td>

                            <td>
                                {{ $item->tanggal_harus_kembali ?? $item->tanggal_kembali ?? '-' }}
                            </td>

                            <td>
                                {{ $item->tanggal_dikembalikan ?? $item->tanggal_pengembalian ?? '-' }}
                            </td>

                            <td>

                                @if(isset($item->denda) && $item->denda > 0)

                                    <span style="color:#c0392b;font-weight:600;">
                                        Rp {{ number_format($item->denda, 0, ',', '.') }}
                                    </span>

                                @else

                                    <span style="color:#27ae60;">
                                        Tidak Ada
                                    </span>

                                @endif

                            </td>

                            <td>

                                @php
                                    $s = strtolower($item->status ?? 'menunggu');
                                @endphp

                                <span class="status
                                    @if($s == 'tepat waktu' || $s == 'selesai' || $s == 'dikembalikan')
                                        status-tepat
                                    @elseif($s == 'terlambat')
                                        status-terlambat
                                    @else
                                        status-menunggu
                                    @endif">

                                    {{ ucwords($item->status ?? 'Menunggu') }}

                                </span>

                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="8" style="text-align:center;color:#999;padding:40px;">
                                Belum ada data peminjaman.
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

                <div class="ttd-wrapper">
                    <div class="ttd-box">
                        <p class="ttd-kota">
                            Kota, {{ now()->format('d F Y') }}
                        </p>

                        <p class="ttd-nama">
                            Nama Kepala Perpustakaan
                        </p>

                        <p class="ttd-jabatan">
                            Kepala Perpustakaan
                        </p>
                    </div>
                </div>

            </div>

        </div>

    </div>

</div>

<script>

const isLaporanPage = window.location.pathname.startsWith('/laporan');

const submenu = document.getElementById('submenu');

const arrow = document.getElementById('dropdownArrow');

if (isLaporanPage) {
    submenu.classList.add('open');
    arrow.classList.add('open');
}

function toggleDropdown() {
    submenu.classList.toggle('open');
    arrow.classList.toggle('open');
}

</script>

</body>
</html>
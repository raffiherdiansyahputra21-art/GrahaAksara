<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Pengembalian</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    background: #dde1e5;
}

.container {
    display: flex;
    min-height: 100vh;
}

.sidebar {
    width: 260px;
    background: #9b9494;
    display: flex;
    flex-direction: column;
    justify-content: space-between;

    position: fixed;
    top: 0;
    left: 0;
    height: 100vh;
    overflow-y: auto;
    z-index: 100;
}

.logo {
    height: 130px;
    display: flex;
    justify-content: center;
    align-items: center;
    border-bottom: 1px solid rgba(255,255,255,0.2);
}

.logo img {
    width: 110px;
    height: 110px;
    object-fit: contain;
}

.menu {
    list-style: none;
    margin-top: 10px;
}

.menu li {
    transition: 0.2s;
}

.menu li a {
    display: block;
    padding: 18px 25px;
    color: white;
    text-decoration: none;
    font-size: 15px;
}

.menu li.active {
    background: #e3e3e3;
}

.menu li.active a {
    color: black;
    font-weight: 500;
}

.menu li:hover {
    background: #d5d5d5;
}

.menu li:hover a {
    color: black;
}

.bottom-sidebar {
    padding: 25px 20px;
    border-top: 1px solid rgba(255,255,255,0.2);
}

.logout {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 25px;
    background: #ececec;
    cursor: pointer;
    font-size: 15px;
    box-shadow: 0 3px 6px rgba(0,0,0,0.15);
    transition: 0.2s;
}

.logout:hover {
    background: white;
}

.main {
    flex: 1;
    margin-left: 260px;
}

.topbar {
    height: 75px;
    background: #f5f5f5;
    border-bottom: 2px solid #cfcfcf;
    display: flex;
    align-items: center;
    padding: 0 40px;
}

.topbar h2 {
    font-size: 30px;
    color: #222;
    font-weight: 600;
}

.content {
    padding: 40px;
}

.card {
    background: white;
    border-radius: 12px;
    padding: 30px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.12);
}

.laporan-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 25px;
}

.laporan-title h2 {
    font-size: 22px;
    font-weight: 600;
    color: #222;
    margin-bottom: 5px;
}

.laporan-title p {
    font-size: 13px;
    color: #888;
}

.btn-cetak {
    padding: 11px 24px;
    background: #ececec;
    color: black;
    border: none;
    border-radius: 25px;
    font-size: 14px;
    cursor: pointer;
    box-shadow: 0 3px 6px rgba(0,0,0,0.15);
    transition: 0.2s;
    white-space: nowrap;
}

.btn-cetak:hover {
    background: white;
}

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
}

.kop-text {
    text-align: center;
    flex: 1;
}

.kop-text h1 {
    font-size: 18px;
    font-weight: 700;
    text-transform: uppercase;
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
    text-decoration: underline;
    color: #111;
    margin-bottom: 4px;
}

.kop-sub p {
    font-size: 12px;
    color: #555;
}

.table-box {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
}

table th {
    height: 50px;
    background: #f5f5f5;
    border-bottom: 2px solid #cfcfcf;
    font-size: 14px;
    font-weight: 600;
    text-align: left;
    padding-left: 20px;
    color: #222;
    white-space: nowrap;
}

table td {
    height: 55px;
    padding-left: 20px;
    font-size: 14px;
    color: #444;
    border-bottom: 1px solid #eeeeee;
    white-space: nowrap;
}

table tr:last-child td {
    border-bottom: none;
}

table tr:hover td {
    background: #f9f9f9;
}

.center {
    text-align: center;
    padding-left: 0;
}

.status {
    display: inline-block;
    padding: 4px 14px;
    border-radius: 25px;
    font-size: 12px;
    font-weight: 500;
}

.status-tepat {
    background: #d4edda;
    color: #155724;
}

.status-terlambat {
    background: #f8d7da;
    color: #721c24;
}

.status-menunggu {
    background: #fff3cd;
    color: #856404;
}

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

@media print {
    .sidebar,
    .topbar,
    .laporan-header,
    .btn-cetak {
        display: none !important;
    }

    body {
        background: white;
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
        padding: 10px;
    }

    .kop-surat {
        display: block !important;
    }

    .ttd-wrapper {
        display: flex !important;
    }

    table th,
    table td {
        border: 1px solid #999;
    }
}

@media(max-width:900px) {
    .sidebar {
        width: 220px;
    }

    .main {
        margin-left: 220px;
    }
}

@media(max-width:768px) {
    .container {
        flex-direction: column;
    }

    .sidebar {
        position: static;
        width: 100%;
        height: auto;
    }

    .main {
        margin-left: 0;
    }

    .topbar {
        padding: 0 20px;
    }

    .content {
        padding: 25px 20px;
    }

    .laporan-header {
        flex-direction: column;
        gap: 15px;
    }

    table {
        min-width: 700px;
    }
}
</style>
</head>

<body>

<div class="container">

    <div class="sidebar">

        <div>

            <div class="logo">
                <img src="{{ asset('aset/logo1.png') }}" alt="Logo">
            </div>

            <ul class="menu">

                <li>
                    <a href="{{ route('petugas.dashboard') }}">Dashboard</a>
                </li>

                <li>
                    <a href="{{ route('petugas.buku') }}">Data Buku</a>
                </li>

                <li>
                    <a href="{{ route('petugas.pinjam') }}">Peminjaman</a>
                </li>

                <li>
                    <a href="{{ route('petugas.datapinjam') }}">Data Peminjaman</a>
                </li>

                <li>
                    <a href="{{ route('petugas.kembali') }}">Pengembalian</a>
                </li>

                <li class="active">
                    <a href="{{ route('petugas.datakembali') }}">Data Pengembalian</a>
                </li>

                <li>
                    <a href="{{ route('petugas.ulasan') }}">Kelola Ulasan</a>
                </li>

            </ul>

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
            <h2>Data Pengembalian</h2>
        </div>

        <div class="content">

            <div class="card">

                <div class="laporan-header">
                    <div class="laporan-title">
                        <h2>Laporan Data Pengembalian</h2>
                        <p>Kelola Generate Data Pengembalian Buku</p>
                    </div>

                    <button class="btn-cetak" onclick="window.print()">Cetak Laporan</button>
                </div>

                <div class="kop-surat">
                    <div class="kop-inner">
                        <img src="{{ asset('aset/logo1.png') }}" class="kop-logo" alt="Logo">

                        <div class="kop-text">
                            <h1>Perpustakaan Daerah</h1>
                            <h2>Kota / Kabupaten Anda</h2>
                            <p>
                                Jl. Nama Jalan No. 123, Kecamatan, Kota, Provinsi 12345<br>
                                Telp: (021) 000-0000 | Email: perpustakaan@email.com
                            </p>
                        </div>
                    </div>

                    <div class="kop-sub">
                        <h3>Laporan Data Pengembalian Buku</h3>
                        <p>Periode: {{ now()->format('d F Y') }}</p>
                    </div>
                </div>

                <div class="table-box">
                    <table>
                        <thead>
                            <tr>
                                <th class="center" width="60">No</th>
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
                            @forelse($peminjaman as $index => $item)
                            <tr>
                                <td class="center">{{ $index + 1 }}</td>
                                <td>{{ $item->nama ?? '-' }}</td>
                                <td>{{ $item->judul_buku ?? '-' }}</td>
                                <td>{{ $item->tanggal_pinjam ?? '-' }}</td>
                                <td>{{ $item->tanggal_harus_kembali ?? $item->tanggal_kembali ?? '-' }}</td>
                                <td>{{ $item->tanggal_dikembalikan ?? $item->tanggal_pengembalian ?? '-' }}</td>
                                <td>
                                    @if(isset($item->denda) && $item->denda > 0)
                                        Rp {{ number_format($item->denda, 0, ',', '.') }}
                                    @else
                                        Tidak Ada
                                    @endif
                                </td>
                                <td>
                                    @php $s = strtolower($item->status ?? 'menunggu'); @endphp

                                    @if($s == 'tepat waktu' || $s == 'selesai' || $s == 'dikembalikan')
                                        <span class="status status-tepat">{{ ucwords($item->status ?? 'Menunggu') }}</span>
                                    @elseif($s == 'terlambat')
                                        <span class="status status-terlambat">{{ ucwords($item->status ?? 'Menunggu') }}</span>
                                    @else
                                        <span class="status status-menunggu">{{ ucwords($item->status ?? 'Menunggu') }}</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="center" style="padding:40px;color:#aaa;">
                                    Belum ada data pengembalian.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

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

</body>
</html>
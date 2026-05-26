<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Peminjaman Petugas</title>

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

/* SIDEBAR KUNCI */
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

/* MAIN */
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

.alert {
    padding: 12px 18px;
    border-radius: 10px;
    margin-bottom: 25px;
    font-size: 14px;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.table-box {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 10px rgba(0,0,0,0.12);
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
}

table td {
    height: 55px;
    padding-left: 20px;
    font-size: 14px;
    color: #444;
    border-bottom: 1px solid #eeeeee;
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

.badge {
    display: inline-block;
    padding: 4px 14px;
    border-radius: 25px;
    font-size: 12px;
    font-weight: 500;
}

.badge-menunggu {
    background: #fff3cd;
    color: #856404;
}

.badge-diterima {
    background: #d4edda;
    color: #155724;
}

.badge-ditolak {
    background: #f8d7da;
    color: #721c24;
}

.aksi {
    display: flex;
    gap: 10px;
    align-items: center;
}

.aksi form {
    display: inline;
}

.aksi button {
    padding: 7px 18px;
    border-radius: 25px;
    border: none;
    cursor: pointer;
    font-size: 13px;
    font-family: 'Segoe UI', sans-serif;
    font-weight: 500;
    box-shadow: 0 3px 6px rgba(0,0,0,0.1);
    transition: 0.2s;
}

.btn-terima {
    background: #ececec;
    color: black;
}

.btn-terima:hover {
    background: white;
}

.btn-tolak {
    background: #ececec;
    color: black;
}

.btn-tolak:hover {
    background: white;
}

@media(max-width:900px) {
    .sidebar {
        width: 220px;
    }

    .main {
        margin-left: 220px;
    }

    table {
        font-size: 13px;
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

                <li>
                    <a href="{{ route('petugas.dashboard') }}">Dashboard</a>
                </li>

                <li>
                    <a href="{{ route('petugas.buku') }}">Data Buku</a>
                </li>

                <li class="active">
                    <a href="{{ route('petugas.pinjam') }}">Peminjaman</a>
                </li>

                <li>
                    <a href="{{ route('petugas.datapinjam') }}">Data Peminjaman</a>
                </li>

                <li>
                    <a href="{{ route('petugas.kembali') }}">Pengembalian</a>
                </li>

                <li>
                    <a href="{{ route('petugas.datakembali') }}">Data Pengembalian</a>
                </li>

                <li>
                    <a href="{{ route('petugas.ulasan') }}">Kelola Ulasan</a>
                </li>

            </ul>

        </div>

        <div class="bottom-sidebar">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout">Log Out</button>
            </form>
        </div>

    </div>

    <!-- MAIN -->
    <div class="main">

        <div class="topbar">
            <h2>Peminjaman</h2>
        </div>

        <div class="content">

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="table-box">
                <table>
                    <thead>
                        <tr>
                            <th class="center" width="60">NO</th>
                            <th width="220">Buku</th>
                            <th width="200">User</th>
                            <th width="110">Durasi</th>
                            <th width="170">Tanggal Pinjam</th>
                            <th width="130">Status</th>
                            <th class="center" width="180">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($peminjaman as $i => $p)
                        <tr>
                            <td class="center">{{ $i + 1 }}</td>
                            <td>{{ $p->judul_buku }}</td>
                            <td>{{ $p->nama }}</td>
                            <td>{{ $p->durasi ?? '-' }} Hari</td>
                            <td>
                                {{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d/m/Y') }}<br>
                                <span style="color:#aaa; font-size:12px;">
                                    {{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d/m/Y') }}
                                </span>
                            </td>
                            <td>
                                @if ($p->status === 'menunggu')
                                    <span class="badge badge-menunggu">Menunggu</span>
                                @elseif ($p->status === 'diterima')
                                    <span class="badge badge-diterima">Diterima</span>
                                @elseif ($p->status === 'ditolak')
                                    <span class="badge badge-ditolak">Ditolak</span>
                                @else
                                    <span class="badge">{{ $p->status }}</span>
                                @endif
                            </td>
                            <td>
                                @if ($p->status === 'menunggu')
                                <div class="aksi">
                                    <form action="{{ route('petugas.terima', $p->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn-terima"
                                            onclick="return confirm('Setujui peminjaman ini?')">
                                            Terima
                                        </button>
                                    </form>

                                    <form action="{{ route('petugas.tolak', $p->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn-tolak"
                                            onclick="return confirm('Tolak peminjaman ini?')">
                                            Tolak
                                        </button>
                                    </form>
                                </div>
                                @else
                                    <span style="font-size:12px; color:#aaa;">
                                        Sudah diproses
                                    </span>
                                @endif
                            </td>
                        </tr>

                        @empty
                        <tr>
                            <td colspan="7" class="center" style="padding: 40px; color: #aaa;">
                                Belum ada data peminjaman.
                            </td>
                        </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

        </div>

    </div>

</div>

</body>
</html>
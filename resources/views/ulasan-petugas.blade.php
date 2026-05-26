<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Ulasan</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

body{
    background:#dde1e5;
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

/* ================= FLASH MESSAGE ================= */

.alert{
    padding:13px 18px;
    border-radius:8px;
    font-size:14px;
    margin-bottom:20px;
    background:#d4edda;
    color:#155724;
}

/* ================= CARD ================= */

.card{
    background:white;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 4px 10px rgba(0,0,0,0.08);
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
    vertical-align:top;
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

.ulasan-text{
    max-width:260px;
    line-height:1.6;
    font-size:13px;
}

/* ================= HAPUS ================= */

.btn-hapus{
    background:none;
    border:none;
    color:#e74c3c;
    font-weight:500;
    font-size:14px;
    cursor:pointer;
    font-family:'Segoe UI', sans-serif;
    padding:0;
    transition:0.2s;
}

.btn-hapus:hover{
    text-decoration:underline;
    color:#c0392b;
}

/* ================= RESPONSIVE ================= */

@media(max-width:900px){
    .sidebar{width:220px;}
}

@media(max-width:768px){
    .container{flex-direction:column;}
    .sidebar{width:100%;}
    .content{padding:20px;}
    .card{overflow-x:auto;}
    table{min-width:700px;}
    .topbar{padding:0 20px;}
    .topbar h2{font-size:22px;}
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

                <li>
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

                <li class="active">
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

        <!-- TOPBAR -->
        <div class="topbar">
            <h2>Kelola Ulasan</h2>
        </div>

        <!-- CONTENT -->
        <div class="content">

            @if(session('success'))
                <div class="alert">{{ session('success') }}</div>
            @endif

            <div class="card">

                <table>

                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>Nama</th>
                            <th>Judul Buku</th>
                            <th>Ulasan</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($ulasans as $index => $ulasan)

                        <tr>

                            <td>{{ $index + 1 }}</td>

                            <td>{{ $ulasan->nama }}</td>

                            <td>{{ $ulasan->judul_buku }}</td>

                            <td class="ulasan-text">
                                {{ $ulasan->ulasan }}
                            </td>

                            <!-- BAGIAN ERROR DIPERBAIKI -->
                            <td>
                                {{ date('d M Y', strtotime($ulasan->created_at)) }}
                            </td>

                            <td>

                                <form action="{{ route('petugas.ulasan.destroy', $ulasan->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus ulasan ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn-hapus">
                                        Hapus
                                    </button>

                                </form>

                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="6"
                                style="text-align:center;color:#999;padding:40px;">
                                Belum ada ulasan.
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
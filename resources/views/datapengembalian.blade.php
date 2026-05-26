<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Generate Laporan</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:#dde1e5;}
.container{display:flex;min-height:100vh;}
.sidebar{width:260px;background:#9b9494;display:flex;flex-direction:column;justify-content:space-between;flex-shrink:0;}
.logo{height:130px;display:flex;justify-content:center;align-items:center;border-bottom:1px solid rgba(255,255,255,0.2);}
.logo img{width:110px;height:110px;object-fit:contain;}
.menu{list-style:none;margin-top:10px;}
.menu li{transition:0.2s;}
.menu li a{display:block;padding:18px 25px;color:white;text-decoration:none;font-size:15px;}
.menu li:hover{background:#d5d5d5;}
.menu li:hover a{color:black;}
.menu-dropdown-header{display:flex;justify-content:space-between;align-items:center;padding:18px 25px;color:black;font-size:15px;cursor:pointer;transition:0.2s;background:#e3e3e3;font-weight:500;}
.menu-dropdown-header:hover{background:#d5d5d5;}
.dropdown-arrow{transition:transform 0.3s ease;font-size:13px;}
.dropdown-arrow.open{transform:rotate(180deg);}
.submenu{list-style:none;background:#877f7f;overflow:hidden;max-height:0;transition:max-height 0.3s ease;}
.submenu.open{max-height:300px;}
.submenu li a{display:block;padding:14px 25px 14px 40px;color:white;text-decoration:none;font-size:14px;border-bottom:1px solid rgba(255,255,255,0.08);transition:0.2s;}
.submenu li a:hover{background:#756e6e;color:white;}
.submenu li.active-sub a{background:#e3e3e3;color:black;font-weight:500;}
.bottom-sidebar{padding:25px 20px;border-top:1px solid rgba(255,255,255,0.2);}
.logout{width:100%;padding:12px;border:none;border-radius:25px;background:#ececec;cursor:pointer;font-size:15px;font-family:'Poppins',sans-serif;box-shadow:0 3px 6px rgba(0,0,0,0.15);transition:0.2s;}
.logout:hover{background:white;}
.main{flex:1;display:flex;flex-direction:column;}
.topbar{height:75px;background:#f5f5f5;border-bottom:2px solid #cfcfcf;display:flex;align-items:center;padding:0 40px;}
.topbar h2{font-size:28px;color:#222;font-weight:600;}
.content{padding:30px 40px;flex:1;}
.card{background:white;border-radius:12px;padding:30px;box-shadow:0 4px 10px rgba(0,0,0,0.08);}
.laporan-header{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:25px;}
.laporan-title h2{font-size:22px;font-weight:600;color:#222;margin-bottom:5px;}
.laporan-title p{font-size:13px;color:#888;}
.btn-cetak{padding:11px 24px;background:#4a90d9;color:white;border:none;border-radius:8px;font-size:14px;font-weight:500;cursor:pointer;transition:0.2s;white-space:nowrap;}
.btn-cetak:hover{background:#3a7bc8;}
table{width:100%;border-collapse:collapse;}
thead th{padding:14px 16px;text-align:left;font-size:14px;color:#222;font-weight:600;border-bottom:2px solid #ddd;}
tbody td{padding:16px;vertical-align:middle;font-size:14px;color:#333;}
tbody tr{border-bottom:1px solid #eee;transition:0.15s;}
tbody tr:hover{background:#fafafa;}
tbody tr:last-child{border-bottom:none;}
.status-kembali{color:#4a90d9;font-weight:500;}
.status-dipinjam{color:#e07b00;font-weight:500;}
@media print{
    .sidebar,.btn-cetak{display:none;}
    .main{width:100%;}
    .topbar{display:none;}
    .content{padding:10px;}
    .card{box-shadow:none;}
}
@media(max-width:768px){
    .container{flex-direction:column;}
    .sidebar{width:100%;}
    .content{padding:20px;}
    table{min-width:700px;}
    .card{overflow-x:auto;}
    .laporan-header{flex-direction:column;gap:15px;}
}
</style>
</head>
<body>
<div class="container">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div>
            <div class="logo">
                <img src="{{ asset('aset/logo1.png') }}" alt="Logo">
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
                    <span class="dropdown-arrow open" id="dropdownArrow">⌄</span>
                </div>
                <ul class="submenu open" id="submenu">
                    <li><a href="/laporan/buku">Data Buku</a></li>
                    <li><a href="/laporan/user">Data User</a></li>
                    <li><a href="/laporan/peminjaman">Data Peminjaman</a></li>
                    <li class="active-sub"><a href="/laporan/pengembalian">Data Pengembalian</a></li>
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
                <div class="laporan-header">
                    <div class="laporan-title">
                        <h2>Laporan Data Pengembalian</h2>
                        <p>Kelola Generate atau Peminjamnba Buku</p>
                    </div>
                    <button class="btn-cetak" onclick="window.print()">Cetak Laporan</button>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Judul Buku</th>
                            <th>Tgl Peminjaman</th>
                            <th>Tgl Pengembalian</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pengembalians as $item)
                        <tr>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->judul_buku }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d/m/Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d/m/Y') }}</td>
                            <td>
                                @if($item->status == 'dikembalikan')
                                    <span class="status-kembali">Sudah Dikembalikan</span>
                                @else
                                    <span class="status-dipinjam">{{ ucfirst($item->status) }}</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" style="text-align:center;color:#999;padding:40px;">
                                Belum ada data pengembalian.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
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
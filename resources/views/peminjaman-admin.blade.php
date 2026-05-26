<!-- resources/views/peminjaman-admin.blade.php -->

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Peminjaman Admin</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Inter',-apple-system,'Segoe UI','Roboto',sans-serif;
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

.menu-dropdown-wrapper{
    margin-top:0;
}

.menu-dropdown-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:18px 25px;
    color:white;
    font-size:15px;
    cursor:pointer;
    transition:0.2s;
    background:transparent;
}

.menu-dropdown-header:hover{
    background:#d5d5d5;
    color:black;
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
    font-size:28px;
    color:#222;
    font-weight:600;
}

/* ================= CONTENT ================= */

.content{
    padding:30px 40px;
    flex:1;
}

/* ================= ALERT ================= */

.alert{
    padding:14px 18px;
    border-radius:10px;
    margin-bottom:25px;
    font-size:14px;
}

.alert-success{
    background:#DCFCE7;
    color:#166534;
    border:1px solid #BBF7D0;
}

/* ================= TABLE ================= */

.table-box{
    background:white;
    border-radius:14px;
    overflow:hidden;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#F3F4F6;
    padding:18px;
    text-align:left;
    font-size:14px;
    font-weight:600;
    color:#374151;
}

td{
    padding:18px;
    border-top:1px solid #F1F1F1;
    font-size:14px;
    color:#444;
}

tr:hover td{
    background:#FAFAFA;
}

.center{
    text-align:center;
}

/* ================= BADGE ================= */

.badge{
    display:inline-block;
    padding:6px 14px;
    border-radius:20px;
    font-size:12px;
    font-weight:500;
}

.badge-menunggu{
    background:#FEF3C7;
    color:#92400E;
}

.badge-diterima{
    background:#DCFCE7;
    color:#166534;
}

.badge-ditolak{
    background:#FEE2E2;
    color:#B91C1C;
}

/* ================= AKSI ================= */

.aksi{
    display:flex;
    gap:10px;
    align-items:center;
    justify-content:center;
}

.aksi form{
    display:inline;
}

.aksi button{
    padding:8px 18px;
    border-radius:8px;
    border:none;
    cursor:pointer;
    font-size:13px;
    font-weight:500;
    transition:0.2s;
}

.btn-terima{
    background:#DCFCE7;
    color:#166534;
}

.btn-terima:hover{
    background:#BBF7D0;
}

.btn-tolak{
    background:#FEE2E2;
    color:#B91C1C;
}

.btn-tolak:hover{
    background:#FECACA;
}

/* ================= RESPONSIVE ================= */

@media(max-width:900px){

    .sidebar{
        width:220px;
    }

    table{
        font-size:13px;
    }

}

@media(max-width:768px){

    .container{
        flex-direction:column;
    }

    .sidebar{
        width:100%;
    }

    .topbar{
        padding:0 20px;
    }

    .content{
        padding:25px 20px;
    }

    .table-box{
        overflow-x:auto;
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
                    <a href="/dash-admin">Dashboard</a>
                </li>

                <li>
                    <a href="/kategori">Kelola Kategori</a>
                </li>

                <li>
                    <a href="/kelolabuku">Kelola Buku</a>
                </li>

                <li>
                    <a href="/kelolauser">Kelola User</a>
                </li>

                <li class="active">
                    <a href="/peminjaman-admin">Peminjaman</a>
                </li>

                <li>
                    <a href="/pengembalian">Pengembalian</a>
                </li>

                <li>
                    <a href="/kelolapetugas">Kelola Petugas</a>
                </li>

                <li>
                    <a href="/ulasan">Kelola Ulasan</a>
                </li>

            </ul>

            <!-- DROPDOWN -->
            <div class="menu-dropdown-wrapper">

                <div class="menu-dropdown-header" onclick="toggleDropdown()">
                    <span>Generate Laporan</span>
                    <span class="dropdown-arrow" id="dropdownArrow">⌄</span>
                </div>

                <ul class="submenu" id="submenu">
                    <li><a href="/laporan/buku">Data Buku</a></li>
                    <li><a href="/laporan/user">Data User</a></li>
                    <li><a href="/laporan/peminjaman">Data Peminjaman</a></li>
                    <li><a href="/laporan/pengembalian">Data Pengembalian</a></li>
                </ul>

            </div>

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
            <h2>Peminjaman</h2>
        </div>

        <!-- CONTENT -->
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
                            <th class="center" width="200">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($peminjaman as $i => $p)

                        <tr>

                            <td class="center">
                                {{ $i + 1 }}
                            </td>

                            <td>
                                {{ $p->judul_buku }}
                            </td>

                            <td>
                                {{ $p->nama_user }}
                            </td>

                            <td>
                                {{ $p->durasi ?? '-' }} Hari
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d/m/Y') }}
                                <br>

                                <span style="color:#9CA3AF;font-size:12px;">
                                    {{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d/m/Y') }}
                                </span>
                            </td>

                            <td>

                                @if ($p->status === 'menunggu')

                                    <span class="badge badge-menunggu">
                                        Menunggu
                                    </span>

                                @elseif ($p->status === 'diterima')

                                    <span class="badge badge-diterima">
                                        Diterima
                                    </span>

                                @elseif ($p->status === 'ditolak')

                                    <span class="badge badge-ditolak">
                                        Ditolak
                                    </span>

                                @else

                                    <span class="badge">
                                        {{ $p->status }}
                                    </span>

                                @endif

                            </td>

                            <td>

                                @if ($p->status === 'menunggu')

                                <div class="aksi">

                                    <form action="{{ route('peminjaman-admin.terima', $p->id) }}"
                                          method="POST">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="btn-terima"
                                                onclick="return confirm('Setujui peminjaman ini?')">

                                            Terima

                                        </button>

                                    </form>

                                    <form action="{{ route('peminjaman-admin.tolak', $p->id) }}"
                                          method="POST">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="btn-tolak"
                                                onclick="return confirm('Tolak peminjaman ini?')">

                                            Tolak

                                        </button>

                                    </form>

                                </div>

                                @else

                                    <span style="font-size:12px;color:#9CA3AF;">
                                        Sudah diproses
                                    </span>

                                @endif

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="7"
                                class="center"
                                style="padding:40px;color:#9CA3AF;">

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
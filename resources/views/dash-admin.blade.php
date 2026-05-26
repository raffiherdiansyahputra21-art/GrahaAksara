<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin</title>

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
    font-weight:400;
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
    font-family:'Poppins',sans-serif;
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

.welcome h1{
    font-size:44px;
    color:#111;
    margin-bottom:8px;
    font-weight:700;
}

.welcome p{
    font-size:18px;
    color:#666;
}

/* ================= CARDS ================= */

.cards{
    display:flex;
    gap:25px;
    margin-top:40px;
    flex-wrap:wrap;
}

.card{
    width:210px;
    min-height:150px;
    background:white;
    border-radius:12px;
    padding:18px 22px;
    box-shadow:0 4px 10px rgba(0,0,0,0.12);
    transition:0.2s;
    display:flex;
    flex-direction:column;
    justify-content:center;
}

.card:hover{
    transform:translateY(-5px);
}

.card p{
    font-size:14px;
    color:#444;
    margin-bottom:10px;
}

.card h2{
    font-size:40px;
    color:#111;
    font-weight:600;
}

/* ================= RESPONSIVE ================= */

@media(max-width:900px){

    .sidebar{
        width:220px;
    }

    .welcome h1{
        font-size:32px;
    }

    .card{
        width:180px;
    }
}

@media(max-width:768px){

    .container{
        flex-direction:column;
    }

    .sidebar{
        width:100%;
    }

    .cards{
        justify-content:center;
    }

    .topbar{
        padding:0 20px;
    }

    .content{
        padding:25px 20px;
    }

    .welcome h1{
        font-size:28px;
    }

    .card{
        width:100%;
        max-width:300px;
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

                <li class="active">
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

                <li>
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
            <h2>Dashboard Admin</h2>
        </div>

        <!-- CONTENT -->
        <div class="content">

            <!-- WELCOME -->
            <div class="welcome">
                <h1>Selamat datang dan bekerja, Admin!</h1>
                <p>Perpustakaan Digital Graha Aksara</p>
            </div>

            <!-- CARDS -->
            <div class="cards">

                <div class="card">
                    <p>Total Buku</p>
                    <h2>{{ $totalBuku }}</h2>
                </div>

                <div class="card">
                    <p>Total Peminjaman</p>
                    <h2>{{ $totalPeminjam }}</h2>
                </div>

                <div class="card">
                    <p>Total User</p>
                    <h2>{{ $totalUser }}</h2>
                </div>

                <div class="card">
                    <p>Total Petugas</p>
                    <h2>{{ $totalPetugas }}</h2>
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
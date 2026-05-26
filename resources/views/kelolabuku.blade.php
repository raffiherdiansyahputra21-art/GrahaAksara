<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Buku</title>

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

    position:fixed;
    top:0;
    left:0;
    height:100vh;
    overflow-y:auto;
    z-index:100;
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
}

.submenu li a:hover{
    background:#756e6e;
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
    margin-left:260px;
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

/* ================= FORM ================= */

.form-box{
    background:white;
    border-radius:14px;
    padding:25px 30px;
    margin-bottom:30px;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
}

.form-box h3{
    font-size:20px;
    color:#222;
    font-weight:600;
    margin-bottom:20px;
}

.form-row{
    display:flex;
    gap:15px;
    align-items:flex-end;
    flex-wrap:wrap;
}

.form-row input{
    flex:1;
    min-width:180px;
    padding:12px 15px;
    border:1px solid #ddd;
    border-radius:8px;
    font-size:14px;
    outline:none;
}

.form-row input:focus{
    border-color:#9b9494;
}

.save-btn{
    padding:12px 24px;
    background:#DCFCE7;
    color:#166534;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-size:14px;
    font-weight:500;
    transition:0.2s;
}

.save-btn:hover{
    background:#BBF7D0;
}

/* ================= BOOK ================= */

.section-title{
    font-size:20px;
    font-weight:600;
    color:#222;
    margin-bottom:20px;
}

.books{
    display:grid;
    grid-template-columns:repeat(auto-fill, minmax(200px, 1fr));
    gap:25px;
}

.book-card{
    background:white;
    padding:15px;
    border-radius:14px;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
    transition:0.2s;
}

.book-card:hover{
    transform:translateY(-4px);
}

.book-card img{
    width:100%;
    height:240px;
    object-fit:cover;
    border-radius:8px;
}

.book-card p{
    margin-top:10px;
    color:#6B7280;
    font-size:13px;
}

.book-card h3{
    margin-top:5px;
    font-size:15px;
    color:#222;
    font-weight:600;
}

.book-actions{
    margin-top:12px;
}

.delete-btn{
    width:100%;
    padding:9px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-size:13px;
    font-weight:500;
    background:#FEE2E2;
    color:#B91C1C;
    transition:0.2s;
}

.delete-btn:hover{
    background:#FECACA;
}

/* ================= RESPONSIVE ================= */

@media(max-width:900px){

    .sidebar{
        width:220px;
    }

    .main{
        margin-left:220px;
    }
}

@media(max-width:768px){

    .container{
        flex-direction:column;
    }

    .sidebar{
        position:static;
        width:100%;
        height:auto;
    }

    .main{
        margin-left:0;
    }

    .topbar{
        padding:0 20px;
    }

    .content{
        padding:25px 20px;
    }

    .form-row{
        flex-direction:column;
    }

    .form-row input,
    .save-btn{
        width:100%;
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

                <li class="active">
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

        <!-- LOGOUT -->
        <div class="bottom-sidebar">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout">
                    Log Out
                </button>
            </form>
        </div>

    </div>

    <!-- MAIN -->
    <div class="main">

        <div class="topbar">
            <h2>Kelola Buku</h2>
        </div>

        <div class="content">

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <!-- FORM -->
            <div class="form-box">

                <h3>Tambah Buku Baru</h3>

                <form action="{{ route('kelolabuku.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <div class="form-row">

                        <input type="text"
                               name="judul"
                               placeholder="Judul Buku"
                               required>

                        <input type="text"
                               name="penulis"
                               placeholder="Penulis"
                               required>

                        <input type="file"
                               name="cover"
                               required>

                        <button type="submit" class="save-btn">
                            + Tambah Buku
                        </button>

                    </div>

                </form>

            </div>

            <!-- TITLE -->
            <p class="section-title">Daftar Buku</p>

            <!-- BOOK -->
            <div class="books">

                @foreach($books as $book)

                <div class="book-card">

                    <img src="{{ $book->cover ? asset('storage/' . $book->cover) : asset('storage/foto/cover/placeholder.jpg') }}">

                    <p>{{ $book->penulis }}</p>

                    <h3>{{ $book->judul }}</h3>

                    <div class="book-actions">

                        <form action="{{ route('kelolabuku.delete', $book->id) }}"
                              method="POST">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="delete-btn"
                                    onclick="return confirm('Hapus buku ini?')">

                                Hapus

                            </button>

                        </form>

                    </div>

                </div>

                @endforeach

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
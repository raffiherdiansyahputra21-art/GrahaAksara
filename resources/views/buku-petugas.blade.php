<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Buku</title>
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

/* MAIN GESER */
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

.section-title {
    background: white;
    border-radius: 12px;
    padding: 22px 30px;
    margin-bottom: 30px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.12);
}

.section-title h1 {
    font-size: 34px;
    color: #222;
    font-weight: 600;
    margin-bottom: 8px;
}

.section-title p {
    font-size: 16px;
    color: #666;
}

.books {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 25px;
}

.book-card {
    background: white;
    padding: 15px;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.12);
    transition: 0.2s;
}

.book-card:hover {
    transform: translateY(-5px);
}

.book-card img {
    width: 100%;
    height: 240px;
    object-fit: cover;
    border-radius: 8px;
}

.book-card p {
    margin-top: 10px;
    color: #444;
    font-size: 14px;
}

.book-card h3 {
    margin-top: 5px;
    font-size: 18px;
    color: #222;
    font-weight: 600;
}

.empty {
    background: white;
    border-radius: 12px;
    padding: 40px;
    text-align: center;
    color: #aaa;
    box-shadow: 0 4px 10px rgba(0,0,0,0.12);
}

/* RESPONSIVE */
@media(max-width:900px) {
    .sidebar {
        width: 220px;
    }

    .main {
        margin-left: 220px;
    }

    .books {
        grid-template-columns: repeat(2, 1fr);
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

    .books {
        grid-template-columns: 1fr;
    }

    .section-title h1 {
        font-size: 26px;
    }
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

                <li>
                    <a href="{{ route('petugas.dashboard') }}">Dashboard</a>
                </li>

                <li class="active">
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

    <div class="main">

        <div class="topbar">
            <h2>Data Buku</h2>
        </div>

        <div class="content">

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="section-title">
                <h1>Daftar Buku</h1>
                <p>Perpustakaan Digital Graha Aksara</p>
            </div>

            @if($books->count() > 0)

                <div class="books">

                    @foreach($books as $book)
                    <div class="book-card">

                        <img src="{{ $book->cover ? asset('storage/' . $book->cover) : asset('storage/foto/cover/placeholder.jpg') }}" alt="{{ $book->judul }}">

                        <p>{{ $book->penulis }}</p>

                        <h3>{{ $book->judul }}</h3>

                    </div>
                    @endforeach

                </div>

            @else

                <div class="empty">
                    Tidak ada data buku.
                </div>

            @endif

        </div>

    </div>

</div>

</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Petugas</title>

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

.welcome-box {
    background: white;
    border-radius: 12px;
    padding: 30px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.12);
    margin-bottom: 30px;
}

.welcome-box h1 {
    font-size: 34px;
    color: #222;
    font-weight: 600;
    margin-bottom: 8px;
}

.welcome-box p {
    font-size: 16px;
    color: #666;
}

.cards {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 25px;
}

.card {
    background: white;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.12);
    transition: 0.2s;
}

.card:hover {
    transform: translateY(-5px);
}

.card p {
    font-size: 14px;
    color: #444;
    margin-bottom: 15px;
}

.card h2 {
    font-size: 40px;
    color: #222;
    font-weight: 600;
}

@media(max-width:900px) {
    .sidebar { width: 220px; }
    .cards { grid-template-columns: repeat(2, 1fr); }
}

@media(max-width:768px) {
    .container { flex-direction: column; }
    .sidebar { width: 100%; }
    .topbar { padding: 0 20px; }
    .content { padding: 25px 20px; }
    .cards { grid-template-columns: 1fr; }
    .welcome-box h1 { font-size: 26px; }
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
            <h2>Dashboard Petugas</h2>
        </div>

        <div class="content">

            <div class="welcome-box">
                <h1>Selamat datang dan bekerja, Petugas!</h1>
                <p>Perpustakaan Digital Graha Aksara</p>
            </div>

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

</body>
</html>
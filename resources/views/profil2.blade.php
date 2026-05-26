<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profil Saya</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

body{
    background:#E9EDF2;
}

/* ================= NAVBAR ================= */
header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 50px;
    background:white;
}

.logo{
    width:70px;
}

nav a{
    margin:0 18px;
    text-decoration:none;
    color:black;
    font-size:14px;
    font-weight:500;
}

/* ================= PROFILE DROPDOWN ================= */
.profile{
    position:relative;
}

.profile-top{
    display:flex;
    align-items:center;
    gap:10px;
    cursor:pointer;
}

.profile-top img{
    width:40px;
    height:40px;
    border-radius:50%;
    object-fit:cover;
}

/* DROPDOWN */
.dropdown{
    position:absolute;
    top:55px;
    right:0;
    background:white;
    width:170px;
    border-radius:10px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    padding:12px;
    display:none;
    z-index:100;
}

.dropdown a{
    display:block;
    text-decoration:none;
    color:black;
    font-size:14px;
    padding:10px 0;
}

.dropdown a:hover{
    color:gray;
}

/* ================= PROFILE HEADER ================= */
.profile-header{
    background:#CFCFCF;
    padding:50px 100px;
    display:flex;
    justify-content:flex-start;
    align-items:center;
    gap:120px;
    position:relative;
}

/* FOTO */
.profile-left{
    text-align:center;
    margin-left:40px;
}

.profile-left img{
    width:140px;
    height:140px;
    border-radius:50%;
    background:white;
    object-fit:cover;
}

.profile-left h2{
    margin-top:15px;
    font-size:32px;
    color:#222;
}

.profile-left p{
    font-size:16px;
    color:#444;
}

/* INFO */
.profile-info{
    width:55%;
}

.info-item{
    margin-bottom:22px;
}

.info-item h4{
    font-size:28px;
    margin-bottom:8px;
    color:#222;
}

.info-item p{
    font-size:24px;
    color:#444;
}

/* BUTTON EDIT */
.edit-btn{
    position:absolute;
    right:100px;
    top:210px;
    background:#8d8d8d;
    color:white;
    border:none;
    padding:12px 25px;
    border-radius:10px;
    cursor:pointer;
    font-size:16px;
}

/* ================= MENU ================= */
.profile-menu{
    background:white;
    margin:0 auto;
    width:95%;
    border-radius:10px;
    display:flex;
    justify-content:space-around;
    padding:18px;
    margin-top:-20px;
    position:relative;
}

.profile-menu a{
    text-decoration:none;
    color:black;
    font-size:22px;
    font-weight:500;
}

.profile-menu a:hover{
    color:gray;
}

/* ================= CONTENT ================= */
.content{
    padding:30px;
}

/* CARD BUKU */
.book-card{
    background:white;
    border-radius:5px;
    padding:15px;
    margin-bottom:30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 3px 10px rgba(0,0,0,0.15);
}

/* KIRI */
.book-left{
    display:flex;
    gap:20px;
    align-items:center;
}

.book-left img{
    width:60px;
    height:80px;
    object-fit:cover;
    border-radius:5px;
}

.book-info h3{
    font-size:18px;
    margin-bottom:6px;
    color:#222;
}

/* TENGAH */
.book-total{
    font-size:16px;
    font-weight:600;
    color:#222;
}

/* LINK STATUS */
.book-status-link{
    font-size:13px;
}

/* KANAN */
.book-action{
    display:flex;
    gap:10px;
    align-items:center;
}

.book-action button{
    border:none;
    background:#b5b5b5;
    color:white;
    padding:10px 20px;
    border-radius:3px;
    cursor:pointer;
    font-size:13px;
    font-family:'Segoe UI', sans-serif;
}

.book-action button:hover{
    background:#999;
}

/* ================= POPUP ================= */
.popup-edit{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100vh;
    background:rgba(0,0,0,0.5);
    display:none;
    justify-content:center;
    align-items:center;
    z-index:999;
}

.edit-card{
    width:500px;
    background:white;
    padding:35px;
    border-radius:15px;
    position:relative;
}

.close-btn{
    position:absolute;
    top:15px;
    right:20px;
    font-size:30px;
    cursor:pointer;
    color:#666;
}

.close-btn:hover{
    color:black;
}

.edit-card h2{
    text-align:center;
    margin-bottom:30px;
}

.edit-image{
    text-align:center;
    margin-bottom:30px;
}

.edit-image img{
    width:120px;
    height:120px;
    border-radius:50%;
    object-fit:cover;
    margin-bottom:15px;
    display:block;
    margin-left:auto;
    margin-right:auto;
}

.edit-image button{
    border:none;
    background:#8d8d8d;
    color:white;
    padding:10px 20px;
    border-radius:8px;
    cursor:pointer;
}

.edit-input{
    margin-bottom:20px;
}

.edit-input label{
    display:block;
    margin-bottom:8px;
    font-size:15px;
}

.edit-input input{
    width:100%;
    padding:12px;
    border:1px solid #ccc;
    border-radius:10px;
    outline:none;
}

.edit-button{
    display:flex;
    gap:15px;
    margin-top:25px;
}

.save-btn,
.cancel-btn{
    flex:1;
    padding:12px;
    border:none;
    border-radius:10px;
    cursor:pointer;
}

.save-btn{
    background:#8d8d8d;
    color:white;
}

.cancel-btn{
    background:#d9d9d9;
}
</style>
</head>

<body>

<!-- ================= NAVBAR ================= -->
<header>
    <img src="/aset/logo1.png" style="width:100px;">

    <nav>
        <a href="{{ route('dashboard') }}">Beranda</a>
        <a href="{{ url('/about') }}">Tentang Kami</a>
        <a href="{{ route('pinjam') }}">Koleksi Buku</a>
        <a href="#">Kontak</a>
    </nav>

    <div class="profile">

        <div class="profile-top" onclick="toggleMenu()">
            <img src="{{ asset('storage/foto/user.png') }}">
        </div>

        <div class="dropdown" id="dropdownMenu">
            <a href="{{ route('profil') }}">Profil</a>
            <a href="{{ url('/dashboard') }}">Dashboard</a>
            <a href="#">Pengaturan</a>
            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
            <form id="logout-form" action="{{ url('/logout') }}" method="POST" style="display:none;">
                @csrf
            </form>
        </div>

    </div>

</header>

<!-- ================= FLASH MESSAGE ================= -->

@if(session('success'))
    <div style="background:green; color:white; padding:10px; text-align:center; margin-bottom:10px;">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div style="background:red; color:white; padding:10px; text-align:center; margin-bottom:10px;">
        {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div style="background:red; color:white; padding:10px; text-align:center; margin-bottom:10px;">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<!-- ================= PROFILE HEADER ================= -->
<section class="profile-header">

    <div class="profile-left">
        <img src="{{ asset('storage/foto/user.png') }}">
        <h2>{{ Auth::user()->name }}</h2>
        <p>{{ Auth::user()->email }}</p>
    </div>

    <div class="profile-info">

        <div class="info-item">
            <h4>Email</h4>
            <p>{{ Auth::user()->email }}</p>
        </div>

        <div class="info-item">
            <h4>Nama</h4>
            <p>{{ Auth::user()->name }}</p>
        </div>

        <div class="info-item">
            <h4>Lokasi</h4>
            <p>{{ Auth::user()->lokasi ?? 'Belum diisi' }}</p>
        </div>

    </div>

    <button class="edit-btn" onclick="openEdit()">
        Edit Profil
    </button>

</section>

<!-- ================= MENU ================= -->
<div class="profile-menu">
    <a href="{{ route('profil') }}">Aktifitas Saya</a>
    <a href="{{ route('profil1') }}">Koleksi Saya</a>
    <a href="{{ route('profil2') }}">Notifikasi</a>
</div>

<!-- ================= CONTENT ================= -->
<section class="content">

    @forelse($peminjaman as $pinjam)

        {{-- Sembunyikan jika ditolak --}}
        @if($pinjam->status == 'ditolak')
            @continue
        @endif

        <div class="book-card">

            <!-- KIRI -->
            <div class="book-left">

                <img src="{{ $pinjam->cover ? asset('storage/' . $pinjam->cover) : asset('storage/foto/cover/placeholder.jpg') }}">

                <div class="book-info">
                    <h3>{{ $pinjam->judul }}</h3>
                    <div style="font-size:12px; color:#888; margin-top:4px;">
                        {{ \Carbon\Carbon::parse($pinjam->tanggal_pinjam)->format('d/m/Y') }} —
                        {{ \Carbon\Carbon::parse($pinjam->tanggal_kembali)->format('d/m/Y') }}
                    </div>
                </div>

            </div>

            <!-- TENGAH -->
            <div class="book-total">1 Buku</div>

            <!-- STATUS -->
            <div class="book-status-link">
                @if($pinjam->status == 'menunggu')
                    <span style="color:#ff9800;">⏳ Menunggu Konfirmasi</span>
                @elseif($pinjam->status == 'diterima')
                    <span style="color:#4caf50;">✅ Sedang Dipinjam</span>
                @elseif($pinjam->status == 'menunggu_kembali')
                    <span style="color:#ff9800;">⏳ Menunggu Konfirmasi Kembali</span>
                @elseif($pinjam->status == 'dikembalikan')
                    <span style="color:#9e9e9e;">📦 Sudah Dikembalikan</span>
                @endif
            </div>

            <!-- AKSI -->
            <div class="book-action">

                @if($pinjam->status == 'menunggu')

                    <button style="background:#ff9800; cursor:not-allowed;" disabled>
                        Menunggu
                    </button>

                @elseif($pinjam->status == 'diterima')

                    <form action="{{ route('peminjaman.kembalikan', $pinjam->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                            style="background:#4caf50;"
                            onclick="return confirm('Kembalikan buku ini?')">
                            Kembalikan
                        </button>
                    </form>

                @elseif($pinjam->status == 'menunggu_kembali')

                    <button style="background:#ff9800; cursor:not-allowed;" disabled>
                        Menunggu
                    </button>

                @elseif($pinjam->status == 'dikembalikan')

                    <button style="background:#2196f3; color:white;">
                        ⭐ Ulasan
                    </button>

                @endif

            </div>

        </div>

    @empty
        <p style="color:#888; font-size:16px; padding:20px 0;">
            Belum ada riwayat peminjaman.
        </p>
    @endforelse

</section>

<!-- ================= POPUP EDIT ================= -->
<div class="popup-edit" id="popupEdit">

    <div class="edit-card">

        <span class="close-btn" onclick="closeEdit()">&times;</span>

        <h2>Edit Profil</h2>

        <form action="/profil" method="POST">

            @csrf

            <div class="edit-image">
                <img src="{{ asset('storage/foto/user.png') }}">
                <button type="button">Ganti Foto</button>
            </div>

            <div class="edit-input">
                <label>Nama</label>
                <input type="text" name="name" value="{{ Auth::user()->name }}">
            </div>

            <div class="edit-input">
                <label>Email</label>
                <input type="email" name="email" value="{{ Auth::user()->email }}">
            </div>

            <div class="edit-input">
                <label>Lokasi</label>
                <input type="text" name="lokasi" value="{{ Auth::user()->lokasi }}">
            </div>

            <div class="edit-input">
                <label>Password Baru (kosongkan jika tidak ingin ganti)</label>
                <input type="password" name="password" placeholder="Masukkan password baru">
            </div>

            <div class="edit-button">
                <button type="submit" class="save-btn">Simpan</button>
                <button type="button" class="cancel-btn" onclick="closeEdit()">Batal</button>
            </div>

        </form>

    </div>

</div>

<!-- ================= SCRIPT ================= -->
<script>

function toggleMenu(){
    let menu = document.getElementById("dropdownMenu");
    menu.style.display = menu.style.display === "block" ? "none" : "block";
}

window.onclick = function(e){
    if(!e.target.closest('.profile')){
        let dropdown = document.getElementById("dropdownMenu");
        if(dropdown.style.display === "block"){
            dropdown.style.display = "none";
        }
    }
}

function openEdit(){
    document.getElementById("popupEdit").style.display = "flex";
}

function closeEdit(){
    document.getElementById("popupEdit").style.display = "none";
}

</script>

</body>
</html>
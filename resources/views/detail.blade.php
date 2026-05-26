<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Detail Buku</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:#F1F5F9;
    color:#222;
}

header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 60px;
    background:white;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

.logo{ width:100px; }

nav a{
    margin:0 15px;
    text-decoration:none;
    color:#222;
    font-size:14px;
    transition:0.3s;
}

nav a:hover{ color:gray; }

.profile{ position:relative; }

.profile-img{
    width:42px;
    height:42px;
    border-radius:50%;
    cursor:pointer;
    object-fit:cover;
}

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
    padding:8px 0;
}

.dropdown a:hover{ color:gray; }

.container{ padding:40px 70px; }

.back{
    display:flex;
    align-items:center;
    gap:8px;
    font-size:15px;
    color:#333;
    margin-bottom:45px;
    cursor:pointer;
}

.content{
    display:flex;
    gap:80px;
    align-items:flex-start;
}

.book-image img{
    width:280px;
    height:400px;
    object-fit:cover;
    border-radius:10px;
    box-shadow:0 5px 20px rgba(0,0,0,0.15);
}

.detail{
    max-width:700px;
    padding-top:10px;
}

.detail h1{ font-size:50px; margin-bottom:10px; }
.author{ color:#666; margin-bottom:35px; font-size:20px; }
.section-title{ font-weight:bold; margin-bottom:15px; margin-top:25px; font-size:24px; }
.synopsis{ color:#333; line-height:2; font-size:18px; }
.info{ margin-top:30px; }
.info p{ margin-bottom:14px; font-size:18px; }
.info span{ display:inline-block; width:150px; font-weight:600; }

.stok-badge{
    display:inline-block;
    padding:3px 12px;
    border-radius:20px;
    font-size:14px;
    font-weight:600;
}

.stok-ada{ background:#d1fae5; color:#065f46; }
.stok-habis{ background:#fee2e2; color:#991b1b; }

.button-area{
    width:100%;
    margin-top:50px;
    display:flex;
    justify-content:flex-end;
}

.btn{
    background:#8B8B8B;
    color:white;
    border:none;
    padding:15px 45px;
    border-radius:8px;
    cursor:pointer;
    font-size:15px;
    transition:0.3s;
}

.btn:hover{ background:#666; }
.btn:disabled{ background:#ccc; cursor:not-allowed; }

/* ================= POPUP ================= */
.popup{
    position:fixed;
    top:0; left:0;
    width:100%; height:100vh;
    background:rgba(0,0,0,0.5);
    display:none;
    justify-content:center;
    align-items:center;
    z-index:9999;
}

.popup-card{
    width:520px;
    background:#d3d3d3;
    padding:30px 40px;
    border-radius:10px;
    position:relative;
}

.close{ position:absolute; top:10px; left:15px; font-size:30px; cursor:pointer; }
.popup-logo{ width:80px; display:block; margin:auto; margin-bottom:20px; }
.popup-card h2{ text-align:center; font-size:30px; margin-bottom:25px; }

.popup-input{
    width:100%;
    padding:16px;
    border:none;
    border-radius:6px;
    margin-bottom:15px;
    text-align:center;
    font-size:15px;
    outline:none;
}

.info-pinjam{ margin-bottom:20px; }
.info-pinjam p{ font-size:14px; color:#333; margin-bottom:8px; }

.agree-box{ display:flex; align-items:flex-start; gap:12px; margin-bottom:20px; }
.agree-box input{ width:18px; height:18px; margin-top:4px; cursor:pointer; }
.agree-text h4{ font-size:15px; }
.agree-text p{ font-size:13px; color:#555; }

.popup-btn{ padding:12px 35px; border:none; border-radius:5px; cursor:pointer; background:#f0f0f0; }
.popup-btn:disabled{ background:#cfcfcf; cursor:not-allowed; }

/* RESPONSIVE */
@media(max-width:768px){
    header{ padding:15px 20px; }
    nav{ display:none; }
    .container{ padding:25px 20px; }
    .content{ flex-direction:column; gap:30px; }
    .book-image img{ width:100%; max-width:300px; height:auto; }
    .detail h1{ font-size:35px; }
    .author{ font-size:16px; }
    .section-title{ font-size:20px; }
    .synopsis{ font-size:16px; }
    .info p{ font-size:16px; }
    .button-area{ justify-content:center; }
    .popup-card{ width:90%; }
}
</style>
</head>

<body>

<!-- ================= NAVBAR ================= -->
<header>
  <img src="{{ asset('aset/logo1.png') }}" style="width:100px;">

  <nav>
    <a href="{{ route('dashboard') }}">Beranda</a>
    <a href="{{ url('/about') }}">Tentang Kami</a>
    <a href="{{ route('pinjam') }}">Koleksi Buku</a>
    <a href="#">Kontak</a>
  </nav>

  <div class="profile">
    <img src="{{ asset('storage/foto/user.png') }}" class="profile-img" onclick="toggleMenu()">

    <div class="dropdown" id="dropdownMenu">
      <a href="{{ route('profil') }}">Profil</a>
      <a href="#">Aktifitas</a>
      <a href="#">Notifikasi</a>
      <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
    </div>

    <form id="logout-form" action="{{ url('/logout') }}" method="POST" style="display:none;">
      @csrf
    </form>
  </div>
</header>

<!-- ================= CONTENT ================= -->
<div class="container">

    <div class="back" onclick="window.history.back()">← Kembali</div>

    <div class="content">

        <div class="book-image">
            @if(isset($book) && $book->cover)
                <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->judul }}">
            @else
                <img src="{{ asset('storage/foto/cover/placeholder.jpg') }}" alt="Cover tidak tersedia">
            @endif
        </div>

        <div class="detail">

            @if(isset($book))
                <h1>{{ $book->judul }}</h1>
                <p class="author">by {{ $book->penulis }}</p>

                <div>
                    <p class="section-title">Sinopsis</p>
                    <p class="synopsis">{{ $book->deskripsi ?? 'Tidak ada deskripsi untuk buku ini.' }}</p>
                </div>

                <div class="info">
                    <p class="section-title">Deskripsi Buku</p>
                    <p><span>Penerbit</span> : {{ $book->penerbit ?? '-' }}</p>
                    <p><span>Tahun Terbit</span> : {{ $book->tahun_terbit ?? '-' }}</p>
                    <p><span>ISBN</span> : {{ $book->isbn ?? '-' }}</p>
                    <p>
                        <span>Stok</span> :
                        @if($book->stok > 0)
                            <span class="stok-badge stok-ada">{{ $book->stok }} tersedia</span>
                        @else
                            <span class="stok-badge stok-habis">Stok habis</span>
                        @endif
                    </p>
                </div>
            @else
                <h1>Perahu Kertas</h1>
                <p class="author">by Dee Lestari</p>

                <div>
                    <p class="section-title">Sinopsis</p>
                    <p class="synopsis">
                        Dee Lestari dikenal dengan gaya bahasa yang mengalir,
                        puitis namun tetap ringan untuk dinikmati.
                        Buku ini sangat populer karena berhasil memotret
                        perasaan "galau" masa muda dengan sangat akurat,
                        sehingga banyak pembaca yang merasa terhubung
                        dengan ceritanya.
                    </p>
                </div>

                <div class="info">
                    <p class="section-title">Deskripsi Buku</p>
                    <p><span>Penerbit</span> : Bentang Pustaka</p>
                    <p><span>Tahun Terbit</span> : 2009</p>
                    <p><span>ISBN</span> : 979-1227-78-8</p>
                    <p><span>Halaman</span> : 444 halaman</p>
                </div>
            @endif

        </div>

    </div>

    <div class="button-area">
        @if(isset($book) && $book->stok > 0)
            <button class="btn" onclick="openPopup()">PINJAM</button>
        @else
            <button class="btn" disabled>STOK HABIS</button>
        @endif
    </div>

</div>

<!-- ================= POPUP ================= -->
<div class="popup" id="popupPinjam">
    <div class="popup-card">

        <span class="close" onclick="closePopup()">×</span>

        <img src="{{ asset('storage/foto/logo.png') }}" class="popup-logo">

        <h2>FORMULIR PEMINJAMAN</h2>

        <form action="{{ route('pinjam.buku') }}" method="POST">
            @csrf

            <input type="hidden"
                   name="book_id"
                   value="{{ $book->id ?? '' }}">

            <input type="text"
                   name="nama_peminjam"
                   placeholder="Nama Peminjam"
                   class="popup-input"
                   required>

            <input type="date"
                   name="tanggal_pinjam"
                   class="popup-input"
                   required>

            <input type="date"
                   name="tanggal_kembali"
                   class="popup-input"
                   required>

            <input type="text"
                   name="alamat"
                   placeholder="Alamat Peminjam"
                   class="popup-input"
                   required>

            <div class="info-pinjam">
                <p>> kondisi buku saat dikembalikan harus baik</p>
                <p>> kerusakan akan dikenakan denda</p>
                <p>> tanggung jawab peminjam penuh</p>
            </div>

            <div class="agree-box">
                <input type="checkbox" id="setuju" onchange="toggleButton()">
                <div class="agree-text">
                    <h4>Apakah anda setuju meminjam buku ini?</h4>
                    <p>Dengan mencentang ini anda setuju dengan aturan peminjaman</p>
                </div>
            </div>

            <div style="text-align:center;">
                <button type="submit" class="popup-btn" id="kirimBtn" disabled>Kirim</button>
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
    if(!e.target.matches('.profile-img')){
        let dropdown = document.getElementById("dropdownMenu");
        if(dropdown.style.display === "block"){
            dropdown.style.display = "none";
        }
    }
}

function openPopup(){
    document.getElementById("popupPinjam").style.display = "flex";
}

function closePopup(){
    document.getElementById("popupPinjam").style.display = "none";
}

function toggleButton(){
    let check = document.getElementById("setuju");
    let btn = document.getElementById("kirimBtn");
    btn.disabled = !check.checked;
}
</script>

</body>
</html>
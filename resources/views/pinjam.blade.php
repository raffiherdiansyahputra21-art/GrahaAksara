<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Koleksi Buku</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif;}
html{scroll-behavior:smooth;}
body{background:#F1F5F9;}

header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 60px;
    background:white;
}

.logo{width:100px;}

nav a{
    margin:0 15px;
    text-decoration:none;
    color:black;
    font-size:14px;
}

.profile{position:relative;}

.profile-img{
    width:40px;
    height:40px;
    border-radius:50%;
    cursor:pointer;
    object-fit:cover;
}

.dropdown{
    position:absolute;
    top:55px;
    right:0;
    background:white;
    width:160px;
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
    font-size:13px;
    padding:6px 0;
}

.dropdown a:hover{color:gray;}

.hero{
    padding:40px 60px;
}

.hero h1{
    margin-bottom:10px;
    font-size:35px;
}

.hero p{
    color:#666;
}

.search-box{
    margin-top:20px;
    display:flex;
}

.search-box input{
    flex:1;
    padding:12px;
    border:none;
    border-radius:6px 0 0 6px;
}

.search-box button{
    padding:12px 20px;
    border:none;
    background:#888;
    color:#fff;
    border-radius:0 6px 6px 0;
    cursor:pointer;
}

.book-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:25px;
    padding:20px 40px;
}

.card{
    background:white;
    padding:15px;
    border-radius:10px;
    width:290px;
    transition:0.3s;
    position:relative;
}

.card:hover{
    transform:translateY(-5px);
}

.card img{
    width:100%;
    height:390px;
    object-fit:cover;
    border-radius:6px;
}

.fav-icon{
    position:absolute;
    top:20px;
    right:20px;
    background:white;
    width:28px;
    height:28px;
    border-radius:50%;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:16px;
    cursor:pointer;
    box-shadow:0 2px 5px rgba(0,0,0,0.2);
}

.kategori{
    font-size:12px;
    color:gray;
    margin-top:10px;
}

.card h4{
    margin:10px 0;
    font-size:14px;
}

.btn-group{
    display:flex;
    justify-content:center;
    gap:10px;
    margin-top:15px;
}

.btn-group button{
    padding:7px 15px;
    border:none;
    background:#ddd;
    border-radius:5px;
    cursor:pointer;
}

.filter{
    text-align:center;
    margin:20px 0;
}

.filter button{
    margin:5px;
    padding:8px 20px;
    border:none;
    border-radius:8px;
    background:#ddd;
    cursor:pointer;
    transition:0.2s;
}

.filter-btn.active{
    background:#888;
    color:white;
}

.popup{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100vh;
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

.close{
    position:absolute;
    top:10px;
    left:15px;
    font-size:30px;
    cursor:pointer;
}

.popup-logo{
    width:80px;
    display:block;
    margin:auto;
    margin-bottom:20px;
}

.popup-card h2{
    text-align:center;
    font-size:30px;
    margin-bottom:25px;
}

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

.info-pinjam{
    margin-bottom:20px;
}

.info-pinjam p{
    font-size:14px;
    color:#333;
    margin-bottom:8px;
}

.agree-box{
    display:flex;
    align-items:flex-start;
    gap:12px;
    margin-bottom:20px;
}

.agree-box input{
    width:18px;
    height:18px;
    margin-top:4px;
    cursor:pointer;
}

.agree-text h4{font-size:15px;}
.agree-text p{font-size:13px;color:#555;}

.popup-btn{
    padding:12px 35px;
    border:none;
    border-radius:5px;
    cursor:pointer;
    background:#f0f0f0;
}

.popup-btn:disabled{
    background:#cfcfcf;
    cursor:not-allowed;
}

/* FOOTER */
.footer{
    background:#d3d3d3;
    padding:45px 55px 30px;
    margin-top:60px;
    border-top:6px solid #9a9a9a;
}

.footer-container{
    display:flex;
    justify-content:space-between;
    gap:50px;
    flex-wrap:wrap;
}

.footer-col{
    flex:1;
    min-width:220px;
}

.footer-logo{
    width:90px;
    margin-bottom:15px;
}

.footer-desc{
    font-size:15px;
    line-height:1.7;
    color:#222;
    max-width:250px;
}

.footer-title{
    font-size:18px;
    font-weight:700;
    margin-bottom:18px;
    color:#111;
}

.footer-links a{
    display:block;
    text-decoration:none;
    color:#222;
    margin-bottom:10px;
}

.footer-text{
    font-size:15px;
    color:#222;
    margin-bottom:10px;
    line-height:1.7;
}

.socials{
    display:flex;
    gap:14px;
    margin-top:15px;
}

.socials a{
    width:38px;
    height:38px;
    border-radius:50%;
    background:black;
    color:white;
    display:flex;
    align-items:center;
    justify-content:center;
    text-decoration:none;
    font-size:18px;
}

.operasional{
    line-height:2;
    font-size:15px;
    color:#222;
}
</style>
</head>

<body>

<header>
  <img src="/aset/logo1.png" class="logo">

  <nav>
    <a href="{{ route('dashboard') }}">Beranda</a>
    <a href="{{ url('/about') }}">Tentang Kami</a>
    <a href="{{ route('pinjam') }}">Koleksi Buku</a>
    <a href="#kontak">Kontak</a>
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

<div class="hero">
    <h1>Koleksi Buku</h1>
    <p>Temukan buku yang anda cari di perpustakaan kami</p>

    <div class="search-box">
        <input type="text" id="searchInput" placeholder="Cari buku di sini..." oninput="searchBuku()">
        <button onclick="searchBuku()">Cari</button>
    </div>
</div>

<h3 style="padding:0 40px;">Rekomendasi populer</h3>

<div class="filter">
    <button class="filter-btn active" onclick="filterBuku('semua', this)">Semua</button>
    <button class="filter-btn" onclick="filterBuku('Fiksi', this)">Fiksi</button>
    <button class="filter-btn" onclick="filterBuku('Non-Fiksi', this)">NON-Fiksi</button>
    <button class="filter-btn" onclick="filterBuku('Sejarah', this)">Sejarah</button>
    <button class="filter-btn" onclick="filterBuku('Agama', this)">Agama</button>
</div>

<div class="book-grid" id="bookGrid">

@foreach($books ?? [] as $book)

<div class="card"
     data-kategori="{{ $book->kategori }}"
     data-judul="{{ strtolower($book->judul) }}">

    <div class="fav-icon"
         id="fav-{{ $book->id }}"
         onclick="toggleFav(this, {{ $book->id }})"
         style="color: {{ in_array($book->id, $favoritIds ?? []) ? 'red' : 'black' }}">

         {{ in_array($book->id, $favoritIds ?? []) ? '♥' : '♡' }}

    </div>

    <img src="{{ $book->cover ? asset('storage/' . $book->cover) : asset('storage/foto/cover/placeholder.jpg') }}">

    <p class="kategori">{{ $book->penulis }}</p>

    <h4>{{ $book->judul }}</h4>

    <div class="btn-group">
        <button onclick="openPopup({{ $book->id }})">Pinjam</button>

        <button onclick="window.location.href='{{ route('detail', ['id' => $book->id]) }}'">
            Detail
        </button>
    </div>
</div>

@endforeach

</div>

<!-- POPUP PEMINJAMAN -->

<div class="popup" id="popupPinjam">

    <div class="popup-card">

        <span class="close" onclick="closePopup()">×</span>

        <!-- LOGO DIPERBAIKI -->
        <img src="{{ asset('aset/logo1.png') }}" class="popup-logo">

        <h2>FORMULIR PEMINJAMAN</h2>

        <form action="{{ route('pinjam.buku') }}" method="POST">

            @csrf

            <input type="hidden" name="book_id" id="book_id">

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
                   placeholder="Alamat peminjam"
                   class="popup-input"
                   required>

            <div class="info-pinjam">
                <p>&gt; kondisi buku saat dikembalikan harus baik</p>
                <p>&gt; kerusakan akan dikenakan denda</p>
                <p>&gt; tanggung jawab peminjam penuh</p>
            </div>

            <div class="agree-box">

                <input type="checkbox"
                       id="setuju"
                       onchange="toggleButton()">

                <div class="agree-text">
                    <h4>Apakah anda setuju meminjam buku ini?</h4>
                    <p>Dengan mencentang ini anda setuju dengan aturan peminjaman</p>
                </div>

            </div>

            <div style="text-align:center;">

                <button type="submit"
                        class="popup-btn"
                        id="kirimBtn"
                        disabled>
                    Kirim
                </button>

            </div>

        </form>

    </div>

</div>

<footer class="footer" id="kontak">

    <div class="footer-container">

        <div class="footer-col">
            <img src="/aset/logo1.png" class="footer-logo">

            <p class="footer-desc">
                <b>Graha Aksara:</b> Rumah digital literasi & pengetahuan.
                Jelajahi ribuan koleksi kapan saja
            </p>
        </div>

        <div class="footer-col">
            <h3 class="footer-title">MENU NAVIGASI</h3>

            <div class="footer-links">
                <a href="{{ route('dashboard') }}">Beranda</a>
                <a href="{{ url('/about') }}">Tentang kami</a>
                <a href="{{ route('pinjam') }}">Koleksi Buku</a>
                <a href="#kontak">Kontak</a>
            </div>
        </div>

        <div class="footer-col">
            <h3 class="footer-title">KONTAK KAMI</h3>

            <p class="footer-text">Email: support@grahaaksara.id</p>
            <p class="footer-text">WhatsApp: +62 858-1950-6528</p>

            <div class="socials">
                <a href="#">📷</a>
                <a href="#">📘</a>
                <a href="#">🐦</a>
            </div>
        </div>

        <div class="footer-col">
            <h3 class="footer-title">OPERASIONAL <br> JAM OPERASI LAYANAN</h3>

            <div class="operasional">
                SENIN-KAMIS : 07.00-15.00 <br>
                JUMAT : 07.00-12.00 <br>
                SABTU-MINGGU : LIBUR
            </div>
        </div>

    </div>

</footer>

<script>

const favoritRoute = "{{ route('favorit.toggle') }}";
const csrfToken = "{{ csrf_token() }}";

function toggleMenu(){

    let menu = document.getElementById("dropdownMenu");

    menu.style.display =
        menu.style.display === "block"
        ? "none"
        : "block";
}

window.onclick = function(e){

    if(!e.target.matches('.profile-img')){

        let dropdown = document.getElementById("dropdownMenu");

        if(dropdown.style.display === "block"){
            dropdown.style.display = "none";
        }
    }
}

function filterBuku(kategori, btn){

    document.querySelectorAll('.filter-btn')
    .forEach(b => b.classList.remove('active'));

    btn.classList.add('active');

    document.getElementById('searchInput').value = '';

    document.querySelectorAll('.card').forEach(card => {

        if(kategori === 'semua'){

            card.style.display = 'block';

        }else{

            const kat = card.getAttribute('data-kategori') || '';

            card.style.display =
                kat.toLowerCase() === kategori.toLowerCase()
                ? 'block'
                : 'none';
        }
    });
}

function searchBuku(){

    const keyword =
        document.getElementById('searchInput')
        .value
        .toLowerCase();

    document.querySelectorAll('.filter-btn')
    .forEach(b => b.classList.remove('active'));

    document.querySelectorAll('.filter-btn')[0]
    .classList.add('active');

    document.querySelectorAll('.card').forEach(card => {

        const judul =
            card.getAttribute('data-judul') || '';

        card.style.display =
            judul.includes(keyword)
            ? 'block'
            : 'none';
    });
}

function toggleFav(el, bookId){

    fetch(favoritRoute, {

        method: 'POST',

        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },

        body: JSON.stringify({
            book_id: bookId
        })

    })

    .then(res => res.json())

    .then(data => {

        if(data.status === 'added'){

            el.innerHTML = '♥';
            el.style.color = 'red';

        }else{

            el.innerHTML = '♡';
            el.style.color = 'black';
        }
    });
}

function openPopup(id){

    document.getElementById("popupPinjam").style.display = "flex";

    document.getElementById("book_id").value = id;
}

function closePopup(){

    document.getElementById("popupPinjam").style.display = "none";
}

function toggleButton(){

    document.getElementById("kirimBtn").disabled =
        !document.getElementById("setuju").checked;
}

</script>

</body>
</html>
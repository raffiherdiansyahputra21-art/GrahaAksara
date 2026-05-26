<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Koleksi Saya</title>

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

header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 50px;
    background:white;
}

.logo{ width:70px; }

nav a{
    margin:0 18px;
    text-decoration:none;
    color:black;
    font-size:14px;
    font-weight:500;
}

.profile{ position:relative; }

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

.dropdown a:hover{ color:gray; }

.profile-header{
    background:#CFCFCF;
    padding:50px 100px;
    display:flex;
    justify-content:flex-start;
    align-items:center;
    gap:120px;
    position:relative;
}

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

.profile-info{ width:55%; }

.info-item{ margin-bottom:22px; }
.info-item h4{ font-size:28px; margin-bottom:8px; color:#222; }
.info-item p{ font-size:24px; color:#444; }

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

.profile-menu a:hover{ color:gray; }

.content{ padding:30px; }
.content h2{ font-size:35px; margin-bottom:30px; }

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

.book-left{
    display:flex;
    gap:20px;
    align-items:center;
}

.book-left img{
    width:80px;
    height:110px;
    object-fit:cover;
    border-radius:5px;
}

.book-info h3{ font-size:28px; margin-bottom:10px; }
.book-detail{ display:flex; gap:20px; margin-bottom:10px; color:#444; font-size:14px; }
.book-status{ font-size:14px; color:#444; }
.book-total{ font-size:30px; font-weight:600; }

.book-action{ display:flex; gap:15px; }
.book-action button{
    border:none;
    background:#b5b5b5;
    color:white;
    padding:10px 20px;
    border-radius:3px;
    cursor:pointer;
    font-size:13px;
}
.book-action button:hover{ background:#999; }

.fav-section{ padding:30px; }
.fav-section h2{ font-size:35px; margin-bottom:30px; }

.fav-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:20px;
}

.fav-card{
    background:white;
    border-radius:10px;
    padding:15px;
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
    position:relative;
    transition:0.3s;
}

.fav-card:hover{ transform:translateY(-4px); }

.fav-card img{
    width:100%;
    height:390px;
    object-fit:cover;
    border-radius:6px;
}

.fav-card .kat{
    font-size:12px;
    color:gray;
    margin-top:10px;
}

.fav-card h4{
    font-size:14px;
    margin:8px 0;
}

.fav-remove{
    position:absolute;
    top:12px;
    right:12px;
    background:white;
    border:none;
    width:28px;
    height:28px;
    border-radius:50%;
    font-size:16px;
    cursor:pointer;
    box-shadow:0 2px 5px rgba(0,0,0,0.2);
    color:red;
}

.fav-btn-group{
    display:flex;
    gap:10px;
    margin-top:10px;
    justify-content:center;
}

.fav-btn-group button{
    padding:6px 14px;
    border:none;
    background:#ddd;
    border-radius:5px;
    cursor:pointer;
    font-size:13px;
}

.empty-fav{
    color:#888;
    font-size:16px;
    padding:20px 0;
}

.popup-edit{
    position:fixed;
    top:0; left:0;
    width:100%; height:100vh;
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

.close-btn:hover{ color:black; }
.edit-card h2{ text-align:center; margin-bottom:30px; }

.edit-image{ text-align:center; margin-bottom:30px; }
.edit-image img{
    width:120px; height:120px;
    border-radius:50%;
    object-fit:cover;
    margin-bottom:15px;
}

.edit-image button{
    border:none;
    background:#8d8d8d;
    color:white;
    padding:10px 20px;
    border-radius:8px;
    cursor:pointer;
}

.edit-input{ margin-bottom:20px; }
.edit-input label{ display:block; margin-bottom:8px; font-size:15px; }
.edit-input input{
    width:100%;
    padding:12px;
    border:1px solid #ccc;
    border-radius:10px;
    outline:none;
}

.edit-button{ display:flex; gap:15px; margin-top:25px; }

.save-btn, .cancel-btn{
    flex:1;
    padding:12px;
    border:none;
    border-radius:10px;
    cursor:pointer;
}

.save-btn{ background:#8d8d8d; color:white; }
.cancel-btn{ background:#d9d9d9; }
</style>
</head>

<body>

<!-- NAVBAR -->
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
            <a href="">Dashboard</a>
            <a href="#">Pengaturan</a>
            <a href="#">Logout</a>
        </div>
    </div>
</header>

<!-- PROFILE HEADER -->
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
    <button class="edit-btn" onclick="openEdit()">Edit Profil</button>
</section>

<!-- MENU -->
<div class="profile-menu">
    <a href="profil">Aktifitas Saya</a>
    <a href="profil1">Koleksi Saya</a>
    <a href="profil2">Notifikasi</a>
</div>

<!-- FAVORIT -->
<div class="fav-section">
    <h2>Buku Favorit</h2>

    <div class="fav-grid">
        @forelse($favorit as $buku)
        <div class="fav-card" id="fav-card-{{ $buku->id }}">

            <button class="fav-remove" onclick="hapusFavorit(this, {{ $buku->id }})">♥</button>

            <img src="{{ $buku->cover ? asset('storage/' . $buku->cover) : asset('storage/foto/cover/placeholder.jpg') }}">

            <p class="kat">{{ $buku->penulis }}</p>

            <h4>{{ $buku->judul }}</h4>

            <div class="fav-btn-group">
                <button onclick="window.location.href='{{ route('detail', ['id' => $buku->id]) }}'">Detail</button>
            </div>

        </div>
        @empty
        <p class="empty-fav">Belum ada buku favorit.</p>
        @endforelse
    </div>
</div>

<script>
const favoritRoute = "{{ route('favorit.toggle') }}";
const csrfToken    = "{{ csrf_token() }}";

function toggleMenu(){
    let menu = document.getElementById("dropdownMenu");
    menu.style.display = menu.style.display === "block" ? "none" : "block";
}

window.onclick = function(e){
    if(!e.target.matches('.profile-top img')){
        let dropdown = document.getElementById("dropdownMenu");
        if(dropdown && dropdown.style.display === "block"){
            dropdown.style.display = "none";
        }
    }
}

function hapusFavorit(el, bookId){
    fetch(favoritRoute, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({ book_id: bookId })
    })
    .then(res => res.json())
    .then(data => {
        if(data.status === 'removed'){
            // Hapus card dari tampilan
            document.getElementById('fav-card-' + bookId).remove();
        }
    });
}
</script>

</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tentang - Graha Aksara</title>
<link rel="stylesheet" href="/css/about.css">

</head>
<style>
  html{
    scroll-behavior:smooth;
}

/* ================= FOOTER ================= */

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

@media(max-width:768px){

    .footer{
        padding:35px 25px;
    }

    .footer-container{
        flex-direction:column;
        gap:35px;
    }

}
</style>

<body>

<!-- ================= NAVBAR ================= -->
<header>

  <img src="/aset/logo1.png" style="width:100px;">

  <nav>
    <a href="{{ route('dashboard') }}">Beranda</a>
    <a href="{{ url('/about') }}">Tentang Kami</a>
    <a href="{{ route('pinjam') }}">Koleksi Buku</a>
    <a href="#kontak">Kontak</a>
  </nav>

  <div class="profile">

    <img src="{{ asset('storage/foto/user.png') }}"
         class="profile-img"
         onclick="toggleMenu()">

    <div class="dropdown" id="dropdownMenu">

      <a href="{{ route('profil') }}">Profil</a>

      <a href="#">Aktifitas</a>

      <a href="#">Notifikasi</a>

      <a href="#"
         onclick="event.preventDefault();
         document.getElementById('logout-form').submit();">

         Logout

      </a>

    </div>

    <form id="logout-form"
          action="{{ url('/logout') }}"
          method="POST"
          style="display:none;">

      @csrf

    </form>

  </div>

</header>

<div class="container">

  <!-- ================= HERO ================= -->
  <section class="hero">

    <div class="hero-text">

      <h1>
        Tentang <br>
        <span>Graha Aksara</span>
      </h1>

      <div class="badge">
        Rumah digital untuk tulisan dan pengetahuan
      </div>

      <p>
        Graha Aksara adalah solusi perpustakaan digital modern
        dengan akses mudah dan cepat untuk semua kalangan.
      </p>

      <a href="#" class="btn">
        Jelajahi Koleksi
      </a>

    </div>

    <img src="/aset/bacabuku.png">

  </section>

  <!-- ================= STORY ================= -->
  <section class="story">

    <div class="story-text">

      <h2>Cerita Kami</h2>

      <p>
        Graha Aksara dibuat sebagai bagian dari tugas sekolah
        untuk mengembangkan kemampuan dalam bidang desain
        dan pengembangan website.
      </p>

      <p>
        Melalui proyek ini, kami belajar menyusun tampilan
        yang menarik, informatif, dan mudah digunakan oleh pengguna.
      </p>

    </div>

    <img src="/aset/bukuu.png">

  </section>

  <!-- ================= VISI MISI ================= -->
  <section class="visi-misi">

    <!-- VISI -->
    <div class="card visi">

      <h2>Visi</h2>

      <p>
        Menjadi platform perpustakaan digital terpercaya
        yang mendukung budaya literasi di Indonesia.
      </p>

    </div>

    <!-- MISI -->
    <div class="card misi">

      <h2>Misi Kami</h2>

      <div class="misi-list">

        <div class="misi-item">
          <img src="/aset/4.png">
          <p>Menyediakan koleksi buku digital yang lengkap</p>
        </div>

        <div class="misi-item">
          <img src="/aset/5.png">
          <p>Memberikan akses mudah dan cepat ke pengetahuan</p>
        </div>

        <div class="misi-item">
          <img src="/aset/6.png">
          <p>Mendukung pembelajaran sepanjang hayat</p>
        </div>

        <div class="misi-item">
          <img src="/aset/7.png">
          <p>Membangun komunitas pembaca yang aktif</p>
        </div>

      </div>

    </div>

  </section>

  <!-- ================= NILAI ================= -->
  <section class="section">

    <h2>Nilai-Nilai Kami</h2>

    <h3>
      Nilai ini menjadi pedoman kami dalam memberikan layanan terbaik
    </h3>

    <div class="values">

      <div class="value-card">
        <img src="/aset/4.png">
        <h1>Akses Terbuka</h1>
        <p>Ilmu untuk semua tanpa batas.</p>
      </div>

      <div class="value-card">
        <img src="/aset/5.png">
        <h1>Kemudahan</h1>
        <p>Akses cepat, praktis, dan ramah pengguna.</p>
      </div>

      <div class="value-card">
        <img src="/aset/8.png">
        <h1>Kualitas</h1>
        <p>Konten terkurasi, akurat, dan terpercaya.</p>
      </div>

      <div class="value-card">
        <img src="/aset/9.png">
        <h1>Kolaborasi</h1>
        <p>Bersama membangun budaya literasi yang lebih kuat.</p>
      </div>

    </div>

  </section>

</div>

<!-- ================= FOOTER ================= -->
<footer class="footer" id="kontak">

    <div class="footer-container">

        <!-- KOLOM 1 -->
        <div class="footer-col">

            <img src="/aset/logo1.png" class="footer-logo">

            <p class="footer-desc">
                <b>Graha Aksara:</b>
                Rumah digital literasi & pengetahuan.
                Jelajahi ribuan koleksi kapan saja.
            </p>

        </div>

        <!-- KOLOM 2 -->
        <div class="footer-col">

            <h3 class="footer-title">MENU NAVIGASI</h3>

            <div class="footer-links">

                <a href="{{ route('dashboard') }}">Beranda</a>

                <a href="{{ url('/about') }}">Tentang kami</a>

                <a href="{{ route('pinjam') }}">Koleksi Buku</a>

                <a href="#kontak">Kontak</a>

            </div>

        </div>

        <!-- KOLOM 3 -->
        <div class="footer-col">

            <h3 class="footer-title">KONTAK KAMI</h3>

            <p class="footer-text">
                Email: support@grahaaksara.id
            </p>

            <p class="footer-text">
                WhatsApp: +62 858-1950-6528
            </p>

            <div class="socials">

                <a href="#">📷</a>

                <a href="#">📘</a>

                <a href="#">🐦</a>

            </div>

        </div>

        <!-- KOLOM 4 -->
        <div class="footer-col">

            <h3 class="footer-title">
                OPERASIONAL <br>
                JAM OPERASI LAYANAN
            </h3>

            <div class="operasional">
                SENIN-KAMIS : 07.00-15.00 <br>
                JUMAT : 07.00-12.00 <br>
                SABTU-MINGGU : LIBUR
            </div>

        </div>

    </div>

</footer>

<!-- ================= SCRIPT ================= -->
<script>

function toggleMenu() {

  let menu =
  document.getElementById("dropdownMenu");

  menu.style.display =
  menu.style.display === "block"
  ? "none"
  : "block";
}

window.onclick = function(e){

  if(!e.target.matches('.profile-img')){

    let dropdown =
    document.getElementById("dropdownMenu");

    if(dropdown.style.display === "block"){
      dropdown.style.display = "none";
    }
  }
}

</script>

</body>
</html>
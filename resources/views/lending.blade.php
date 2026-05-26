<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Graha Aksara</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:'Inter',sans-serif;
}

html{
  scroll-behavior:smooth;
}

body{
  background:#F1F5F9;
}

/* ================= NAVBAR ================= */

header{
  display:flex;
  justify-content:space-between;
  align-items:center;
  padding:15px 60px;
  background:white;
}

header img{
  width:100px;
}

nav a{
  margin:0 15px;
  text-decoration:none;
  color:black;
  font-size:14px;
  font-weight:500;
}

.auth-buttons{
  display:flex;
  gap:12px;
  align-items:center;
}

.auth-buttons button{
  padding:9px 22px;
  border-radius:8px;
  font-size:14px;
  cursor:pointer;
  transition:0.3s;
}

.daftar{
  background:transparent;
  border:1px solid #888;
}

.daftar a{
  text-decoration:none;
  color:#666;
  font-weight:500;
}

.login{
  background:#888;
  border:none;
}

.login a{
  text-decoration:none;
  color:white;
  font-weight:500;
}

.daftar:hover{
  background:#f1f1f1;
}

.login:hover{
  background:#666;
}

/* ================= HERO ================= */

.hero{
  display:flex;
  align-items:center;
  justify-content:space-between;
  padding:60px;
  background:#dcdcdc;
}

.hero h1{
  font-size:35px;
  margin-bottom:15px;
  margin-left:100px;
  max-width:550px;
}

.hero p{
  color:#555;
  font-size:16px;
  line-height:1.6;
  margin-left:85px;
  max-width:500px;
}

.hero img{
  width:350px;
  margin-right:100px;
}

/* ================= INFO ================= */

.info{
  background:#898989;
  padding:30px;
  border-radius:10px;
  max-width:1100px;
  margin:auto;
  text-align:center;
}

.info h3{
  color:white;
  font-size:28px;
  margin-bottom:10px;
}

.info p{
  color:white;
  font-size:16px;
}

/* ================= POPULAR ================= */

.popular{
  display:flex;
  justify-content:space-between;
  padding:60px;
}

.popular-left h2{
  font-size:35px;
  margin-bottom:10px;
  margin-left:90px;
  max-width:300px;
}

.popular-left p{
  font-size:14px;
  margin-bottom:20px;
  margin-left:90px;
  max-width:200px;
}

.popular-left button{
  padding:10px 20px;
  border-radius:20px;
  border:none;
  background:gray;
  color:white;
  cursor:pointer;
  transition:0.3s;
  margin-left:90px;
}

.popular-left button:hover{
  background:#555;
}

.popular-right{
  display:flex;
  gap:20px;
}

.card{
  width:140px;
  background:white;
  border-radius:10px;
  padding:10px;
  transition:0.3s;
  margin:20px;
}

.card:hover{
  transform:translateY(-5px);
}

.card img{
  width:100%;
  height:200px;
  object-fit:cover;
  border-radius:6px;
}

.card h4{
  font-size:13px;
  margin-top:8px;
}

.card p{
  font-size:11px;
  color:#555;
}

/* ================= WHY ================= */

.why{
  padding:60px;
  text-align:center;
}

.why h3{
  font-size:26px;
  margin-bottom:40px;
}

.why-list{
  display:flex;
  justify-content:center;
  gap:20px;
}

.why-card{
  background:white;
  padding:25px;
  border-radius:10px;
  width:280px;
  transition:0.3s;
}

.why-card:hover{
  transform:translateY(-5px);
}

.why-card img{
  width:50px;
  margin-bottom:10px;
}

.why-card h4{
  margin-bottom:10px;
}

.why-card p{
  font-size:14px;
  color:#555;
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
    transition:0.2s;
}

.footer-links a:hover{
    color:#555;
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
    transition:0.2s;
}

.socials a:hover{
    background:#555;
}

.operasional{
    line-height:2;
    font-size:15px;
    color:#222;
}

/* ================= RESPONSIVE ================= */

@media(max-width:768px){

  header{
    flex-direction:column;
    gap:20px;
    padding:20px;
  }

  .hero{
    flex-direction:column;
    text-align:center;
    padding:40px 20px;
  }

  .hero h1,
  .hero p{
    margin-left:0;
  }

  .hero img{
    margin-right:0;
    margin-top:20px;
    width:250px;
  }

  .popular{
    flex-direction:column;
    gap:30px;
    padding:40px 20px;
  }

  .popular-left h2,
  .popular-left p,
  .popular-left button{
    margin-left:0;
  }

  .popular-right{
    flex-wrap:wrap;
    justify-content:center;
  }

  .why-list{
    flex-direction:column;
    align-items:center;
  }

  .footer{
      padding:35px 25px;
  }

  .footer-container{
      flex-direction:column;
      gap:35px;
  }

}

</style>

</head>
<body>

<!-- NAVBAR -->
<header>

  <img src="/aset/logo1.png">

  <nav>
    <a href="{{ route('dashboard') }}">Beranda</a>
    <a href="/about">Tentang Kami</a>
    <a href="{{ route('pinjam') }}">Koleksi Buku</a>
    <a href="#kontak">Kontak</a>
  </nav>

  <div class="auth-buttons">

    <button class="daftar">
      <a href="/daftar">Register</a>
    </button>

    <button class="login">
      <a href="/login">Login</a>
    </button>

  </div>

</header>

<!-- HERO -->
<section class="hero">

  <div class="hero-text">

    <h1>
      Perpustakaan Digital Akses Mudah & Cepat
    </h1>

    <p>
      Di era digital saat ini, mendapatkan informasi tidak lagi terbatas oleh ruang dan waktu.
      Perpustakaan digital hadir sebagai solusi modern yang memungkinkan siapa saja mengakses
      berbagai sumber pengetahuan dengan cepat dan praktis.
    </p>

  </div>

  <img src="/aset/buku1.png">

</section>

<!-- INFO -->
<section class="info">

  <h3>Apa Itu Graha Aksara?</h3>

  <p>
    Graha berarti rumah atau gedung, sedangkan aksara adalah huruf/tulisan.
    Maknanya adalah "Rumah bagi tulisan dan pengetahuan"
  </p>

</section>

<!-- POPULAR -->
<section class="popular">

  <div class="popular-left">

    <h2>Buku paling populer</h2>

    <p>Buku yang paling banyak dipinjam</p>

    <button>Lihat semua buku</button>

  </div>

  <div class="popular-right">

    @foreach($popularBooks as $book)

    <div class="card">

      <img src="@if(strpos($book->cover, '/storage/') === 0){{ $book->cover }}@else/storage/{{ ltrim($book->cover, '/') }}@endif">

      <h4>{{ $book->judul }}</h4>

      <p>{{ $book->penulis }}</p>

    </div>

    @endforeach

  </div>

</section>

<!-- WHY -->
<section class="why">

  <h3>MENGAPA MEMILIH GRAHA AKSARA?</h3>

  <div class="why-list">

    @foreach($whyFeatures as $feature)

    <div class="why-card">

      <img src="{{ $feature->image }}">

      <h4>{{ $feature->title }}</h4>

      <p>{{ $feature->description }}</p>

    </div>

    @endforeach

  </div>

</section>

<!-- FOOTER -->
<footer class="footer" id="kontak">

    <div class="footer-container">

        <!-- KOLOM 1 -->
        <div class="footer-col">

            <img src="/aset/logo1.png" class="footer-logo">

            <p class="footer-desc">
                <b>Graha Aksara:</b>
                Rumah digital literasi & pengetahuan.
                Jelajahi ribuan koleksi kapan saja
            </p>

        </div>

        <!-- KOLOM 2 -->
        <div class="footer-col">

            <h3 class="footer-title">MENU NAVIGASI</h3>

            <div class="footer-links">

                <a href="{{ route('dashboard') }}">Beranda</a>

                <a href="/about">Tentang kami</a>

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

</body>
</html>
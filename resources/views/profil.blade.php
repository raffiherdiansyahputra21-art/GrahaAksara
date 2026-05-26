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

nav a{
    margin:0 18px;
    text-decoration:none;
    color:black;
    font-size:14px;
    font-weight:500;
}

/* ================= PROFILE DROPDOWN ================= */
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

.info-item h4{
    font-size:28px;
    margin-bottom:8px;
    color:#222;
}

.info-item p{
    font-size:24px;
    color:#444;
}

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

.profile-menu a:hover{ color:gray; }

/* ================= CONTENT ================= */
.content{ padding:30px; }

.content h2{
    font-size:35px;
    margin-bottom:30px;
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

.book-info h3{
    font-size:28px;
    margin-bottom:10px;
}

.book-detail{
    display:flex;
    gap:20px;
    margin-bottom:10px;
    color:#444;
    font-size:14px;
}

.book-status{
    font-size:14px;
    font-weight:600;
}

.status-menunggu     { color:#ff9800; }
.status-diterima     { color:#2196f3; }
.status-ditolak      { color:#f44336; }
.status-dipinjam     { color:#4caf50; }
.status-dikembalikan { color:#9e9e9e; }

.book-total{
    font-size:30px;
    font-weight:600;
}

.book-action{
    display:flex;
    gap:15px;
    align-items:center;
}

.book-action button,
.book-action .btn-aksi{
    border:none;
    background:#b5b5b5;
    color:white;
    padding:10px 20px;
    border-radius:3px;
    cursor:pointer;
    font-size:13px;
    font-family:'Segoe UI', sans-serif;
    text-decoration:none;
    display:inline-block;
}

.book-action button:hover{ background:#999; }

/* ================= POPUP EDIT PROFIL ================= */
.popup-edit{
    position:fixed;
    top:0; left:0;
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

.close-btn:hover{ color:black; }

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

.save-btn, .cancel-btn{
    flex:1;
    padding:12px;
    border:none;
    border-radius:10px;
    cursor:pointer;
    font-size:14px;
    font-family:'Segoe UI', sans-serif;
}

.save-btn{ background:#8d8d8d; color:white; }
.cancel-btn{ background:#d9d9d9; }

/* ================= POPUP ULASAN ================= */
.popup-ulasan{
    position:fixed;
    top:0; left:0;
    width:100%;
    height:100vh;
    background:rgba(0,0,0,0.5);
    display:none;
    justify-content:center;
    align-items:center;
    z-index:999;
}

.ulasan-card{
    width:520px;
    background:white;
    padding:35px;
    border-radius:15px;
    position:relative;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

.ulasan-card .close-btn{
    position:absolute;
    top:15px; right:20px;
    font-size:30px;
    cursor:pointer;
    color:#666;
}

.ulasan-card .close-btn:hover{ color:black; }

.ulasan-card h2{
    text-align:center;
    margin-bottom:8px;
    font-size:20px;
    color:#222;
}

.ulasan-card .ulasan-subtitle{
    text-align:center;
    font-size:13px;
    color:#888;
    margin-bottom:25px;
}

.star-rating{
    display:flex;
    justify-content:center;
    gap:8px;
    margin-bottom:20px;
    flex-direction:row-reverse;
}

.star-rating input{ display:none; }

.star-rating label{
    font-size:32px;
    color:#ccc;
    cursor:pointer;
    transition:color 0.2s;
}

.star-rating input:checked ~ label,
.star-rating label:hover,
.star-rating label:hover ~ label{ color:#f5a623; }

.ulasan-textarea{
    width:100%;
    height:120px;
    padding:14px;
    border:1px solid #ddd;
    border-radius:10px;
    resize:none;
    font-size:14px;
    font-family:'Segoe UI', sans-serif;
    outline:none;
    transition:border 0.2s;
    color:#333;
}

.ulasan-textarea:focus{ border-color:#8d8d8d; }

.ulasan-char{
    text-align:right;
    font-size:12px;
    color:#aaa;
    margin-top:5px;
    margin-bottom:20px;
}

.ulasan-actions{ display:flex; gap:12px; }

.ulasan-actions .btn-kirim{
    flex:1;
    padding:12px;
    background:#8d8d8d;
    color:white;
    border:none;
    border-radius:10px;
    cursor:pointer;
    font-size:14px;
    font-family:'Segoe UI', sans-serif;
    transition:background 0.2s;
}

.ulasan-actions .btn-kirim:hover{ background:#6f6f6f; }

.ulasan-actions .btn-batal{
    flex:1;
    padding:12px;
    background:#d9d9d9;
    border:none;
    border-radius:10px;
    cursor:pointer;
    font-size:14px;
    font-family:'Segoe UI', sans-serif;
    transition:background 0.2s;
}

.ulasan-actions .btn-batal:hover{ background:#c5c5c5; }

.btn-sudah-ulasan{
    border:none;
    background:#e0e0e0 !important;
    color:#888 !important;
    padding:10px 20px;
    border-radius:3px;
    cursor:default !important;
    font-size:13px;
}

/* ================= DATA CETAK (tersembunyi di layar) ================= */
.print-receipt { display:none; }

/* ================= IFRAME PRINT ================= */
#print-frame {
    display:none;
    position:fixed;
    top:-9999px;
    left:-9999px;
    width:0;
    height:0;
    border:none;
}

/* ================= SEMBUNYIKAN HALAMAN SAAT PRINT ================= */
@media print {
    body > *:not(#print-frame) { display:none !important; }
    #print-frame {
        display:block !important;
        position:fixed !important;
        top:0 !important; left:0 !important;
        width:100vw !important;
        height:100vh !important;
    }
}
</style>
</head>

<body>

{{-- IFRAME untuk cetak (tidak terlihat user) --}}
<iframe id="print-frame" name="print-frame"></iframe>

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

<!-- ================= NOTIFIKASI ================= -->
@if(session('success'))
<div style="background:green;color:white;padding:10px;text-align:center;margin-bottom:10px;">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div style="background:red;color:white;padding:10px;text-align:center;margin-bottom:10px;">
    {{ session('error') }}
</div>
@endif

@if($errors->any())
<div style="background:red;color:white;padding:10px;text-align:center;margin-bottom:10px;">
    @foreach($errors->all() as $error)
        <div>{{ $error }}</div>
    @endforeach
</div>
@endif

<!-- ================= PROFILE ================= -->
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

<!-- ================= MENU ================= -->
<div class="profile-menu">
    <a href="{{ route('profil') }}">Aktifitas Saya</a>
    <a href="{{ route('profil1') }}">Koleksi Saya</a>
    <a href="{{ route('profil2') }}">Notifikasi</a>
</div>

<!-- ================= CONTENT ================= -->
<section class="content">

    <h2>Buku yang anda sekarang pinjam</h2>

    @forelse($peminjaman as $pinjam)

        @if($pinjam->status == 'ditolak')
            @continue
        @endif

        @php
            $nomorPinjam      = 'P' . str_pad($pinjam->id, 3, '0', STR_PAD_LEFT) . 'R' . str_pad($pinjam->book_id ?? 0, 3, '0', STR_PAD_LEFT);
            $durasiHari       = \Carbon\Carbon::parse($pinjam->tanggal_pinjam)->diffInDays(\Carbon\Carbon::parse($pinjam->tanggal_kembali));
            $coverUrl         = $pinjam->cover ? asset('storage/' . $pinjam->cover) : asset('storage/foto/cover/placeholder.jpg');
            $tanggalFormatted = \Carbon\Carbon::parse($pinjam->tanggal_pinjam)->translatedFormat('d F Y');

            $statusLabel = match($pinjam->status) {
                'menunggu'        => 'Menunggu Konfirmasi Admin',
                'diterima'        => 'Sedang Dipinjam',
                'menunggu_kembali'=> 'Menunggu Konfirmasi Pengembalian',
                'dikembalikan'    => 'Sudah Dikembalikan',
                default           => $pinjam->status,
            };

            $receiptStatus = ($pinjam->status == 'dikembalikan') ? 'SELESAI' : 'AKTIF';
        @endphp

        <div class="book-card">

            <div class="book-left">
                <img src="{{ $coverUrl }}">
                <div class="book-info">
                    <h3>{{ $pinjam->judul }}</h3>
                    <div class="book-detail">
                        <span>⏰ {{ \Carbon\Carbon::parse($pinjam->tanggal_pinjam)->format('d/m/Y') }}</span>
                        <span>📅 {{ \Carbon\Carbon::parse($pinjam->tanggal_kembali)->format('d/m/Y') }}</span>
                    </div>
                    <div class="book-status
                        @if(in_array($pinjam->status, ['menunggu','menunggu_kembali'])) status-menunggu
                        @elseif($pinjam->status == 'diterima') status-diterima
                        @elseif($pinjam->status == 'dikembalikan') status-dikembalikan
                        @endif">
                        ⚙️ Status : {{ $statusLabel }}
                    </div>
                </div>
            </div>

            <div class="book-total">1 Buku</div>

            <div class="book-action">

                @if($pinjam->status == 'menunggu')
                    <button style="background:#ff9800;cursor:not-allowed;" disabled>Menunggu</button>

                @elseif($pinjam->status == 'diterima')
                    <form action="{{ route('peminjaman.kembalikan', $pinjam->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" style="background:#4caf50;"
                            onclick="return confirm('Kembalikan buku ini?')">Kembalikan</button>
                    </form>

                @elseif($pinjam->status == 'menunggu_kembali')
                    <button style="background:#ff9800;cursor:not-allowed;" disabled>Menunggu Konfirmasi</button>

                @elseif($pinjam->status == 'dikembalikan')
                    @php
                        $sudahUlasan = \Illuminate\Support\Facades\DB::table('ulasans')
                            ->where('user_id', Auth::id())
                            ->where('book_id', $pinjam->book_id)
                            ->exists();
                    @endphp
                    @if($sudahUlasan)
                        <button class="btn-sudah-ulasan" disabled>✅ Sudah Diulas</button>
                    @else
                        <button style="background:#2196f3;"
                            onclick="openUlasan({{ $pinjam->book_id }}, '{{ addslashes($pinjam->judul) }}')">
                            ⭐ Ulasan
                        </button>
                    @endif
                @endif

                <button onclick="cetakBuku('{{ $pinjam->id }}')">🖨 Cetak</button>

            </div>

            {{-- ===== DATA CETAK — tersembunyi, dibaca JS ===== --}}
            <div class="print-receipt" id="receipt-{{ $pinjam->id }}"
                data-nomor="{{ $nomorPinjam }}"
                data-tanggal="{{ strtoupper($tanggalFormatted) }}"
                data-nama="{{ Auth::user()->name }}"
                data-lokasi="{{ Auth::user()->lokasi ?? '-' }}"
                data-email="{{ Auth::user()->email }}"
                data-cover="{{ $coverUrl }}"
                data-judul="{{ $pinjam->judul }}"
                data-penulis="{{ $pinjam->penulis ?? '-' }}"
                data-isbn="{{ $pinjam->isbn ?? '-' }}"
                data-format="{{ $pinjam->kategori ?? '-' }}"
                data-tgl-pinjam="{{ \Carbon\Carbon::parse($pinjam->tanggal_pinjam)->format('d/m/Y') }}"
                data-tgl-kembali="{{ \Carbon\Carbon::parse($pinjam->tanggal_kembali)->format('d/m/Y') }}"
                data-durasi="{{ $durasiHari }}"
                data-status="{{ $receiptStatus }}">
            </div>

        </div>

    @empty
        <p style="color:#888;font-size:18px;">Belum ada riwayat peminjaman.</p>
    @endforelse

</section>

<!-- ================= POPUP EDIT PROFIL ================= -->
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

<!-- ================= POPUP ULASAN ================= -->
<div class="popup-ulasan" id="popupUlasan">
    <div class="ulasan-card">
        <span class="close-btn" onclick="closeUlasan()">&times;</span>
        <h2>⭐ Berikan Ulasan</h2>
        <p class="ulasan-subtitle" id="ulasanJudul">—</p>
        <form action="{{ route('ulasan.store') }}" method="POST" id="formUlasan">
            @csrf
            <input type="hidden" name="book_id" id="inputBookId">
            <div class="star-rating">
                <input type="radio" name="rating" id="s5" value="5"><label for="s5">★</label>
                <input type="radio" name="rating" id="s4" value="4"><label for="s4">★</label>
                <input type="radio" name="rating" id="s3" value="3"><label for="s3">★</label>
                <input type="radio" name="rating" id="s2" value="2"><label for="s2">★</label>
                <input type="radio" name="rating" id="s1" value="1"><label for="s1">★</label>
            </div>
            <textarea class="ulasan-textarea" name="ulasan" id="ulasanText"
                placeholder="Tulis ulasan Anda tentang buku ini..."
                maxlength="500" oninput="hitungKarakter()" required></textarea>
            <div class="ulasan-char"><span id="jumlahKarakter">0</span>/500</div>
            <div class="ulasan-actions">
                <button type="submit" class="btn-kirim">Kirim Ulasan</button>
                <button type="button" class="btn-batal" onclick="closeUlasan()">Batal</button>
            </div>
        </form>
    </div>
</div>

<!-- ================= SCRIPT ================= -->
<script>

/* ---- NAVBAR DROPDOWN ---- */
function toggleMenu(){
    var m = document.getElementById("dropdownMenu");
    m.style.display = m.style.display === "block" ? "none" : "block";
}
window.onclick = function(e){
    if(!e.target.closest('.profile')){
        var d = document.getElementById("dropdownMenu");
        if(d && d.style.display === "block") d.style.display = "none";
    }
}

/* ---- POPUP EDIT ---- */
function openEdit(){ document.getElementById("popupEdit").style.display = "flex"; }
function closeEdit(){ document.getElementById("popupEdit").style.display = "none"; }

/* ---- POPUP ULASAN ---- */
function openUlasan(bookId, judul){
    document.getElementById("inputBookId").value = bookId;
    document.getElementById("ulasanJudul").textContent = judul;
    document.getElementById("ulasanText").value = "";
    document.getElementById("jumlahKarakter").textContent = "0";
    document.getElementById("popupUlasan").style.display = "flex";
}
function closeUlasan(){ document.getElementById("popupUlasan").style.display = "none"; }
function hitungKarakter(){
    document.getElementById("jumlahKarakter").textContent =
        document.getElementById("ulasanText").value.length;
}
document.getElementById("popupUlasan").addEventListener("click", function(e){ if(e.target===this) closeUlasan(); });
document.getElementById("popupEdit").addEventListener("click",   function(e){ if(e.target===this) closeEdit();   });

/* ================================================================
   CETAK BUKTI — pakai iframe (tidak perlu popup / tidak diblokir)
   ================================================================ */
function cetakBuku(id) {
    var el = document.getElementById('receipt-' + id);
    if (!el) return;

    var d = el.dataset;

    var statusHtml = (d.status === 'SELESAI')
        ? '<span style="color:#888;font-weight:700;">SELESAI</span>'
        : '<span style="color:#2e7d32;font-weight:700;">AKTIF</span>';

    /* ---- HTML bukti cetak (mirip foto) ---- */
    var html = '<!DOCTYPE html>' +
'<html lang="id"><head><meta charset="UTF-8">' +
'<title>Bukti Peminjaman</title>' +
'<style>' +
'*{margin:0;padding:0;box-sizing:border-box;}' +
'body{font-family:"Segoe UI",Arial,sans-serif;background:white;color:#222;padding:30px;}' +
'.wrap{max-width:680px;margin:0 auto;border:1px solid #bbb;}' +

/* judul */
'.judul{text-align:center;font-size:19px;font-weight:700;letter-spacing:1px;' +
'padding:20px 20px 14px;border-bottom:2px solid #222;text-transform:uppercase;}' +

/* meta */
'.meta{background:#f5f5f5;padding:10px 28px;font-size:12px;border-bottom:1px solid #ddd;' +
'display:flex;flex-direction:column;gap:4px;}' +
'.meta span{display:inline-block;margin-right:30px;}' +
'.meta b{font-weight:700;}' +

/* section */
'.sec{padding:14px 28px;border-bottom:1px solid #eee;}' +
'.sec-title{font-weight:700;font-size:11px;letter-spacing:.5px;text-transform:uppercase;margin-bottom:10px;}' +
'.row{display:flex;font-size:12px;margin-bottom:4px;gap:5px;}' +
'.lbl{width:70px;font-weight:600;flex-shrink:0;}' +

/* buku */
'.book-body{display:flex;gap:16px;align-items:flex-start;}' +
'.book-body img{width:63px;height:88px;object-fit:cover;border-radius:3px;border:1px solid #ccc;}' +
'.book-tbl{width:100%;font-size:12px;border-collapse:collapse;}' +
'.book-tbl td{padding:3px 5px 3px 0;vertical-align:top;}' +
'.book-tbl td:first-child{font-weight:600;width:160px;}' +

/* footer */
'.footer{display:flex;gap:35px;padding:12px 28px;font-size:12px;border-bottom:1px solid #eee;flex-wrap:wrap;align-items:center;}' +
'.footer strong{margin-right:3px;}' +
'.thanks{padding:12px 28px;font-size:12px;font-weight:600;}' +
'</style></head><body>' +

'<div class="wrap">' +

  '<div class="judul">Bukti Peminjaman di Graha Aksara</div>' +

  '<div class="meta">' +
    '<div><span><b>Nomer Peminjaman :</b> ' + d.nomor + '</span></div>' +
    '<div><span><b>Tanggal :</b> ' + d.tanggal + '</span><span><b>WAKTU :</b> 10.00 WIB</span></div>' +
  '</div>' +

  '<div class="sec">' +
    '<div class="sec-title">Informasi Peminjaman</div>' +
    '<div class="row"><span class="lbl">NAMA</span><span>:</span><span>' + d.nama + '</span></div>' +
    '<div class="row"><span class="lbl">LOKASI</span><span>:</span><span>' + d.lokasi + '</span></div>' +
    '<div class="row"><span class="lbl">EMAIL</span><span>:</span><span>' + d.email + '</span></div>' +
  '</div>' +

  '<div class="sec">' +
    '<div class="sec-title">Buku yang Dipinjam</div>' +
    '<div class="book-body">' +
      '<img src="' + d.cover + '" onerror="this.style.display=\'none\'">' +
      '<div><table class="book-tbl">' +
        '<tr><td>JUDUL</td><td>:</td><td>' + d.judul + '</td></tr>' +
        '<tr><td>PENULIS</td><td>:</td><td>' + d.penulis + '</td></tr>' +
        '<tr><td>ISBN</td><td>:</td><td>' + d.isbn + '</td></tr>' +
        '<tr><td>FORMAT</td><td>:</td><td>' + d.format + '</td></tr>' +
        '<tr><td>TANGGAL PINJAM</td><td>:</td><td>' + d['tglPinjam'] + '</td></tr>' +
        '<tr><td>TANGGAL PENGEMBALIAN</td><td>:</td><td>' + d['tglKembali'] + '</td></tr>' +
      '</table></div>' +
    '</div>' +
  '</div>' +

  '<div class="footer">' +
    '<div><strong>DURASI PINJAM :</strong> ' + d.durasi + ' Hari</div>' +
    '<div><strong>KERUSAKAN :</strong> Tidak ada</div>' +
    '<div><strong>STATUS :</strong> ' + statusHtml + '</div>' +
  '</div>' +

  '<div class="thanks">Terimakasih atas peminjaman di perpustakaan digital kami</div>' +

'</div>' +
'<script>window.onload=function(){window.print();}<\/script>' +
'</body></html>';

    /* Tulis ke iframe lalu print */
    var frame = document.getElementById('print-frame');
    var doc   = frame.contentDocument || frame.contentWindow.document;
    doc.open();
    doc.write(html);
    doc.close();

    /* Tunggu gambar load dulu baru print */
    frame.contentWindow.focus();
    setTimeout(function(){
        frame.contentWindow.print();
    }, 600);
}

</script>

</body>
</html>
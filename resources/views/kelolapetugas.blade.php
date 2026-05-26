<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Petugas</title>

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
    flex-shrink:0;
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

.menu-dropdown-wrapper{
    margin-top:0;
}

.menu-dropdown-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:18px 25px;
    color:white;
    font-size:15px;
    cursor:pointer;
    transition:0.2s;
    background:transparent;
    font-weight:400;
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
    transition:0.2s;
}

.submenu li a:hover{
    background:#756e6e;
    color:white;
}

.submenu li.active-sub a{
    background:#e3e3e3;
    color:black;
    font-weight:500;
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
    font-family:'Poppins',sans-serif;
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
    background:#d4edda;
    color:#155724;
    border:1px solid #c3e6cb;
}

.alert-error{
    background:#f8d7da;
    color:#721c24;
    border:1px solid #f5c6cb;
}

/* ================= BUTTON ================= */

.tambah-btn{
    display:inline-block;
    padding:12px 22px;
    background:#2d66d2;
    color:white;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-size:14px;
    font-weight:500;
    margin-bottom:25px;
    transition:0.2s;
}

.tambah-btn:hover{
    background:#1f54b6;
}

/* ================= TABLE ================= */

.table-box{
    background:white;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 4px 10px rgba(0,0,0,0.08);
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#ededed;
    padding:16px;
    text-align:left;
    font-size:15px;
}

td{
    padding:16px;
    border-top:1px solid #f1f1f1;
    font-size:14px;
}

tr:hover td{
    background:#fafafa;
}

.center{
    text-align:center;
}

/* ================= STATUS ================= */

.badge{
    display:inline-block;
    padding:5px 14px;
    border-radius:20px;
    font-size:12px;
    font-weight:500;
}

.badge-aktif{
    background:#d9f7df;
    color:green;
}

.badge-nonaktif{
    background:#ffe1e1;
    color:#c62828;
}

/* ================= AKSI ================= */

.aksi{
    display:flex;
    gap:10px;
    justify-content:center;
    align-items:center;
}

.btn-edit{
    background:#9fc0ff;
    border:none;
    padding:7px 15px;
    border-radius:5px;
    cursor:pointer;
    font-size:13px;
}

.btn-delete{
    background:#ffabab;
    border:none;
    padding:7px 15px;
    border-radius:5px;
    cursor:pointer;
    font-size:13px;
}

/* ================= POPUP ================= */

.popup{
    position:fixed;
    inset:0;
    background:rgba(0,0,0,0.45);
    display:none;
    justify-content:center;
    align-items:center;
    z-index:999;
}

.popup.show{
    display:flex;
}

.popup-card{
    background:white;
    border-radius:12px;
    padding:35px 40px;
    width:100%;
    max-width:480px;
    position:relative;
    box-shadow:0 8px 30px rgba(0,0,0,0.2);
    animation:popIn 0.2s ease;
}

@keyframes popIn{
    from{
        transform:scale(0.95);
        opacity:0;
    }
    to{
        transform:scale(1);
        opacity:1;
    }
}

.popup-card h3{
    font-size:20px;
    color:#111;
    margin-bottom:25px;
    padding-bottom:15px;
    border-bottom:1px solid #eee;
}

.popup-close{
    position:absolute;
    top:15px;
    right:20px;
    font-size:24px;
    cursor:pointer;
    border:none;
    background:none;
    color:#777;
}

.form-group{
    margin-bottom:18px;
}

.form-group label{
    display:block;
    font-size:13px;
    font-weight:500;
    color:#555;
    margin-bottom:6px;
}

.form-group input,
.form-group select{
    width:100%;
    padding:11px 14px;
    border:1px solid #d0d0d0;
    border-radius:7px;
    font-size:14px;
    outline:none;
}

.form-group input:focus,
.form-group select:focus{
    border-color:#2d66d2;
}

.invalid-feedback{
    display:block;
    font-size:12px;
    color:#dc3545;
    margin-top:5px;
}

.popup-footer{
    display:flex;
    gap:12px;
    margin-top:25px;
}

.btn-save{
    flex:1;
    background:#2d66d2;
    color:white;
    border:none;
    padding:12px;
    border-radius:7px;
    cursor:pointer;
    font-size:15px;
}

.btn-save:hover{
    background:#2558b8;
}

.btn-cancel{
    flex:1;
    background:#f0f0f0;
    color:#333;
    border:none;
    padding:12px;
    border-radius:7px;
    cursor:pointer;
    font-size:15px;
}

.btn-cancel:hover{
    background:#e0e0e0;
}

/* ================= RESPONSIVE ================= */

@media(max-width:900px){

    .sidebar{
        width:220px;
    }
}

@media(max-width:768px){

    .container{
        flex-direction:column;
    }

    .sidebar{
        width:100%;
    }

    .topbar{
        padding:0 20px;
    }

    .content{
        padding:25px 20px;
    }

    .table-box{
        overflow-x:auto;
    }

    .popup-card{
        margin:16px;
        padding:25px 20px;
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

                <li>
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

                <li class="active">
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
            <h2>Kelola Petugas</h2>
        </div>

        <div class="content">

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    <strong>Terjadi kesalahan:</strong>
                    <ul style="margin-top:6px; padding-left:18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <button class="tambah-btn" onclick="openPopup()">
                + Tambah Petugas
            </button>

            <div class="table-box">

                <table>

                    <thead>
                        <tr>
                            <th class="center" width="60">NO</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Password</th>
                            <th width="120">Status</th>
                            <th class="center" width="160">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($petugas as $i => $p)
                        <tr>

                            <td class="center">{{ $i + 1 }}</td>

                            <td>{{ $p->name }}</td>

                            <td>{{ $p->email }}</td>

                            <td>••••••••</td>

                            <td>
                                @if($p->status === 'aktif')
                                    <span class="badge badge-aktif">Aktif</span>
                                @else
                                    <span class="badge badge-nonaktif">Non-Aktif</span>
                                @endif
                            </td>

                            <td>

                                <div class="aksi">

                                    <button class="btn-edit"
                                        onclick="openEdit(
                                            {{ $p->id }},
                                            '{{ addslashes($p->name) }}',
                                            '{{ $p->email }}',
                                            '{{ $p->status }}'
                                        )">
                                        Edit
                                    </button>

                                    <form action="/kelola-petugas/{{ $p->id }}"
                                          method="POST"
                                          style="display:inline;">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn-delete"
                                                onclick="return confirm('Yakin ingin menghapus petugas ini?')">
                                            Hapus
                                        </button>
                                    </form>

                                </div>

                            </td>

                        </tr>
                        @empty

                        <tr>
                            <td colspan="6"
                                class="center"
                                style="padding:40px;color:#aaa;">
                                Belum ada data petugas.
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<!-- POPUP TAMBAH -->
<div class="popup" id="popupTambah">

    <div class="popup-card">

        <button class="popup-close" onclick="closePopup()">×</button>

        <h3>Tambah Petugas</h3>

        <form action="/kelola-petugas" method="POST">

            @csrf

            <div class="form-group">
                <label>Nama</label>

                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       placeholder="Nama petugas"
                       class="{{ $errors->has('name') ? 'is-invalid' : '' }}"
                       required>

                @error('name')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Email</label>

                <input type="email"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="Email petugas"
                       class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                       required>

                @error('email')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Password</label>

                <input type="password"
                       name="password"
                       placeholder="Minimal 6 karakter"
                       class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                       required>

                @error('password')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Status</label>

                <select name="status">
                    <option value="aktif"
                        {{ old('status') == 'aktif' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="nonaktif"
                        {{ old('status') == 'nonaktif' ? 'selected' : '' }}>
                        Non-Aktif
                    </option>
                </select>
            </div>

            <div class="popup-footer">
                <button type="submit" class="btn-save">Simpan</button>
                <button type="button"
                        class="btn-cancel"
                        onclick="closePopup()">
                    Batal
                </button>
            </div>

        </form>

    </div>

</div>

<!-- POPUP EDIT -->
<div class="popup" id="popupEdit">

    <div class="popup-card">

        <button class="popup-close" onclick="closeEdit()">×</button>

        <h3>Edit Petugas</h3>

        <form id="formEdit" method="POST">

            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="name" id="editNama" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" id="editEmail" required>
            </div>

            <div class="form-group">
                <label>
                    Password Baru
                    <span style="color:#999;font-weight:400;">
                        (kosongkan jika tidak diubah)
                    </span>
                </label>

                <input type="password"
                       name="password"
                       placeholder="Minimal 6 karakter">
            </div>

            <div class="form-group">
                <label>Status</label>

                <select name="status" id="editStatus">
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Non-Aktif</option>
                </select>
            </div>

            <div class="popup-footer">
                <button type="submit" class="btn-save">Update</button>

                <button type="button"
                        class="btn-cancel"
                        onclick="closeEdit()">
                    Batal
                </button>
            </div>

        </form>

    </div>

</div>

<script>

const submenu = document.getElementById('submenu');
const arrow   = document.getElementById('dropdownArrow');

function toggleDropdown(){
    submenu.classList.toggle('open');
    arrow.classList.toggle('open');
}

/* ============ POPUP TAMBAH ============ */

function openPopup(){
    document.getElementById('popupTambah').classList.add('show');
}

function closePopup(){
    document.getElementById('popupTambah').classList.remove('show');
}

/* ============ POPUP EDIT ============ */

function openEdit(id, nama, email, status){

    document.getElementById('editNama').value   = nama;
    document.getElementById('editEmail').value  = email;
    document.getElementById('editStatus').value = status;

    document.getElementById('formEdit').action =
        '/kelola-petugas/' + id;

    document.getElementById('popupEdit').classList.add('show');
}

function closeEdit(){
    document.getElementById('popupEdit').classList.remove('show');
}

/* ============ KLIK LUAR POPUP ============ */

document.querySelectorAll('.popup').forEach(function(popup){

    popup.addEventListener('click', function(e){

        if(e.target === popup){
            popup.classList.remove('show');
        }

    });

});

/* ============ AUTO BUKA POPUP ERROR ============ */

@if ($errors->any() && old('_method') === null)
    openPopup();
@endif

</script>

</body>
</html>
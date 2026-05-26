<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola User</title>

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

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
}

.header h1{
    font-size:32px;
    color:#111;
    font-weight:700;
}

/* ================= SEARCH ================= */

.search-form{
    display:flex;
    gap:10px;
    align-items:center;
}

.search-input{
    padding:11px 14px;
    border:1px solid #D1D5DB;
    border-radius:8px;
    font-size:14px;
    outline:none;
    background:white;
    min-width:260px;
}

.search-input:focus{
    border-color:#9b9494;
}

.search-btn{
    background:#9b9494;
    color:white;
    border:none;
    padding:11px 18px;
    border-radius:8px;
    cursor:pointer;
    font-size:14px;
    transition:0.2s;
}

.search-btn:hover{
    background:#857d7d;
}

/* ================= TABLE ================= */

.table-box{
    background:white;
    border-radius:14px;
    overflow:hidden;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#F3F4F6;
    padding:18px;
    text-align:left;
    font-size:14px;
    font-weight:600;
    color:#374151;
}

td{
    padding:18px;
    border-top:1px solid #F1F1F1;
    font-size:14px;
}

tr:hover td{
    background:#FAFAFA;
}

.status{
    background:#DCFCE7;
    color:#166534;
    padding:6px 14px;
    border-radius:20px;
    font-size:12px;
    display:inline-block;
    font-weight:500;
}

/* ================= BUTTON ================= */

.btn-edit{
    background:#DBEAFE;
    color:#1D4ED8;
    border:none;
    padding:8px 16px;
    border-radius:7px;
    cursor:pointer;
    margin-right:8px;
    font-size:13px;
    transition:0.2s;
}

.btn-edit:hover{
    background:#bfdbfe;
}

.btn-delete{
    background:#FEE2E2;
    color:#B91C1C;
    border:none;
    padding:8px 16px;
    border-radius:7px;
    cursor:pointer;
    font-size:13px;
    transition:0.2s;
}

.btn-delete:hover{
    background:#fecaca;
}

/* ================= MODAL ================= */

.overlay{
    display:none;
    position:fixed;
    inset:0;
    background:rgba(0,0,0,0.45);
    z-index:100;
    justify-content:center;
    align-items:center;
}

.overlay.active{
    display:flex;
}

.card{
    background:white;
    border-radius:16px;
    padding:35px;
    width:100%;
    max-width:500px;
    box-shadow:0 10px 35px rgba(0,0,0,0.2);
    animation:popIn .2s ease;
}

@keyframes popIn{
    from{
        transform:scale(.95);
        opacity:0;
    }
    to{
        transform:scale(1);
        opacity:1;
    }
}

.card h2{
    font-size:24px;
    margin-bottom:25px;
    font-weight:700;
    color:#111827;
}

.form-group{
    margin-bottom:18px;
}

.form-group label{
    display:block;
    font-size:14px;
    font-weight:500;
    margin-bottom:8px;
    color:#374151;
}

.form-group input{
    width:100%;
    padding:12px 14px;
    border:1px solid #D1D5DB;
    border-radius:8px;
    font-size:14px;
    outline:none;
}

.form-group input:focus{
    border-color:#9b9494;
}

.btn-row{
    display:flex;
    gap:12px;
    margin-top:25px;
}

.btn-simpan{
    flex:1;
    background:#9b9494;
    color:white;
    border:none;
    padding:12px;
    border-radius:8px;
    cursor:pointer;
    font-size:15px;
}

.btn-simpan:hover{
    background:#857d7d;
}

.btn-batal{
    flex:1;
    background:#E5E7EB;
    border:none;
    padding:12px;
    border-radius:8px;
    cursor:pointer;
    font-size:15px;
}

.btn-batal:hover{
    background:#D1D5DB;
}

/* ================= RESPONSIVE ================= */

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

    .header{
        flex-direction:column;
        align-items:flex-start;
        gap:15px;
    }

    .table-box{
        overflow-x:auto;
    }

    .search-input{
        min-width:100%;
    }

    .card{
        margin:16px;
        padding:25px;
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

                <li class="active">
                    <a href="/kelolauser">Kelola User</a>
                </li>

                <li>
                    <a href="/peminjaman-admin">Peminjaman</a>
                </li>

                <li>
                    <a href="/pengembalian">Pengembalian</a>
                </li>

                <li>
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

        <!-- TOPBAR -->
        <div class="topbar">
            <h2>Kelola User</h2>
        </div>

        <!-- CONTENT -->
        <div class="content">

            <div class="header">

                <h1>Daftar User</h1>

                <form action="{{ route('kelolauser.index') }}"
                      method="GET"
                      class="search-form">

                    <input type="search"
                           name="search"
                           class="search-input"
                           placeholder="Cari nama / email / lokasi"
                           value="{{ $search ?? '' }}">

                    <button type="submit" class="search-btn">
                        Cari
                    </button>

                </form>

            </div>

            <div class="table-box">

                <table>

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($users as $user)

                        <tr>

                            <td>
                                {{ ($users->firstItem() ?? 0) + $loop->index }}
                            </td>

                            <td>{{ $user->name }}</td>

                            <td>{{ $user->email }}</td>

                            <td>{{ $user->lokasi }}</td>

                            <td>
                                <span class="status">Aktif</span>
                            </td>

                            <td>

                                <button class="btn-edit"
                                    onclick="bukaModalEdit(
                                        {{ $user->id }},
                                        '{{ addslashes($user->name) }}',
                                        '{{ addslashes($user->email) }}',
                                        '{{ addslashes($user->lokasi) }}'
                                    )">
                                    Edit
                                </button>

                                <form action="{{ route('kelolauser.destroy', $user->id) }}"
                                      method="POST"
                                      style="display:inline;"
                                      onsubmit="return confirm('Yakin hapus user ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn-delete">
                                        Hapus
                                    </button>

                                </form>

                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="6"
                                style="text-align:center;color:#888;padding:30px;">
                                Belum ada data user.
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div style="margin-top:15px">
                {{ $users->links() }}
            </div>

        </div>

    </div>

</div>

<!-- MODAL EDIT USER -->
<div class="overlay" id="modalEdit">

    <div class="card">

        <h2>Edit User</h2>

        <form id="formEdit" method="POST">

            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Lengkap</label>

                <input type="text"
                       id="edit_name"
                       name="name"
                       placeholder="Masukkan nama lengkap"
                       required>
            </div>

            <div class="form-group">
                <label>Email</label>

                <input type="email"
                       id="edit_email"
                       name="email"
                       placeholder="Masukkan email"
                       required>
            </div>

            <div class="form-group">
                <label>Lokasi</label>

                <input type="text"
                       id="edit_lokasi"
                       name="lokasi"
                       placeholder="Masukkan lokasi">
            </div>

            <div class="form-group">

                <label>
                    Password Baru
                    <span style="color:#999;font-weight:400;">
                        (kosongkan jika tidak diubah)
                    </span>
                </label>

                <input type="password"
                       id="edit_password"
                       name="password"
                       placeholder="Password baru (opsional)">
            </div>

            <div class="btn-row">

                <button type="button"
                        class="btn-batal"
                        onclick="tutupModal('modalEdit')">
                    Batal
                </button>

                <button type="submit"
                        class="btn-simpan">
                    Update
                </button>

            </div>

        </form>

    </div>

</div>

<script>
const submenu = document.getElementById('submenu');
const arrow = document.getElementById('dropdownArrow');

function toggleDropdown(){
    submenu.classList.toggle('open');
    arrow.classList.toggle('open');
}

function bukaModalEdit(id, name, email, lokasi) {

    document.getElementById('formEdit').action =
        '/kelolauser/' + id;

    document.getElementById('edit_name').value = name;
    document.getElementById('edit_email').value = email;
    document.getElementById('edit_lokasi').value = lokasi;
    document.getElementById('edit_password').value = '';

    document.getElementById('modalEdit')
        .classList.add('active');
}

function tutupModal(id){
    document.getElementById(id)
        .classList.remove('active');
}

document.querySelectorAll('.overlay')
.forEach(function(overlay){

    overlay.addEventListener('click', function(e){

        if(e.target === overlay){
            overlay.classList.remove('active');
        }

    });

});
</script>

</body>
</html>
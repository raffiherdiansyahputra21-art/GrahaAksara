<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Kategori</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif}
body{background:#dde1e5}
.container{display:flex;min-height:100vh}
.sidebar{width:260px;background:#9b9494;display:flex;flex-direction:column;justify-content:space-between}
.logo{height:130px;display:flex;justify-content:center;align-items:center;border-bottom:1px solid rgba(255,255,255,0.2);padding:15px}
.logo img{width:120px;height:auto;object-fit:contain}
.menu{list-style:none;margin-top:10px}
.menu li{transition:0.2s}
.menu li a{display:block;padding:18px 25px;color:white;text-decoration:none;font-size:15px}
.menu li.active{background:#e3e3e3}
.menu li.active a{color:black;font-weight:500}
.menu li:hover{background:#d5d5d5}
.menu li:hover a{color:black}
.bottom-sidebar{padding:25px 20px;border-top:1px solid rgba(255,255,255,0.2)}
.logout{width:100%;padding:12px;border:none;border-radius:25px;background:#ececec;cursor:pointer;font-size:15px;box-shadow:0 3px 6px rgba(0,0,0,0.15);transition:0.2s}
.logout:hover{background:white}
.main{flex:1}
.topbar{height:75px;background:#f5f5f5;border-bottom:2px solid #cfcfcf;display:flex;align-items:center;padding:0 40px}
.topbar h2{font-size:30px;color:#222;font-weight:600}
.content{padding:40px}
.header{display:flex;justify-content:space-between;align-items:center;margin-bottom:25px}
.header h1{font-size:32px;color:#111}
.add-btn{background:#2d66d2;color:white;border:none;padding:12px 22px;border-radius:7px;cursor:pointer;font-size:15px}
.table-box{background:white;border-radius:10px;overflow:hidden;box-shadow:0 3px 10px rgba(0,0,0,0.08)}
table{width:100%;border-collapse:collapse}
th{background:#ededed;padding:16px;text-align:left}
td{padding:16px;border-top:1px solid #f1f1f1}
.edit{background:#a8c4ff;border:none;padding:7px 15px;border-radius:5px;cursor:pointer;margin-right:8px}
.delete{background:#ffabab;border:none;padding:7px 15px;border-radius:5px;cursor:pointer}
@media(max-width:768px){.container{flex-direction:column}.sidebar{width:100%}.content{padding:20px}.header{flex-direction:column;align-items:flex-start;gap:15px}}
</style>
</head>
<body>
<div class="container">
    <div class="sidebar">
        <div>
            <div class="logo">
                <img src="/aset/logo1.png" alt="Logo">
            </div>
            <ul class="menu">
                <li>
                    <a href="/dash-admin">Dashboard</a>
                </li>
                <li class="active">
                    <a href="/kategori">Kelola Kategori</a>
                </li>
                <li>
                    <a href="/kelolabuku">Kelola Buku</a>
                </li>
                <li>
                    <a href="/kelolauser">Kelola User</a>
                </li>
                <li>
                    <a href="/peminjaman">Peminjaman</a>
                </li>
                <li>
                    <a href="/pengembalian">Pengembalian</a>
                </li>
                <li>
                    <a href="/kelolapetugas">Kelola Petugas</a>
                </li>
                <li>
                    <a href="/kelola-ulasan">Kelola Ulasan</a>
                </li>
                <li>
                    <a href="/laporan">Generate Laporan</a>
                </li>
            </ul>
        </div>
        <div class="bottom-sidebar">
            <button class="logout">Log Out</button>
        </div>
    </div>
    <div class="main">
        <div class="topbar">
            <h2>Daftar Kategori</h2>
        </div>
        <div class="content">
            <div class="header">
                <h1>Kelola Kategori</h1>
                <button class="add-btn">+ Tambah Kategori</button>
            </div>

            @if(session('success'))
                <div style="margin:12px 0;padding:10px;background:#d4edda;color:#155724;border-radius:6px">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div style="margin:12px 0;padding:10px;background:#f8d7da;color:#721c24;border-radius:6px">{{ session('error') }}</div>
            @endif

            @if($errors->any())
                <div style="margin:12px 0;padding:10px;background:#fff3cd;color:#856404;border-radius:6px">
                    <ul style="margin:0;padding-left:18px">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Create form (hidden toggled) -->
            <div id="create-form" style="display:none;margin-bottom:16px;padding:14px;background:#fff;border-radius:8px;box-shadow:0 2px 6px rgba(0,0,0,0.06)">
                <form action="{{ route('kategori.store') }}" method="POST">
                    @csrf
                    <label for="nama">Nama Kategori</label>
                    <input type="text" name="nama" id="nama" placeholder="Masukkan nama kategori" style="margin-left:8px;padding:8px;border-radius:6px;border:1px solid #ddd" required>
                    <button type="submit" style="margin-left:8px;padding:8px 12px;border-radius:6px;border:none;background:#2d66d2;color:#fff">Simpan</button>
                    <button type="button" id="cancel-create" style="margin-left:8px;padding:8px 12px;border-radius:6px;border:none;background:#ccc;color:#000">Batal</button>
                </form>
            </div>

            <div class="table-box">
                <table>
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>Nama Kategori</th>
                            <th>Jumlah Buku</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kategoris as $i => $kategori)
                        <tr>
                            <td>{{ $kategoris->firstItem() + $i }}</td>
                            <td>{{ $kategori->nama }}</td>
                            <td>{{ $kategori->buku_count ?? 0 }}</td>
                            <td>
                                <a href="#" class="edit" data-id="{{ $kategori->id }}" data-nama="{{ $kategori->nama }}">Edit</a>
                                <form action="{{ route('kategori.delete', $kategori) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus kategori {{ addslashes($kategori->nama) }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="delete" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" style="text-align:center">Tidak ada kategori.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div style="margin-top:12px">
                {{ $kategoris->links() }}
            </div>

        </div>
    </div>
</div>

<!-- Edit modal -->
<div id="edit-modal" style="display:none;position:fixed;left:0;top:0;width:100%;height:100%;background:rgba(0,0,0,0.4);align-items:center;justify-content:center;z-index:999">
    <div style="background:#fff;padding:20px;border-radius:8px;min-width:320px;max-width:480px;box-shadow:0 6px 20px rgba(0,0,0,0.3);position:relative">
        <button id="close-edit" style="position:absolute;right:10px;top:8px;border:none;background:transparent;font-size:18px">×</button>
        <h3>Edit Kategori</h3>
        <form id="edit-form" method="POST" action="">
            @csrf
            @method('PUT')
            <div style="margin-top:8px">
                <label for="edit-nama">Nama Kategori</label>
                <input id="edit-nama" name="nama" type="text" style="margin-left:8px;padding:8px;border-radius:6px;border:1px solid #ddd;width:70%" required>
            </div>
            <div style="margin-top:12px">
                <button type="submit" style="padding:8px 12px;border-radius:6px;border:none;background:#2d66d2;color:#fff">Simpan</button>
                <button type="button" id="cancel-edit" style="margin-left:8px;padding:8px 12px;border-radius:6px;border:none;background:#ccc;color:#000">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
// Toggle create form
document.querySelector('.add-btn').addEventListener('click', function() {
    document.getElementById('create-form').style.display = 'block';
});
document.getElementById('cancel-create').addEventListener('click', function() {
    document.getElementById('create-form').style.display = 'none';
});

// Edit modal handlers
document.querySelectorAll('.edit').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
        e.preventDefault();
        var id = this.dataset.id;
        var nama = this.dataset.nama;
        var modal = document.getElementById('edit-modal');
        var form = document.getElementById('edit-form');
        form.action = '{{ url("kategori/update") }}/' + id;
        form.querySelector('#edit-nama').value = nama;
        modal.style.display = 'flex';
    });
});

document.getElementById('close-edit').addEventListener('click', function(){
    document.getElementById('edit-modal').style.display = 'none';
});
document.getElementById('cancel-edit').addEventListener('click', function(){
    document.getElementById('edit-modal').style.display = 'none';
});
</script>
</body>
</html>
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\UlasanController;
use App\Http\Controllers\DatapeminjamanController;
use App\Http\Controllers\DatabukuController;
use App\Http\Controllers\LaporanController;

/*
|--------------------------------------------------------------------------
| WEB ROUTES
|--------------------------------------------------------------------------
*/

/* ================= HOME ================= */

Route::get('/', function () {
    return view('welcome');
});

/* ================= AUTH ================= */

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::get('/daftar', [AuthController::class, 'daftar']);

Route::post('/daftar', [AuthController::class, 'storeDaftar']);

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

/* ================= DASHBOARD USER ================= */

Route::get('/dashboard', function () {
    $popularBooks = \App\Models\Buku::limit(4)->get();
    $whyFeatures = \App\Models\WhyFeature::orderBy('order')->get();
    return view('dashboard', compact('popularBooks', 'whyFeatures'));
})->middleware('auth')->name('dashboard');

/* ================= LENDING ================= */

Route::get('/lending', function () {
    $whyFeatures = \App\Models\WhyFeature::orderBy('order')->get();
    $popularBooks = \App\Models\Buku::limit(4)->get();
    return view('lending', compact('whyFeatures', 'popularBooks'));
})->name('lending');

/* ================= DETAIL BUKU ================= */

Route::get('/detail/{id?}', function ($id = null) {

    $book = null;

    if ($id) {
        $book = DB::table('books')->where('id', $id)->first();
    }

    return view('detail', compact('book'));

})->middleware('auth')->name('detail');

/* ================= ABOUT ================= */

Route::get('/about', function () {
    return view('about');
});

/* ================= PROFIL ================= */

Route::middleware('auth')->group(function () {

    Route::get('/profil', [ProfilController::class, 'index'])
        ->name('profil');

    Route::post('/profil', [ProfilController::class, 'update']);

    Route::get('/profil1', [ProfilController::class, 'koleksi'])
        ->name('profil1');

    Route::get('/profil2', [ProfilController::class, 'profil2'])
        ->name('profil2');

    /* ================= FAVORIT ================= */

    Route::post('/favorit/toggle', [ProfilController::class, 'toggleFavorit'])
        ->name('favorit.toggle');

});

/* ================= PINJAM BUKU ================= */

Route::get('/pinjam', [PeminjamanController::class, 'index'])
    ->name('pinjam');

Route::post('/pinjam/buku', [PeminjamanController::class, 'store'])
    ->name('pinjam.buku');

/* ================= KEMBALIKAN ================= */

Route::patch('/peminjaman/{id}/kembalikan',
    [ProfilController::class, 'kembalikan']
)->name('peminjaman.kembalikan');

/* ================= KONFIRMASI PENGEMBALIAN ================= */

Route::patch('/peminjaman/{id}/konfirmasi-kembali',
    [PengembalianController::class, 'konfirmasiKembali']
)->name('peminjaman.konfirmasi-kembali');

/* ================= DASHBOARD ADMIN ================= */

Route::get('/dash-admin', [AdminController::class, 'index'])
    ->name('admin.dashboard');

/* ================= KELOLA USER ================= */

Route::resource('kelolauser', UserController::class);

/* ================= KATEGORI ================= */

Route::middleware(['auth', 'isAdmin'])->group(function () {

    Route::get('/kategori', [KategoriController::class, 'index'])
        ->name('kategori.index');

    Route::post('/kategori/store', [KategoriController::class, 'store'])
        ->name('kategori.store');

    Route::get('/kategori/{kategori}', [KategoriController::class, 'show'])
        ->name('kategori.show');

    Route::put('/kategori/update/{kategori}', [KategoriController::class, 'update'])
        ->name('kategori.update');

    Route::delete('/kategori/delete/{kategori}', [KategoriController::class, 'destroy'])
        ->name('kategori.delete');

});

/* ================= KELOLA BUKU ================= */

Route::get('/kelolabuku', [BookController::class, 'index'])
    ->name('kelolabuku');

Route::post('/kelolabuku/store', [BookController::class, 'store'])
    ->name('kelolabuku.store');

Route::put('/kelolabuku/update/{id}', [BookController::class, 'update'])
    ->name('kelolabuku.update');

Route::delete('/kelolabuku/delete/{id}', [BookController::class, 'destroy'])
    ->name('kelolabuku.delete');

/* ================= PEMINJAMAN ADMIN ================= */

Route::get('/peminjaman-admin', [PeminjamanController::class, 'adminIndex'])
    ->name('peminjaman.admin');

Route::patch('/peminjaman-admin/{id}/terima',
    [PeminjamanController::class, 'terima']
)->name('peminjaman-admin.terima');

Route::patch('/peminjaman-admin/{id}/tolak',
    [PeminjamanController::class, 'tolak']
)->name('peminjaman-admin.tolak');

/* ================= PENGEMBALIAN ================= */

Route::get('/pengembalian',
    [PengembalianController::class, 'pengembalian']
)->name('pengembalian');

Route::patch('/pengembalian/{id}/tolak',
    [PengembalianController::class, 'tolak']
)->name('pengembalian.tolak');

Route::delete('/pengembalian/{id}',
    [PengembalianController::class, 'destroy']
)->name('pengembalian.destroy');

/* ================= KELOLA PETUGAS ================= */

Route::get('/kelolapetugas', [PetugasController::class, 'index']);

Route::post('/kelola-petugas', [PetugasController::class, 'store']);

Route::put('/kelola-petugas/{id}', [PetugasController::class, 'update']);

Route::delete('/kelola-petugas/{id}', [PetugasController::class, 'destroy']);

/* ================= KELOLA ULASAN ================= */

Route::get('/ulasan', [UlasanController::class, 'index']);

Route::post('/ulasan', [UlasanController::class, 'store'])
    ->name('ulasan.store')
    ->middleware('auth');

Route::delete('/ulasan/{id}', [UlasanController::class, 'destroy'])
    ->name('ulasan.destroy');

/* ================= DATA PEMINJAMAN ================= */

Route::get('/datapeminjaman',
    [DatapeminjamanController::class, 'index']
)->name('datapeminjaman');

/* ================= DATA BUKU ================= */

Route::get('/databuku',
    [DatabukuController::class, 'index']
)->name('databuku');

/* ================= DATA PENGEMBALIAN ================= */

Route::get('/datapengembalian',
    [PengembalianController::class, 'pengembalian']
)->name('datapengembalian');

/* ================= LAPORAN ================= */

Route::get('/laporan/buku',
    [LaporanController::class, 'buku']
)->name('laporan.buku');

Route::get('/laporan/user',
    [LaporanController::class, 'user']
)->name('laporan.user');

Route::get('/laporan/peminjaman',
    [LaporanController::class, 'peminjaman']
)->name('laporan.peminjaman');

Route::get('/laporan/pengembalian',
    [LaporanController::class, 'pengembalian']
)->name('laporan.pengembalian');

/* ================= DATA USER ================= */

Route::get('/datauser',
    [LaporanController::class, 'user']
)->name('datauser');

/* ================= DASHBOARD PETUGAS ================= */

Route::middleware(['auth'])->group(function () {

    Route::get('/dash-petugas', [PetugasController::class, 'dashboard'])
        ->name('petugas.dashboard');

    /* ================= BUKU PETUGAS ================= */

    Route::get('/buku-petugas', [PetugasController::class, 'buku'])
        ->name('petugas.buku');

    /* ================= PINJAM PETUGAS ================= */

    Route::get('/datapinjam-petugas', [PetugasController::class, 'dataPinjam'])
        ->name('petugas.datapinjam');

    Route::get('/pinjam-petugas', [PetugasController::class, 'pinjam'])
        ->name('petugas.pinjam');

    Route::post('/pinjam-petugas', [PetugasController::class, 'storePinjam'])
        ->name('petugas.pinjam.store');

    /* ================= TERIMA / TOLAK PEMINJAMAN PETUGAS ================= */

    Route::patch('/petugas/peminjaman/{id}/terima', [PetugasController::class, 'terimaPinjam'])
        ->name('petugas.terima');

    Route::patch('/petugas/peminjaman/{id}/tolak', [PetugasController::class, 'tolakPinjam'])
        ->name('petugas.tolak');

    /* ================= KEMBALI PETUGAS ================= */

    Route::get('/datakembali-petugas', [PetugasController::class, 'dataKembali'])
        ->name('petugas.datakembali');

    Route::get('/kembali-petugas', [PetugasController::class, 'kembali'])
        ->name('petugas.kembali');

    Route::post('/kembali-petugas', [PetugasController::class, 'storeKembali'])
        ->name('petugas.kembali.store');

    /* ================= ULASAN PETUGAS ================= */

    Route::get('/ulasan-petugas', [PetugasController::class, 'ulasan'])
        ->name('petugas.ulasan');

    Route::delete('/ulasan-petugas/{id}', [PetugasController::class, 'destroyUlasan'])
        ->name('petugas.ulasan.destroy');

});
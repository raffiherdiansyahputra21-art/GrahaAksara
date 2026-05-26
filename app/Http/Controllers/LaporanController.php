<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    // ================= LAPORAN PEMINJAMAN =================
    public function peminjaman()
    {
        $peminjamans = DB::table('peminjaman')
            ->join('users', 'peminjaman.user_id', '=', 'users.id')
            ->join('books', 'peminjaman.book_id', '=', 'books.id')
            ->select(
                'users.name as nama',
                'books.judul as judul_buku',
                'peminjaman.tanggal_pinjam',
                'peminjaman.tanggal_kembali',
                'peminjaman.status'
            )
            ->orderBy('peminjaman.created_at', 'desc')
            ->get();

        return view('datapeminjaman', compact('peminjamans'));
    }

    // ================= LAPORAN BUKU =================
    public function buku()
    {
        $peminjamans = DB::table('books')
            ->select(
                'judul as judul_buku',
                'penulis as nama',
                'created_at as tanggal_pinjam',
                DB::raw('NULL as tanggal_kembali'),
                DB::raw('"Tersedia" as status')
            )
            ->get();

        return view('datapeminjaman', compact('peminjamans'));
    }

    // ================= LAPORAN USER =================
    public function user()
    {
        $users = DB::table('users')
            ->select(
                'name',
                'email',
                'role',
                'created_at'
            )
            ->orderBy('created_at', 'desc')
            ->get();

        return view('datauser', compact('users'));
    }

    // ================= LAPORAN PENGEMBALIAN =================
    public function pengembalian()
    {
        $peminjamans = DB::table('peminjaman')
            ->join('users', 'peminjaman.user_id', '=', 'users.id')
            ->join('books', 'peminjaman.book_id', '=', 'books.id')
            ->select(
                'users.name as nama',
                'books.judul as judul_buku',
                'peminjaman.tanggal_pinjam',
                'peminjaman.tanggal_kembali',
                'peminjaman.status'
            )
            ->whereNotNull('peminjaman.tanggal_kembali')
            ->orderBy('peminjaman.tanggal_kembali', 'desc')
            ->get();

        return view('datapeminjaman', compact('peminjamans'));
    }
}
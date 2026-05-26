<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DataPengembalian extends Controller
{
    public function index()
    {
        $pengembalians = DB::table('peminjaman')
            ->join('users', 'peminjaman.user_id', '=', 'users.id')
            ->join('books', 'peminjaman.book_id', '=', 'books.id')
            ->select(
                'peminjaman.id',
                'users.name as nama',
                'books.judul as judul_buku',
                'peminjaman.tanggal_pinjam',
                'peminjaman.tanggal_kembali',
                'peminjaman.status'
            )
            ->whereNotNull('peminjaman.tanggal_kembali')
            ->orderBy('peminjaman.tanggal_kembali', 'desc')
            ->get();

        return view('datapengembalian', compact('pengembalians'));
    }
}
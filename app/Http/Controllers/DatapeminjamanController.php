<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DatapeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = DB::table('peminjaman')
                        ->join('users', 'peminjaman.user_id', '=', 'users.id')
                        ->join('books', 'peminjaman.book_id', '=', 'books.id')
                        ->select(
                            'peminjaman.*',
                            'users.name as nama',
                            'books.judul as judul_buku'
                        )
                        ->orderBy('peminjaman.created_at', 'desc')
                        ->get();

        return view('datapeminjaman', compact('peminjamans'));
    }
}
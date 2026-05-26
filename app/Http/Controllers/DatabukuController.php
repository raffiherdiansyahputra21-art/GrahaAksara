<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DatabukuController extends Controller
{
    public function index()
    {
        $bukus = DB::table('books')
            ->select(
                'judul',
                'penulis',
                'cover',
                'stok',
                'created_at as tanggal',
                DB::raw('SUM(CASE WHEN status = "tersedia" THEN 1 ELSE 0 END) as tersedia'),
                DB::raw('SUM(CASE WHEN status = "dipinjam" THEN 1 ELSE 0 END) as dipinjam')
            )
            ->groupBy('id', 'judul', 'penulis', 'cover', 'stok', 'created_at')
            ->get();

        return view('databuku', compact('bukus'));
    }
}
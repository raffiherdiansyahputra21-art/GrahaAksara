<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        return view('dash-admin', [

            // TOTAL BUKU
            'totalBuku' => Buku::count(),

            // TOTAL PEMINJAMAN
            'totalPeminjam' => Peminjaman::count(),

            // TOTAL USER
            'totalUser' => User::where('role', 'user')->count(),

            // TOTAL PETUGAS
            'totalPetugas' => User::where('role', 'petugas')->count(),

        ]);
    }
}
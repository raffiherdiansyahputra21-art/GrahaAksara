<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class UlasanController extends Controller
{
    public function index()
    {
        $ulasans = DB::table('ulasans')
            ->join('users', 'ulasans.user_id', '=', 'users.id')
            ->join('books', 'ulasans.book_id', '=', 'books.id')
            ->select(
                'ulasans.id',
                'users.name as nama',
                'books.judul as judul_buku',
                'ulasans.ulasan',
                'ulasans.created_at as tanggal'
            )
            ->orderBy('ulasans.created_at', 'desc')
            ->get();

        return view('ulasan', compact('ulasans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'ulasan'  => 'required|string|max:500',
        ]);

        // Cek apakah sudah pernah ulasan buku ini
        $sudah = DB::table('ulasans')
            ->where('user_id', Auth::id())
            ->where('book_id', $request->book_id)
            ->exists();

        if ($sudah) {
            return back()->with('error', 'Anda sudah memberikan ulasan untuk buku ini.');
        }

        DB::table('ulasans')->insert([
            'user_id'    => Auth::id(),
            'book_id'    => $request->book_id,
            'ulasan'     => $request->ulasan,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Ulasan berhasil dikirim!');
    }

    public function destroy($id)
    {
        DB::table('ulasans')->where('id', $id)->delete();

        return redirect('/ulasan')->with('success', 'Ulasan berhasil dihapus.');
    }
}
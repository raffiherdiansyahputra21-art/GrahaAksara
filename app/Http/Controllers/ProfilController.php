<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ProfilController extends Controller
{
    /* ================= HALAMAN PROFIL ================= */

    public function index()
    {
        $peminjaman = DB::table('peminjaman')
                        ->join('books', 'peminjaman.book_id', '=', 'books.id')
                        ->where('peminjaman.user_id', Auth::id())
                        ->select(
                            'peminjaman.*',
                            'books.judul',
                            'books.cover',
                            'books.penulis',
                            'books.isbn',
                            'books.kategori'
                        )
                        ->orderBy('peminjaman.created_at', 'desc')
                        ->get();

        return view('profil', compact('peminjaman'));
    }

    /* ================= HALAMAN PROFIL 1 (KOLEKSI) ================= */

    public function koleksi()
    {
        $peminjaman = DB::table('peminjaman')
                        ->join('books', 'peminjaman.book_id', '=', 'books.id')
                        ->where('peminjaman.user_id', Auth::id())
                        ->select(
                            'peminjaman.*',
                            'books.judul',
                            'books.cover',
                            'books.penulis',
                            'books.isbn',
                            'books.kategori'
                        )
                        ->orderBy('peminjaman.created_at', 'desc')
                        ->get();

        $favorit = DB::table('favorit')
                     ->join('books', 'favorit.book_id', '=', 'books.id')
                     ->where('favorit.user_id', Auth::id())
                     ->select('books.*')
                     ->get();

        return view('profil1', compact('peminjaman', 'favorit'));
    }

    /* ================= HALAMAN PROFIL 2 ================= */

    public function profil2()
    {
        $peminjaman = DB::table('peminjaman')
                        ->join('books', 'peminjaman.book_id', '=', 'books.id')
                        ->where('peminjaman.user_id', Auth::id())
                        ->select(
                            'peminjaman.*',
                            'books.judul',
                            'books.cover',
                            'books.penulis',
                            'books.isbn',
                            'books.kategori'
                        )
                        ->orderBy('peminjaman.created_at', 'desc')
                        ->get();

        return view('profil2', compact('peminjaman'));
    }

    /* ================= UPDATE PROFIL ================= */

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'lokasi'   => 'nullable|string|max:255',
            'password' => 'nullable|min:6',
        ]);

        $user->name   = $request->name;
        $user->email  = $request->email;
        $user->lokasi = $request->lokasi;

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        $user->save();

        return redirect()->route('profil')
                         ->with('success', 'Profil berhasil diperbarui!');
    }

    /* ================= TOGGLE FAVORIT ================= */

    public function toggleFavorit(Request $request)
    {
        $userId = Auth::id();
        $bookId = $request->book_id;

        $exists = DB::table('favorit')
                    ->where('user_id', $userId)
                    ->where('book_id', $bookId)
                    ->first();

        if ($exists) {
            DB::table('favorit')
                ->where('user_id', $userId)
                ->where('book_id', $bookId)
                ->delete();
            return response()->json(['status' => 'removed']);
        } else {
            DB::table('favorit')->insert([
                'user_id'    => $userId,
                'book_id'    => $bookId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            return response()->json(['status' => 'added']);
        }
    }

    /* ================= KEMBALIKAN BUKU ================= */

    public function kembalikan($id)
    {
        DB::table('peminjaman')
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->update([
                'status'     => 'menunggu_kembali',
                'updated_at' => now(),
            ]);

        return redirect()->back()
                         ->with('success', 'Permintaan pengembalian dikirim.');
    }

    /* ================= KONFIRMASI KEMBALI (ADMIN) ================= */

    public function konfirmasiKembali($id)
    {
        DB::table('peminjaman')
            ->where('id', $id)
            ->update([
                'status'     => 'dikembalikan',
                'updated_at' => now(),
            ]);

        return redirect()->back()
                         ->with('success', 'Pengembalian berhasil dikonfirmasi.');
    }
}
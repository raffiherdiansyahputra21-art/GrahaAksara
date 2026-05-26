<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    /* ================= HALAMAN PINJAM ================= */

    public function index()
    {
        $books = DB::table('books')->get();

        // Ambil ID buku yang sudah difavoritkan user yang login
        $favoritIds = Auth::check()
            ? DB::table('favorit')->where('user_id', Auth::id())->pluck('book_id')->toArray()
            : [];

        return view('pinjam', compact('books', 'favoritIds'));
    }

    /* ================= SIMPAN PEMINJAMAN ================= */

    public function store(Request $request)
    {
        DB::table('peminjaman')->insert([

            'user_id'         => Auth::id(),
            'book_id'         => $request->book_id,
            'nama_peminjam'   => $request->nama_peminjam,
            'tanggal_pinjam'  => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'alamat'          => $request->alamat,
            'status'          => 'menunggu',

            'created_at'      => now(),
            'updated_at'      => now(),

        ]);

        return redirect()

                ->route('profil')

                ->with('success', 'Buku berhasil dipinjam!');
    }

    /* ================= PEMINJAMAN ADMIN ================= */

    public function adminIndex()
    {
        $peminjaman = DB::table('peminjaman')

            ->join('users', 'peminjaman.user_id', '=', 'users.id')

            ->join('books', 'peminjaman.book_id', '=', 'books.id')

            ->select(
                'peminjaman.*',
                'users.name as nama_user',
                'books.judul as judul_buku'
            )

            ->orderBy('peminjaman.created_at', 'desc')

            ->get();

        return view('peminjaman-admin', compact('peminjaman'));
    }

    /* ================= TERIMA PEMINJAMAN ================= */

    public function terima($id)
    {
        DB::table('peminjaman')

            ->where('id', $id)

            ->update([

                'status'     => 'diterima',
                'updated_at' => now(),

            ]);

        return redirect('/peminjaman-admin')

                ->with('success', 'Peminjaman diterima.');
    }

    /* ================= TOLAK PEMINJAMAN ================= */

    public function tolak($id)
    {
        DB::table('peminjaman')

            ->where('id', $id)

            ->update([

                'status'     => 'ditolak',
                'updated_at' => now(),

            ]);

        return redirect('/peminjaman-admin')

                ->with('success', 'Peminjaman ditolak.');
    }

    /* ================= KEMBALIKAN BUKU ================= */

    public function kembalikan($id)
    {
        DB::table('peminjaman')

            ->where('id', $id)

            ->update([

                'status'     => 'dikembalikan',
                'updated_at' => now(),

            ]);

        return redirect()

                ->back()

                ->with('success', 'Buku berhasil dikembalikan.');
    }

    /* ================= HALAMAN PENGEMBALIAN ================= */

    public function pengembalian()
    {
        $pengembalian = DB::table('peminjaman')

            ->join('users', 'peminjaman.user_id', '=', 'users.id')

            ->join('books', 'peminjaman.book_id', '=', 'books.id')

            ->select(
                'peminjaman.*',
                'users.name as user',
                'books.judul as buku'
            )

            ->where('peminjaman.status', 'dikembalikan')

            ->orderBy('peminjaman.updated_at', 'desc')

            ->get();

        return view(
            'admin.pengembalian',
            compact('pengembalian')
        );
    }

    /* ================= HAPUS DATA PENGEMBALIAN ================= */

    public function hapusPengembalian($id)
    {
        DB::table('peminjaman')

            ->where('id', $id)

            ->delete();

        return redirect('/pengembalian')

                ->with(
                    'success',
                    'Data pengembalian berhasil dihapus.'
                );
    }
}
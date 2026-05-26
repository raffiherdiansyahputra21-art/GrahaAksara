<?php

namespace App\Http\Controllers;

use App\Models\Petugas;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PetugasController extends Controller
{
    public function index()
    {
        $petugas = Petugas::where('role', 'petugas')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('kelolapetugas', compact('petugas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'status'   => 'required|in:aktif,nonaktif',
        ]);

        Petugas::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'petugas',
            'status'   => $request->status,
        ]);

        return redirect('/kelolapetugas')
            ->with('success', 'Petugas berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $petugas = Petugas::findOrFail($id);

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => ['required', 'email', Rule::unique('users', 'email')->ignore($id)],
            'password' => 'nullable|min:6',
            'status'   => 'required|in:aktif,nonaktif',
        ]);

        $data = [
            'name'   => $request->name,
            'email'  => $request->email,
            'status' => $request->status,
        ];

        if (!empty($request->password)) {
            $data['password'] = Hash::make($request->password);
        }

        $petugas->update($data);

        return redirect('/kelolapetugas')
            ->with('success', 'Data petugas berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $petugas = Petugas::findOrFail($id);
        $petugas->delete();

        return redirect('/kelolapetugas')
            ->with('success', 'Petugas berhasil dihapus.');
    }

    // ================= DASHBOARD =================

    public function dashboard()
    {
        $totalBuku     = DB::table('books')->count();
        $totalPeminjam = DB::table('peminjaman')->count();
        $totalUser     = DB::table('users')->count();
        $totalPetugas  = DB::table('users')
            ->where('role', 'petugas')
            ->count();

        return view('dash-petugas', compact(
            'totalBuku',
            'totalPeminjam',
            'totalUser',
            'totalPetugas'
        ));
    }

    // ================= BUKU =================

    public function buku()
    {
        $books = DB::table('books')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('buku-petugas', compact('books'));
    }

    // ================= PEMINJAMAN =================

    public function pinjam()
    {
        $peminjaman = DB::table('peminjaman')
            ->join('users', 'peminjaman.user_id', '=', 'users.id')
            ->join('books', 'peminjaman.book_id', '=', 'books.id')
            ->select(
                'peminjaman.*',
                'users.name as nama',
                'books.judul as judul_buku'
            )
            ->orderBy('peminjaman.created_at', 'desc')
            ->get();

        return view('pinjam-petugas', compact('peminjaman'));
    }

    public function terimaPinjam($id)
    {
        $peminjaman = DB::table('peminjaman')
            ->where('id', $id)
            ->first();

        if (!$peminjaman) {
            return redirect()->back()
                ->with('error', 'Data peminjaman tidak ditemukan.');
        }

        DB::table('peminjaman')
            ->where('id', $id)
            ->update([
                'status' => 'diterima',
                'updated_at' => now()
            ]);

        DB::table('books')
            ->where('id', $peminjaman->book_id)
            ->decrement('stok', 1);

        return redirect()->back()
            ->with('success', 'Peminjaman berhasil diterima.');
    }

    public function dataPinjam()
    {
        $peminjaman = DB::table('peminjaman')
            ->join('users', 'peminjaman.user_id', '=', 'users.id')
            ->join('books', 'peminjaman.book_id', '=', 'books.id')
            ->select(
                'peminjaman.*',
                'users.name as nama',
                'books.judul as judul_buku'
            )
            ->orderBy('peminjaman.created_at', 'desc')
            ->get();

        return view('datapinjam-petugas', compact('peminjaman'));
    }

    // ================= PENGEMBALIAN =================

    public function kembali()
    {
        $peminjaman = DB::table('peminjaman')
            ->join('users', 'peminjaman.user_id', '=', 'users.id')
            ->join('books', 'peminjaman.book_id', '=', 'books.id')
            ->select(
                'peminjaman.*',
                'users.name as nama',
                'books.judul as judul_buku'
            )

            // STATUS DIGANTI
            ->where('peminjaman.status', 'menunggu')

            ->orderBy('peminjaman.created_at', 'desc')
            ->get();

        return view('kembali-petugas', compact('peminjaman'));
    }

    public function dataKembali()
    {
        $peminjaman = DB::table('peminjaman')
            ->join('users', 'peminjaman.user_id', '=', 'users.id')
            ->join('books', 'peminjaman.book_id', '=', 'books.id')
            ->select(
                'peminjaman.*',
                'users.name as nama',
                'books.judul as judul_buku'
            )
            ->where('peminjaman.status', 'dikembalikan')
            ->orderBy('peminjaman.created_at', 'desc')
            ->get();

        return view('datakembali-petugas', compact('peminjaman'));
    }

    // ================= ULASAN =================

    public function ulasan()
    {
        $ulasans = DB::table('ulasans')
            ->join('users', 'ulasans.user_id', '=', 'users.id')
            ->join('books', 'ulasans.book_id', '=', 'books.id')
            ->select(
                'ulasans.*',
                'users.name as nama',
                'books.judul as judul_buku'
            )
            ->orderBy('ulasans.created_at', 'desc')
            ->get();

        return view('ulasan-petugas', compact('ulasans'));
    }

    public function destroyUlasan($id)
    {
        DB::table('ulasans')
            ->where('id', $id)
            ->delete();

        return redirect()->route('petugas.ulasan')
            ->with('success', 'Ulasan berhasil dihapus.');
    }
}
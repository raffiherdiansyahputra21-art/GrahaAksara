<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;

class PengembalianController extends Controller
{
    /**
     * Halaman pengembalian admin
     */
    public function pengembalian()
    {
        // Ambil data yang statusnya menunggu pengembalian (user sudah mengajukan)
        $pengembalian = Peminjaman::where('status', 'menunggu_kembali')
            ->with(['user:id,name', 'book:id,judul,penulis'])
            ->orderBy('id', 'desc')
            ->get();

        return view('pengembalian', compact('pengembalian'));
    }

    /**
     * Konfirmasi buku dikembalikan
     */
    public function konfirmasiKembali($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        // Status jadi dikembalikan
        $peminjaman->status = 'dikembalikan';

        $peminjaman->save();

        return redirect()->back()
            ->with('success', 'Buku berhasil dikembalikan.');
    }

    /**
     * Tolak pengembalian
     */
    public function tolak($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        // Kembali jadi diterima (masih dipinjam)
        $peminjaman->status = 'diterima';

        $peminjaman->save();

        return redirect()->back()
            ->with('success', 'Pengembalian ditolak. Status buku kembali ke "Dipinjam".');
    }

    /**
     * Hapus data
     */
    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $peminjaman->delete();

        return redirect()->back()
            ->with('success', 'Data berhasil dihapus.');
    }
}
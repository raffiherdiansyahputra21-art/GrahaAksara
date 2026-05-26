<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Http\Requests\KategoriRequest;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    /**
     * Tampilkan daftar kategori + jumlah buku tiap kategori.
     */
    public function index(Request $request)
    {
        $search = $request->get('search');

        $kategoris = Kategori::withCount('buku')
            ->when($search, fn($q) => $q->where('nama', 'like', "%{$search}%"))
            ->orderBy('nama')
            ->paginate(5)
            ->withQueryString();

        return view('kategori.index', compact('kategoris', 'search'));
    }

    /**
     * Simpan kategori baru ke database.
     */
    public function store(KategoriRequest $request)
    {
        Kategori::create($request->validated());

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan!');
    }

    /**
     * Ambil data kategori untuk modal edit (response JSON).
     */
    public function show(Kategori $kategori)
    {
        return response()->json($kategori);
    }

    /**
     * Update kategori di database.
     */
    public function update(KategoriRequest $request, Kategori $kategori)
    {
        $oldNama = $kategori->nama;
        $newNama = $request->validated()['nama'];

        $kategori->update($request->validated());

        // Sinkronisasi kolom kategori di tabel books
        if ($oldNama !== $newNama) {
            \App\Models\Buku::where('kategori', $oldNama)
                ->update(['kategori' => $newNama]);
        }

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil diperbarui!');
    }

    /**
     * Hapus kategori dari database.
     */
    public function destroy(Kategori $kategori)
    {
        $jumlahBuku = \App\Models\Buku::where('kategori', $kategori->nama)->count();

        if ($jumlahBuku > 0) {
            return redirect()->route('kategori.index')
                ->with('error', "Kategori \"{$kategori->nama}\" tidak bisa dihapus karena masih memiliki {$jumlahBuku} buku.");
        }

        $kategori->delete();

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil dihapus!');
    }
}
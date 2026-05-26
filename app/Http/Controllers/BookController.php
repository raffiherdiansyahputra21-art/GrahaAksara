<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;

class BookController extends Controller
{
    public function index()
    {
        $books = Buku::orderBy('judul')->get();
        return view('kelolabuku', compact('books'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'cover' => 'nullable|string|max:1000',
        ]);

        Buku::create([
            'judul' => $data['judul'],
            'penulis' => $data['penulis'],
            'cover' => $data['cover'] ?? null,
            'status' => 'tersedia',
        ]);

        return redirect()->route('kelolabuku')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'cover' => 'nullable|string|max:1000',
        ]);

        $buku->update($data);

        return redirect()->route('kelolabuku')->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $buku = Buku::find($id);
        if ($buku) {
            $buku->delete();
        }

        return redirect()->route('kelolabuku')->with('success', 'Buku berhasil dihapus.');
    }
}

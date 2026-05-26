<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::latest()->get();

        return view('kelolabuku', compact('books'));
    }

    public function store(Request $request)
    {
        Book::create([
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'gambar' => $request->gambar,
        ]);

        return redirect()->back();
    }

    public function destroy($id)
    {
        Book::findOrFail($id)->delete();

        return redirect()->back();
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    // Tampilkan daftar buku
    public function index()
    {
        $books = Book::all(); // Ambil semua data buku
        return view('layouts.catalog', compact('books'));
    }

    // Tampilkan form untuk tambah buku
    public function create()
    {
        return view('layouts.katalog.add');
    }

    // Simpan buku baru
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'required|string|max:255',
            'year' => 'required|integer',
            'category' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
        ]);

        Book::create($request->all()); // Simpan data buku

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    // Tampilkan detail buku
    public function show($id)
    {
        $book = Book::findOrFail($id); // Cari buku berdasarkan ID
        return view('layouts.detail', compact('book'));
    }

    // Tampilkan form edit buku
    public function edit($id)
    {
        $book = Book::findOrFail($id); // Cari buku berdasarkan ID
        return view('layouts.katalog.edit', compact('book'));
    }

    // Update data buku
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'required|string|max:255',
            'year' => 'required|integer',
            'category' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
        ]);

        $book = Book::findOrFail($id);
        $book->update($request->all()); // Update data buku

        return redirect()->route('books.index')->with('success', 'Buku berhasil diperbarui.');
    }

    // Hapus buku
    public function destroy($id)
    {
        $book = Book::findOrFail($id);
        $book->delete(); // Hapus data buku

        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus.');
    }
}

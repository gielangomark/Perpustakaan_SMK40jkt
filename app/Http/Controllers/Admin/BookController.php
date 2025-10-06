<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    /**
     * Fungsi privat untuk mendapatkan daftar kategori yang konsisten.
     */
    private function getCategories()
    {
        return ['Novel', 'Sejarah', 'Teknologi', 'Keuangan', 'Buku Anak', 'Pengembangan Diri'];
    }

    /**
     * Menampilkan daftar semua buku.
     */
    public function index()
    {
        $books = Book::latest()->paginate(10);
        return view('admin.books.index', compact('books'));
    }

    /**
     * Menampilkan form untuk membuat buku baru.
     */
    public function create()
    {
        $categories = $this->getCategories();
        return view('admin.books.create', compact('categories'));
    }

    /**
     * Menyimpan buku baru ke database.
     */
    public function store(Request $request)
    {
        // [PERBAIKAN] Menggunakan $request->validate()
        $validatedData = $request->validate([
            'title'     => 'required|string|min:3',
            'author'    => 'required|string|min:3',
            'publisher' => 'nullable|string',
            'year'      => 'nullable|integer|min:1000|max:'.date('Y'),
            'category'  => ['nullable', 'string', Rule::in($this->getCategories())],
            'sinopsis'  => 'nullable|string',
            'stock'     => 'required|integer|min:0',
            'image'     => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validatedData['image_path'] = $request->file('image')->store('books', 'public');
        }

        Book::create($validatedData);

        return redirect()->route('admin.books.index')->with('success', 'Buku baru berhasil ditambahkan!');
    }

    /**
     * Menampilkan form untuk mengedit buku.
     */
    public function edit(Book $book)
    {
        $categories = $this->getCategories();
        return view('admin.books.edit', compact('book', 'categories'));
    }

    /**
     * Memperbarui data buku di database.
     */
    public function update(Request $request, Book $book)
    {
        // [PERBAIKAN] Menggunakan $request->validate()
        $validatedData = $request->validate([
            'title'     => 'required|string|min:3',
            'author'    => 'required|string|min:3',
            'publisher' => 'nullable|string',
            'year'      => 'nullable|integer|min:1000|max:'.date('Y'),
            'category'  => ['nullable', 'string', Rule::in($this->getCategories())],
            'sinopsis'  => 'nullable|string',
            'stock'     => 'required|integer|min:0',
            'image'     => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($book->image_path) {
                Storage::disk('public')->delete($book->image_path);
            }
            $validatedData['image_path'] = $request->file('image')->store('books', 'public');
        }

        $book->update($validatedData);

        return redirect()->route('admin.books.index')->with('success', 'Data buku berhasil diperbarui!');
    }

    /**
     * Menghapus buku dari database.
     */
    public function destroy(Book $book)
    {
        if ($book->image_path) {
            Storage::disk('public')->delete($book->image_path);
        }

        $book->delete();

        return redirect()->route('admin.books.index')->with('success', 'Data buku berhasil dihapus!');
    }
}
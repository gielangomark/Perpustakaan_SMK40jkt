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
    // Tambahkan 'Pengembangan Diri' di sini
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
        $this->validate($request, [
            'title'     => 'required|string|min:3',
            'author'    => 'required|string|min:3',
            'publisher' => 'nullable|string',
            'year'      => 'nullable|integer|min:1000|max:'.date('Y'),
            'category'  => ['nullable', 'string', Rule::in($this->getCategories())],
            'sinopsis'  => 'nullable|string',
            'image'     => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('books', 'public');
        }

        Book::create([
            'title'      => $request->title,
            'author'     => $request->author,
            'publisher'  => $request->publisher,
            'year'       => $request->year,
            'category'   => $request->category,
            'sinopsis'   => $request->sinopsis,
            'image_path' => $imagePath,
        ]);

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
        // 1. Validasi input menggunakan cara modern
        $validatedData = $request->validate([
            'title'     => 'required|string|min:3',
            'author'    => 'required|string|min:3',
            'publisher' => 'nullable|string',
            'year'      => 'nullable|integer|min:1000|max:'.date('Y'),
            'category'  => ['nullable', 'string', Rule::in($this->getCategories())],
            'sinopsis'  => 'nullable|string',
            'status'    => 'required|in:Tersedia,Dipinjam',
            'image'     => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // 2. Cek dan proses gambar baru jika ada
        if ($request->hasFile('image')) {
            // Hapus gambar lama dari storage
            if ($book->image_path) {
                Storage::disk('public')->delete($book->image_path);
            }
            // Simpan gambar baru dan tambahkan path-nya ke data
            $validatedData['image_path'] = $request->file('image')->store('books', 'public');
        }

        // 3. Update record buku dengan data yang sudah tervalidasi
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
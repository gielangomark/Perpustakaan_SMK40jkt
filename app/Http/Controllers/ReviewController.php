<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookLoan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, Book $book)
    {
        // 1. Validasi input dari form
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:10',
        ]);

        // 2. Cek apakah pengguna berhak memberikan ulasan
        // Syarat: Pernah meminjam DAN sudah mengembalikan buku ini
        $isEligible = BookLoan::where('user_id', Auth::id())
            ->where('book_id', $book->id)
            ->where('status', 'DIKEMBALIKAN')
            ->exists();

        if (!$isEligible) {
            return back()->with('error', 'Anda hanya bisa mereview buku yang sudah selesai Anda pinjam.');
        }

        // 3. Simpan ulasan ke database. `updateOrCreate` akan membuat ulasan baru
        // atau memperbarui ulasan lama jika user ingin mengubah review-nya.
        $review = $book->reviews()->updateOrCreate(
            [
                'user_id' => Auth::id(), // Kunci untuk mencari
            ],
            [
                'rating' => $request->rating, // Data yang diisi/diupdate
                'comment' => $request->comment,
            ]
        );

        // 4. Hitung ulang dan simpan rating rata-rata di tabel buku
        $book->average_rating = $book->reviews()->avg('rating');
        $book->reviews_count = $book->reviews()->count();
        $book->save();

        return back()->with('success', 'Terima kasih, ulasan Anda berhasil disimpan!');
    }
}
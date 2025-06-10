<?php
namespace App\Http\Controllers;
use App\Models\Book;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function store(Request $request, Book $book)
    {
        // Cek apakah buku statusnya dipinjam, jika tidak, tidak bisa di-booking
        if ($book->status !== 'Dipinjam') {
            return back()->with('error', 'Buku ini tersedia dan tidak perlu di-booking.');
        }

        // Cek apakah user sudah pernah booking buku ini
        $existingBooking = Booking::where('book_id', $book->id)
                                  ->where('user_id', Auth::id())
                                  ->exists();

        if ($existingBooking) {
            return back()->with('error', 'Anda sudah berada dalam antrian booking untuk buku ini.');
        }

        // Buat record booking baru
        Booking::create([
            'user_id' => Auth::id(),
            'book_id' => $book->id,
        ]);

        return back()->with('success', 'Anda berhasil melakukan booking. Anda akan berada di antrian pertama saat buku dikembalikan.');
    }
}
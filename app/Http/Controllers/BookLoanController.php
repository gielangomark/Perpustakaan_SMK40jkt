<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Booking; // <-- Penting untuk logika booking
use App\Models\BookLoan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookLoanController extends Controller
{
    /**
     * Menampilkan daftar peminjaman aktif untuk admin.
     */
    public function index()
    {
        $activeLoans = BookLoan::with(['user', 'book'])
                                ->where('status', 'DIPINJAM')
                                ->latest()
                                ->paginate(10);

        return view('admin.loans.index', compact('activeLoans'));
    }

    /**
     * Menyimpan data peminjaman baru.
     */
    public function store(Request $request, Book $book)
    {
        if ($book->status !== 'Tersedia') {
            return back()->with(['error' => 'Buku ini sedang tidak tersedia untuk dipinjam.']);
        }

        $existingLoan = BookLoan::where('book_id', $book->id)
                                ->where('user_id', Auth::id())
                                ->where('status', 'DIPINJAM')
                                ->exists();

        if ($existingLoan) {
            return back()->with(['error' => 'Anda sudah meminjam buku ini dan belum mengembalikannya.']);
        }

        BookLoan::create([
            'user_id'       => Auth::id(),
            'book_id'       => $book->id,
            'borrowed_at'   => now(),
        ]);

        $book->update(['status' => 'Dipinjam']);

        return back()->with(['success' => 'Buku berhasil dipinjam!']);
    }

    /**
     * Memproses pengembalian buku oleh Admin.
     */
    public function returnBook(BookLoan $loan)
    {
        // 1. Selesaikan peminjaman saat ini
        $loan->update([
            'status'      => 'DIKEMBALIKAN',
            'returned_at' => now(),
        ]);

        $book = $loan->book;

        // 2. Cek apakah ada antrian booking untuk buku ini
        $nextBooking = Booking::where('book_id', $book->id)->oldest()->first();

        // 3. JIKA ADA antrian booking...
        if ($nextBooking) {
            // Buatkan peminjaman baru untuk user selanjutnya di antrian
            BookLoan::create([
                'user_id'     => $nextBooking->user_id,
                'book_id'     => $book->id,
                'borrowed_at' => now(),
                'status'      => 'DIPINJAM',
            ]);

            // Hapus data booking yang sudah diproses agar antrian maju
            $nextBooking->delete();

            // Status buku tetap 'Dipinjam', tidak perlu diubah.
            return back()->with('success', 'Buku berhasil dikembalikan dan otomatis dipinjamkan ke pem-booking selanjutnya.');
        } 
        // 4. JIKA TIDAK ADA antrian booking...
        else {
            // Baru ubah status buku menjadi 'Tersedia'
            $book->update(['status' => 'Tersedia']);

            return back()->with('success', 'Buku telah berhasil dikembalikan dan sekarang tersedia.');
        }
    }
}
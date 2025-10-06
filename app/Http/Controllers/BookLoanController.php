<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Booking;
use App\Models\BookLoan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BookLoanController extends Controller
{
    public function index()
    {
        $activeLoans = BookLoan::with(['user', 'book'])->where('status', 'DIPINJAM')->latest()->paginate(10);
        return view('admin.loans.index', compact('activeLoans'));
    }

    public function create(Book $book)
    {
        if ($book->status !== 'Tersedia') {
            return back()->with('error', 'Buku ini sedang tidak tersedia untuk dipinjam.');
        }
        return view('user.borrow_form', compact('book'));
    }

    public function store(Request $request, Book $book)
    {
        $request->validate(['due_date' => 'required|date|after_or_equal:today']);
        
        if (!$book->isAvailable()) {
            return back()->with('error', 'Maaf, stok buku ini sedang habis.');
        }

        BookLoan::create([
            'user_id'       => Auth::id(),
            'book_id'       => $book->id,
            'borrowed_at'   => now(),
            'due_date'      => $request->due_date,
        ]);

        $book->decrement('stock');
        $book->updateStatusBasedOnStock();
        
        return redirect()->route('user.history')->with('success', 'Buku berhasil dipinjam!');
    }

    public function returnBook(BookLoan $loan)
    {
        $loan->update(['status' => 'DIKEMBALIKAN', 'returned_at' => now()]);
        $book = $loan->book;
        
        // Increment stock when book is returned
        $book->increment('stock');
        
        $nextBooking = Booking::where('book_id', $book->id)->oldest()->first();

        if ($nextBooking) {
            $book->update(['status' => 'Dipesan']);
            return back()->with('success', 'Buku dikembalikan & statusnya sekarang Dipesan.');
        } 
        
        $book->updateStatusBasedOnStock();
        return back()->with('success', 'Buku telah berhasil dikembalikan.');
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookLoan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['user', 'book'])->latest()->paginate(10);
        return view('admin.bookings.index', compact('bookings'));
    }

    public function approve(Request $request, Booking $booking)
    {
        // Validasi input dari admin
        $request->validate(['due_date' => 'required|date|after_or_equal:today']);

        if ($booking->book->status !== 'Dipesan') {
            return back()->with('error', 'Booking ini tidak bisa disetujui karena status buku bukan Dipesan.');
        }

        BookLoan::create([
            'user_id'       => $booking->user_id,
            'book_id'       => $booking->book_id,
            'borrowed_at'   => now(),
            'due_date'      => Carbon::parse($request->due_date),
        ]);

        $booking->book->update(['status' => 'Dipinjam']);
        $booking->delete();

        return back()->with('success', 'Booking disetujui dan peminjaman telah dicatat.');
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookLoan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // --- Statistik Kartu Utama (tetap sama) ---
        $totalBooks = Book::count();
        $availableBooks = Book::where('status', 'Tersedia')->count();
        $borrowedBooks = BookLoan::where('status', 'DIPINJAM')->count();
        $totalUsers = User::where('is_admin', false)->count();

        // --- [DATA BARU] Untuk Grafik Peminjaman 7 Hari Terakhir ---
        $loans_data = BookLoan::select(
                DB::raw('DATE(borrowed_at) as date'),
                DB::raw('count(*) as count')
            )
            ->where('borrowed_at', '>=', Carbon::now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();
        
        // Siapkan array untuk label (tanggal) dan data (jumlah)
        $loan_labels = [];
        $loan_counts = [];
        // Isi dengan 0 untuk 7 hari terakhir
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('d M');
            $loan_labels[] = $date;
            $loan_counts[$date] = 0;
        }
        // Timpa dengan data dari database
        foreach ($loans_data as $data) {
            $date = Carbon::parse($data->date)->format('d M');
            $loan_counts[$date] = $data->count;
        }


        // --- [DATA BARU] Untuk Buku Populer (tetap sama) ---
        $popularBooks = Book::select('title', DB::raw('count(book_loans.id) as total_loans'))
            ->join('book_loans', 'books.id', '=', 'book_loans.book_id')
            ->groupBy('books.id', 'books.title')
            ->orderByDesc('total_loans')
            ->limit(5)
            ->get();

        // Kirim semua data ke view
        return view('admin.dashboard', compact(
            'totalBooks', 
            'availableBooks', 
            'borrowedBooks', 
            'totalUsers',
            'popularBooks',
            'loan_labels', // Kirim data label chart
            'loan_counts'  // Kirim data jumlah chart
        ));
    }
}
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Book;
use Illuminate\Support\Facades\Auth;

// Panggil semua controller yang akan kita gunakan di file ini
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\BookLoanController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\UserPageController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| File ini berisi semua rute atau "alamat URL" untuk aplikasi Anda.
*/

// --- ROUTE UNTUK PUBLIK (Bisa diakses semua orang) ---

Route::get('/', function (Request $request) {
    $query = Book::query();
    $search = $request->input('search');
    $selectedCategory = $request->input('category');

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('title', 'like', '%' . $search . '%')
              ->orWhere('author', 'like', '%' . $search . '%');
        });
    }

    if ($selectedCategory) {
        $query->where('category', $selectedCategory);
    }

    $books = $query->latest()->paginate(8)->withQueryString();
    $categories = Book::select('category')->whereNotNull('category')->distinct()->pluck('category');

    return view('home', compact('books', 'search', 'selectedCategory', 'categories'));
})->name('home');

Route::get('/buku/{book}', function (Book $book) {
    $book->load('reviews.user');
    $canReview = false;
    if (auth()->check()) {
        $isEligible = auth()->user()->bookLoans()->where('book_id', $book->id)->where('status', 'DIKEMBALIKAN')->exists();
        if ($isEligible) {
            $hasReviewed = auth()->user()->reviews()->where('book_id', $book->id)->exists();
            if (!$hasReviewed) {
                $canReview = true;
            }
        }
    }
    $userReview = auth()->check() ? $book->reviews()->where('user_id', auth()->id())->first() : null;
    return view('buku.detail', compact('book', 'canReview', 'userReview'));
})->name('buku.detail');


// --- ROUTE UNTUK PENGGUNA YANG SUDAH LOGIN ---
Route::middleware('auth')->group(function() {
    // Dashboard akan otomatis mengarahkan user berdasarkan rolenya
    Route::get('/dashboard', function () {
        if (Auth::user()->is_admin) {
            return redirect()->route('admin.dashboard');
        }
        return view('dashboard_user');
    })->name('dashboard');

    // Halaman khusus pengguna
    Route::get('/peminjaman-saya', [UserPageController::class, 'history'])->name('user.history');
    Route::get('/books/{book}/borrow', [BookLoanController::class, 'create'])->name('books.borrow.form');
    
    // Aksi-aksi pengguna
    Route::post('/books/{book}/borrow', [BookLoanController::class, 'store'])->name('books.borrow');
    Route::post('/books/{book}/booking', [BookingController::class, 'store'])->name('books.booking');
    Route::post('/books/{book}/reviews', [ReviewController::class, 'store'])->name('reviews.store');

    // Route untuk Halaman Profil (yang dibuat oleh Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo.update');
});


// --- ROUTE KHUSUS ADMIN ---
Route::prefix('admin')->middleware(['auth', 'is_admin'])->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('books', BookController::class);
    Route::get('/loans', [BookLoanController::class, 'index'])->name('loans.index');
    Route::patch('/loans/{loan}/return', [BookLoanController::class, 'returnBook'])->name('loans.return');
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class)->only(['index', 'show']);
    Route::get('/bookings', [\App\Http\Controllers\Admin\BookingController::class, 'index'])->name('bookings.index');
    Route::post('/bookings/{booking}/approve', [\App\Http\Controllers\Admin\BookingController::class, 'approve'])->name('bookings.approve');
    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::post('/bookings/{booking}/approve', [AdminBookingController::class, 'approve'])->name('bookings.approve');
});


// --- ROUTE AUTENTIKASI DARI BREEZE ---
// Memuat route untuk login, register, logout, dll.
require __DIR__.'/auth.php';
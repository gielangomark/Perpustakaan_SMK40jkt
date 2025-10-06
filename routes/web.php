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
    if (Auth::check()) {
        $isEligible = Auth::user()->bookLoans()->where('book_id', $book->id)->where('status', 'DIKEMBALIKAN')->exists();
        if ($isEligible) {
            $hasReviewed = Auth::user()->reviews()->where('book_id', $book->id)->exists();
            if (!$hasReviewed) {
                $canReview = true;
            }
        }
    }
    $userReview = Auth::check() ? $book->reviews()->where('user_id', Auth::id())->first() : null;
    return view('buku.detail', compact('book', 'canReview', 'userReview'));
})->name('buku.detail');


// --- ROUTE UNTUK PENGGUNA YANG SUDAH LOGIN ---
Route::middleware(['auth', 'blocked'])->group(function() {
    // Dashboard akan otomatis mengarahkan user berdasarkan rolenya
    Route::get('/dashboard', function () {
        if (Auth::user()->is_admin || Auth::user()->is_penjaga) {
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


// --- ROUTE KHUSUS ADMIN & PENJAGA ---
Route::prefix('admin')->middleware(['auth', 'blocked', 'admin.or.penjaga'])->group(function () {
    // Route yang bisa diakses admin dan penjaga
    Route::group([], function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('/books', [BookController::class, 'index'])->name('admin.books.index');
        Route::get('/books/create', [BookController::class, 'create'])->name('admin.books.create');
        Route::post('/books', [BookController::class, 'store'])->name('admin.books.store');
        Route::get('/books/{book}/edit', [BookController::class, 'edit'])->name('admin.books.edit');
        Route::put('/books/{book}', [BookController::class, 'update'])->name('admin.books.update');
        Route::get('/loans', [BookLoanController::class, 'index'])->name('admin.loans.index');
        Route::patch('/loans/{loan}/return', [BookLoanController::class, 'returnBook'])->name('admin.loans.return');
        Route::get('/bookings', [AdminBookingController::class, 'index'])->name('admin.bookings.index');
        Route::post('/bookings/{booking}/approve', [AdminBookingController::class, 'approve'])->name('admin.bookings.approve');
    });

    // Route yang hanya bisa diakses admin
    Route::middleware(['is_admin'])->group(function () {
        Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('admin.books.destroy');
        Route::resource('users', \App\Http\Controllers\Admin\UserController::class)->names('admin.users');
        Route::patch('/users/{user}/block', [\App\Http\Controllers\Admin\UserController::class, 'block'])->name('admin.users.block');
        Route::patch('/users/{user}/unblock', [\App\Http\Controllers\Admin\UserController::class, 'unblock'])->name('admin.users.unblock');
    });
});


// --- ROUTE AUTENTIKASI DARI BREEZE ---
// Memuat route untuk login, register, logout, dll.
require __DIR__.'/auth.php';
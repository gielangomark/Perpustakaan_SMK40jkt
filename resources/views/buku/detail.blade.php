@extends('layouts.app')
@section('title', $book->title . ' - Detail Buku')

{{-- CSS Khusus untuk halaman ini, terutama untuk rating bintang --}}
@push('styles')
<style>
    .star-rating {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
        gap: 0.1rem;
    }
    .star-rating input {
        display: none; /* Sembunyikan radio button asli */
    }
    .star-rating label {
        font-size: 2.5rem; /* Ukuran bintang */
        color: #e0e0e0; /* Warna bintang mati */
        cursor: pointer;
        transition: color 0.2s ease;
        line-height: 1;
    }
    .star-rating input:checked ~ label,
    .star-rating label:hover,
    .star-rating label:hover ~ label {
        color: #ffc107; /* Warna bintang aktif/hover */
    }
</style>
@endpush

@section('content')
<div class="container my-5">
    
    {{-- Breadcrumb Navigasi --}}
    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ url('/#katalog') }}">Katalog</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($book->title, 30) }}</li>
        </ol>
    </nav>

    {{-- [BAGIAN YANG DIKEMBALIKAN] Konten Utama Detail Buku --}}
    <div class="row g-5 mt-1">
        <div class="col-md-4 text-center text-md-start">
            @if ($book->image_path && file_exists(public_path('storage/' . $book->image_path)))
                <img src="{{ asset('storage/' . $book->image_path) }}" class="img-fluid rounded shadow-lg w-100" style="max-width: 350px;" alt="Sampul {{ $book->title }}">
            @else
                <svg class="img-fluid rounded shadow-lg w-100" style="max-width: 350px;" width="600" height="800" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Sampul tidak tersedia" preserveAspectRatio="xMidYMid slice" focusable="false">
                    <title>Sampul tidak tersedia</title>
                    <rect width="100%" height="100%" fill="#868e96"></rect>
                    <text x="50%" y="50%" fill="#dee2e6" dy=".3em" text-anchor="middle">Sampul Tidak Tersedia</text>
                </svg>
            @endif
        </div>

        <div class="col-md-8">
            @if($book->category)
                <span class="badge rounded-pill text-bg-primary mb-2 fs-6">{{ $book->category }}</span>
            @endif
            <h1 class="display-5 fw-bolder">{{ $book->title }}</h1>
            <p class="fs-4 text-body-secondary">oleh: {{ $book->author }}</p>

            {{-- Menampilkan rating bintang --}}
            <div class="d-flex align-items-center mb-4">
                <div class="text-warning d-flex">
                    @for ($i = 1; $i <= 5; $i++)
                        @if ($i <= round($book->average_rating)) <i class="bi bi-star-fill"></i>
                        @else <i class="bi bi-star"></i>
                        @endif
                    @endfor
                </div>
                <span class="ms-2 text-muted">({{ number_format($book->average_rating, 1) }} dari {{ $book->reviews_count }} ulasan)</span>
            </div>

            <hr>

            <h4 class="fw-bold mb-3">Detail Buku</h4>
            <table class="table table-bordered">
                <tbody>
                    @if($book->publisher)<tr><th style="width: 30%;">Penerbit</th><td>{{ $book->publisher }}</td></tr>@endif
                    @if($book->year)<tr><th>Tahun Terbit</th><td>{{ $book->year }}</td></tr>@endif
                    <tr><th>Status</th>
                        <td>
                            @if($book->stock > 0)
                                <span class="badge text-bg-success fs-6">Tersedia (Stok: {{ $book->stock }})</span>
                            @else
                                <span class="badge text-bg-secondary fs-6">Stok Habis</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Stok</th>
                        <td>{{ $book->stock }} buku</td>
                    </tr>
                </tbody>
            </table>

            <hr class="my-4">

            <h4 class="fw-bold mb-3">Sinopsis</h4>
            <p class="text-body-secondary text-justify">{{ $book->sinopsis ?? 'Sinopsis untuk buku ini belum tersedia.' }}</p>

            @if (session('success')) <div class="alert alert-success mt-4">{{ session('success') }}</div> @endif
            @if (session('error')) <div class="alert alert-danger mt-4">{{ session('error') }}</div> @endif

            <div class="mt-4">
                @if($book->stock > 0)
                    @auth
                        <a href="{{ route('books.borrow.form', $book) }}" class="btn btn-primary btn-lg fw-bold"><i class="bi bi-hand-index-thumb"></i> Ajukan Pinjam Buku</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg fw-bold">Login untuk Meminjam</a>
                    @endguest
                @else
                    @auth
                        @php $isBorrower = $book->bookLoans()->where('user_id', Auth::id())->where('status', 'DIPINJAM')->exists(); @endphp
                        @if($isBorrower)
                            <button class="btn btn-info btn-lg fw-bold" disabled><i class="bi bi-info-circle"></i> Anda sedang meminjam buku ini</button>
                        @else
                            <form action="{{ route('books.booking', $book) }}" method="POST">@csrf<button type="submit" class="btn btn-warning btn-lg fw-bold"><i class="bi bi-bookmark-plus"></i> Booking Buku Ini</button></form>
                        @endif
                    @else
                         <button class="btn btn-secondary btn-lg fw-bold" disabled><i class="bi bi-x-circle"></i> Stok Habis</button>
                    @endauth
                @endif
            </div>
        </div>
    </div>
    {{-- AKHIR KONTEN UTAMA --}}

    <hr class="my-5">

    <div class="row">
        <div class="col-md-7">
            <h3 class="fw-bold mb-4">Ulasan Pengguna ({{ $book->reviews_count }})</h3>
            <div class="d-flex flex-column gap-3">
                @forelse ($book->reviews as $review)
                    <div class="card"><div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="card-title fw-semibold mb-0">{{ $review->user->name }}</h5>
                            <div class="text-warning">
                                 @for ($i = 1; $i <= 5; $i++) <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i> @endfor
                            </div>
                        </div>
                        <small class="text-muted mb-2 d-block">Diulas pada {{ $review->created_at->format('d F Y') }}</small>
                        <p class="card-text mt-2">{{ $review->comment }}</p>
                    </div></div>
                @empty
                    <div class="alert alert-secondary">Belum ada ulasan untuk buku ini. Jadilah yang pertama!</div>
                @endforelse
            </div>
        </div>

        <div class="col-md-5">
            @if ($canReview)
                <div class="card bg-light border-0" style="position: sticky; top: 80px;">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">Tulis Ulasan Anda</h4>
                        <p class="small text-muted">Anda berhak memberikan ulasan karena telah selesai meminjam buku ini.</p>
                        <form action="{{ route('reviews.store', $book) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Rating Anda</label>
                                <div class="star-rating">
                                    <input type="radio" id="star5" name="rating" value="5" {{ (old('rating', $userReview->rating ?? 0) == 5) ? 'checked' : '' }} required/><label for="star5">★</label>
                                    <input type="radio" id="star4" name="rating" value="4" {{ (old('rating', $userReview->rating ?? 0) == 4) ? 'checked' : '' }}/><label for="star4">★</label>
                                    <input type="radio" id="star3" name="rating" value="3" {{ (old('rating', $userReview->rating ?? 0) == 3) ? 'checked' : '' }}/><label for="star3">★</label>
                                    <input type="radio" id="star2" name="rating" value="2" {{ (old('rating', $userReview->rating ?? 0) == 2) ? 'checked' : '' }}/><label for="star2">★</label>
                                    <input type="radio" id="star1" name="rating" value="1" {{ (old('rating', $userReview->rating ?? 0) == 1) ? 'checked' : '' }}/><label for="star1">★</label>
                                </div>
                                @error('rating') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div class="mb-3">
                                <label for="comment" class="form-label fw-semibold">Ulasan Anda</label>
                                <textarea name="comment" id="comment" rows="4" class="form-control" placeholder="Tulis pengalaman Anda setelah membaca buku ini..." required>{{ old('comment', $userReview->comment ?? '') }}</textarea>
                                @error('comment') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                            <button type="submit" class="btn btn-primary w-100 fw-bold">Kirim Ulasan</button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
@extends('layouts.app')
@section('title', 'Beranda - Perpustakaan Digital')

@section('content')
    {{-- Hero Section --}}
    <section class="py-5 text-center container-fluid hero-section">
        <div class="py-lg-5">
            <h1 class="display-5 fw-bold text-body-emphasis">Selamat Datang di Perpustakaan Digital</h1>
            <p class="lead text-body-secondary col-lg-6 mx-auto">Temukan dunia pengetahuan di ujung jarimu! Jelajahi koleksi kami dan mulailah petualangan membacamu hari ini.</p>
            <form action="{{ url('/') }}" method="GET" class="col-lg-6 mx-auto mt-4" role="search">
                <div class="input-group">
                    <input type="text" class="form-control form-control-lg" name="search" placeholder="Cari judul buku atau pengarang..." value="{{ $search ?? '' }}" aria-label="Kolom Pencarian">
                    <button class="btn btn-primary px-4" type="submit" aria-label="Tombol Cari"><i class="bi bi-search"></i></button>
                </div>
            </form>
        </div>
    </section>

    {{-- Katalog Buku --}}
    <div class="album py-5" id="katalog">
        <div class="container">
            @if ($selectedCategory)
                <h2 class="fw-bolder text-center mb-4">Kategori: <span class="text-primary">{{ $selectedCategory }}</span></h2>
            @else
                <h2 class="fw-bolder text-center mb-4">Koleksi Buku Terbaru</h2>
            @endif
            
            {{-- [PERUBAHAN] Struktur Filter Kategori Baru --}}
            <div class="d-flex justify-content-center mb-5">
                <div>
                    {{-- Tombol Utama untuk Toggle --}}
                    <button class="btn btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFilters" aria-expanded="false" aria-controls="collapseFilters">
                        <i class="bi bi-tags-fill me-2"></i>
                        Filter Berdasarkan Kategori
                    </button>
                </div>
            </div>

            {{-- Kontainer untuk Tombol-Tombol Kapsul (Awalnya Tersembunyi) --}}
            <div class="collapse" id="collapseFilters">
                <div class="d-flex justify-content-center flex-wrap gap-2 mb-5">
                    <a href="{{ url('/') }}" class="btn rounded-pill {{ !$selectedCategory ? 'btn-primary' : 'btn-outline-primary' }}">Semua</a>
                    @foreach ($categories as $category)
                        <a href="{{ url('/?category=' . urlencode($category)) }}" class="btn rounded-pill {{ $selectedCategory == $category ? 'btn-primary' : 'btn-outline-primary' }}">
                            {{ $category }}
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Grid Buku --}}
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
                @forelse ($books as $book)
                <div class="col">
                    <div class="card shadow-sm h-100">
                    <img src="{{ $book->image_path ? asset('storage/' . $book->image_path) : 'https://via.placeholder.com/400x500.png/6c757d/ffffff?text=No+Image' }}" 
                    class="card-img-top bg-light" 
                    alt="Sampul {{ $book->title }}" 
                    style="height: 350px; object-fit: contain; padding: 10px;">

                        <div class="card-body d-flex flex-column">
                            @if($book->category)
                                <p class="card-text small text-muted">{{ $book->category }}</p>
                            @endif
                            <h5 class="card-title fw-semibold">{{ $book->title }}</h5>
                            <p class="card-text small text-body-secondary mt-auto">Oleh: {{ $book->author }}</p>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                @if($book->stock > 0)
                                    <span class="badge text-bg-success">Stok: {{ $book->stock }}</span>
                                @else
                                    <span class="badge text-bg-secondary">Stok Habis</span>
                                @endif
                                <a href="{{ route('buku.detail', $book) }}" class="btn btn-sm btn-outline-primary fw-semibold">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <h4 class="text-muted">Tidak Ada Buku</h4>
                    <p class="text-muted">Tidak ada buku yang cocok dengan filter atau pencarian Anda saat ini.</p>
                    <a href="{{ url('/') }}" class="btn btn-primary mt-2">Lihat Semua Buku</a>
                </div>
                @endforelse
            </div>

            {{-- Navigasi Pagination --}}
            <div class="d-flex justify-content-center mt-5">
                {{ $books->links() }}
            </div>
        </div>
    </div>
@endsection
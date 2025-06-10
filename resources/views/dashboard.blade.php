{{-- File: resources/views/dashboard.blade.php --}}

@extends('layouts.admin')      {{-- UBAH INI: Gunakan layout admin kita --}}

@section('title', 'Dashboard')  {{-- Set judul halaman --}}

@section('content')
<div class="alert alert-success" role="alert">
    <h4 class="alert-heading">Login Berhasil!</h4>
    <p>Selamat datang kembali di dashboard, **{{ Auth::user()->name }}**!</p>
    <hr>
    <p class="mb-0">Anda sekarang bisa mulai mengelola data perpustakaan melalui menu di sebelah kiri.</p>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-book"></i> Manajemen Buku</h5>
                <p class="card-text">Lihat, tambah, edit, atau hapus koleksi buku yang ada di perpustakaan.</p>
                <a href="{{ route('admin.books.index') }}" class="btn btn-primary">Buka Manajemen Buku</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        {{-- Kartu untuk fitur selanjutnya --}}
        <div class="card text-bg-light">
            <div class="card-body">
                <h5 class="card-title">Manajemen Peminjaman</h5>
                <p class="card-text">Fitur ini akan segera tersedia.</p>
                <a href="#" class="btn btn-secondary disabled">Segera Hadir</a>
            </div>
        </div>
    </div>
</div>
@endsection
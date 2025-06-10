{{-- File: resources/views/user/history.blade.php --}}
@extends('layouts.app')

@section('title', 'Riwayat Peminjaman Saya')

@section('content')
<div class="container my-5">
    <h1 class="fw-bolder text-body-emphasis mb-4">Peminjaman Saya</h1>

    {{-- Bagian untuk Buku yang Sedang Dipinjam --}}
    <div class="card shadow-sm mb-5">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0"><i class="bi bi-arrow-repeat"></i> Buku yang Sedang Dipinjam</h4>
        </div>
        <div class="card-body">
            @forelse ($activeLoans as $loan)
                <div class="d-flex justify-content-between align-items-center border-bottom py-3">
                    <div>
                        <h5 class="mb-1">{{ $loan->book->title }}</h5>
                        <p class="mb-0 text-muted small">Dipinjam pada: {{ \Carbon\Carbon::parse($loan->borrowed_at)->format('d F Y') }}</p>
                    </div>
                    <a href="{{ route('buku.detail', $loan->book) }}" class="btn btn-sm btn-outline-primary">Lihat Buku</a>
                </div>
            @empty
                <p class="text-center text-muted py-3">Anda tidak sedang meminjam buku apapun.</p>
            @endforelse
        </div>
    </div>

    {{-- Bagian untuk Riwayat Peminjaman Selesai --}}
    <div class="card shadow-sm">
        <div class="card-header">
            <h4 class="mb-0"><i class="bi bi-check2-circle"></i> Riwayat Peminjaman Selesai</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($finishedLoans as $loan)
                            <tr>
                                <td>{{ $loan->book->title }}</td>
                                <td>{{ \Carbon\Carbon::parse($loan->borrowed_at)->format('d F Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($loan->returned_at)->format('d F Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">Belum ada riwayat peminjaman.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{-- Link Pagination --}}
            <div class="d-flex justify-content-center mt-3">
                {{ $finishedLoans->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
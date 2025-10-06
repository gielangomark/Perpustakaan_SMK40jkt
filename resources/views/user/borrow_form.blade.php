@extends('layouts.app')
@section('title', 'Form Peminjaman Buku')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Form Peminjaman Buku</h4>
                </div>
                <div class="card-body p-4">
                    <h5 class="card-title">{{ $book->title }}</h5>
                    <p class="text-muted">oleh: {{ $book->author }}</p>
                    <hr>
                    <form action="{{ route('books.borrow', $book) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Peminjam</label>
                            <input type="text" class="form-control" value="{{ Auth::user()->name }}" disabled>
                        </div>
                        <div class="mb-3">
                            <label for="borrowed_at" class="form-label fw-semibold">Tanggal Meminjam</label>
                            <input type="date" class="form-control" id="borrowed_at" name="borrowed_at" value="{{ date('Y-m-d') }}" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="due_date" class="form-label fw-semibold">Target Tanggal Pengembalian</label>
                            <input type="date" class="form-control @error('due_date') is-invalid @enderror" id="due_date" name="due_date" required>
                            @error('due_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">Ajukan Peminjaman</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
{{-- File: resources/views/admin/loans/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Manajemen Peminjaman')

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header">Daftar Buku yang Sedang Dipinjam</div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Judul Buku</th>
                            <th scope="col">Nama Peminjam</th>
                            <th scope="col">Tanggal Pinjam</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($activeLoans as $loan)
                            <tr>
                                <th scope="row">{{ $loop->iteration }}</th>
                                <td>{{ $loan->book->title }}</td>
                                <td><a href="{{ route('admin.users.show', $loan->user) }}">{{ $loan->user->name }}</a></td>
                                <td>{{ \Carbon\Carbon::parse($loan->borrowed_at)->format('d F Y') }}</td>
                                <td>
                                    <form action="{{ route('admin.loans.return', $loan) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-success">
                                            <i class="bi bi-check-lg"></i> Tandai Kembali
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">Tidak ada buku yang sedang dipinjam.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $activeLoans->links() }}
        </div>
    </div>
@endsection
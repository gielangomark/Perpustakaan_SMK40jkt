{{-- File: resources/views/admin/books/index.blade.php (Versi Perbaikan) --}}
@extends('layouts.admin')

@section('title', 'Manajemen Buku')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        {{-- Pesan ini bisa dihapus jika tidak diperlukan lagi --}}
        <p class="text-muted mb-0">Kelola semua buku yang terdaftar di perpustakaan.</p>
        <a href="{{ route('admin.books.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Buku Baru</a>
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            {{-- [PERBAIKAN] Tambahkan div ini untuk membuat tabel responsif --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col" style="min-width: 250px;">Judul</th>
                            <th scope="col" style="min-width: 200px;">Pengarang</th>
                            <th scope="col">Status</th>
                            <th scope="col" style="min-width: 130px;" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($books as $book)
                            <tr>
                                <th scope="row">{{ $books->firstItem() + $loop->index }}</th>
                                <td>{{ $book->title }}</td>
                                <td>{{ $book->author }}</td>
                                <td>
                                    @if($book->status == 'Tersedia')
                                        <span class="badge text-bg-success">{{ $book->status }}</span>
                                    @else
                                        <span class="badge text-bg-secondary">{{ $book->status }}</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <form onsubmit="return confirm('Apakah Anda Yakin ingin menghapus buku ini?');" action="{{ route('admin.books.destroy', $book->id) }}" method="POST">
                                        <a href="{{ route('admin.books.edit', $book->id) }}" class="btn btn-sm btn-primary"><i class="bi bi-pencil-square"></i></a>
                                        
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">Belum ada data buku.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{-- Link untuk pagination --}}
            <div class="mt-3">
                {{ $books->links() }}
            </div>
        </div>
    </div>
@endsection
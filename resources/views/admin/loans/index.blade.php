@extends('layouts.admin')
@section('title', 'Manajemen Peminjaman')
@section('content')
<div class="card">
    <div class="card-header"><h5 class="mb-0 fw-bold">Daftar Buku yang Sedang Dipinjam</h5></div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Judul Buku</th>
                        <th>Peminjam</th>
                        <th class="text-center">Tgl Pinjam</th>
                        <th class="text-center">Target Kembali</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($activeLoans as $loan)
                    <tr>
                        <td>{{ $loan->book->title ?? 'Buku Dihapus' }}</td>
                        <td>
                            @if ($loan->user)
                                <a href="{{ route('admin.users.show', $loan->user) }}">{{ $loan->user->name }}</a>
                            @else
                                <span class="text-muted">Pengguna Dihapus</span>
                            @endif
                        </td>
                        <td class="text-center">{{ $loan->borrowed_at ? $loan->borrowed_at->format('d-m-Y') : '-' }}</td>
                        <td class="text-center fw-bold text-danger">
                            {{ $loan->due_date ? \Carbon\Carbon::parse($loan->due_date)->format('d-m-Y') : '-' }}
                        </td>
                        <td class="text-center">
                            <form action="{{ route('admin.loans.return', $loan) }}" method="POST" onsubmit="return confirm('Tandai buku ini sudah dikembalikan?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-success">Tandai Selesai</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted">Tidak ada buku yang sedang dipinjam.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $activeLoans->links() }}</div>
    </div>
</div>
@endsection
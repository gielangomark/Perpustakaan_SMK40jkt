@extends('layouts.admin')
@section('title', 'Detail Pengguna: ' . $user->name)

@section('content')
<div class="row">
    {{-- Kolom Kiri untuk Info Profil --}}
    <div class="col-lg-4 mb-4">
        {{-- Card Profil Utama --}}
        <div class="card shadow-sm text-center p-4">
            <img src="{{ $user->foto_profil ? asset('storage/' . $user->foto_profil) : 'https://cdn.pixabay.com/photo/2015/10/05/22/37/blank-profile-picture-973460_960_720.png' }}" 
                 alt="Foto Profil" class="img-thumbnail rounded-circle mb-3 mx-auto" 
                 style="width: 120px; height: 120px; object-fit: cover;">
            
            <h4 class="card-title mb-1 fw-bold">{{ $user->name }}</h4>
            
            @if($user->is_admin)
                <span class="badge bg-primary rounded-pill mb-2"><i class="bi bi-shield-check-fill me-1"></i> Admin</span>
            @else
                <span class="badge bg-secondary rounded-pill mb-2"><i class="bi bi-person-fill me-1"></i> Siswa</span>
            @endif

            <p class="text-muted">{{ $user->email }}</p>
        </div>

        {{-- Card Info Kontak & Alamat --}}
        <div class="card shadow-sm mt-3">
             <div class="card-header bg-white">
                <h5 class="mb-0 fw-semibold"><i class="bi bi-person-vcard-fill text-primary me-2"></i>Informasi Kontak</h5>
             </div>
             <div class="card-body">
                 <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex"><strong style="width: 100px;">NIS</strong>: {{ $user->nis ?? '-' }}</li>
                    <li class="list-group-item d-flex"><strong style="width: 100px;">Telepon</strong>: {{ $user->no_telepon ?? '-' }}</li>
                    <li class="list-group-item d-flex"><strong style="width: 100px;">Alamat</strong>: {{ $user->alamat ?? '-' }}</li>
                    <li class="list-group-item d-flex"><strong style="width: 100px;">Bergabung</strong>: {{ $user->created_at->format('d F Y') }}</li>
                </ul>
             </div>
        </div>
    </div>

    {{-- Kolom Kanan untuk Riwayat Peminjaman --}}
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <h5 class="mb-0 fw-bold"><i class="bi bi-journal-bookmark-fill me-2"></i>Riwayat Peminjaman</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Judul Buku</th>
                                <th class="text-center">Tgl Pinjam</th>
                                <th class="text-center">Tgl Kembali</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($user->bookLoans as $loan)
                                <tr>
                                    <td>
                                        <a href="{{ route('buku.detail', $loan->book) }}" class="text-decoration-none">{{ $loan->book->title }}</a>
                                    </td>
                                    <td class="text-center text-nowrap">{{ $loan->borrowed_at ? \Carbon\Carbon::parse($loan->borrowed_at)->format('d-m-Y') : '-' }}</td>
                                    <td class="text-center text-nowrap">{{ $loan->returned_at ? \Carbon\Carbon::parse($loan->returned_at)->format('d-m-Y') : '-' }}</td>
                                    <td class="text-center">
                                        @if($loan->status == 'DIKEMBALIKAN')
                                            <span class="badge rounded-pill text-bg-success"><i class="bi bi-check-circle-fill me-1"></i> Selesai</span>
                                        @else
                                            <span class="badge rounded-pill text-bg-warning text-dark"><i class="bi bi-hourglass-split me-1"></i> Dipinjam</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-3">Pengguna ini belum pernah meminjam buku.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="mt-4">
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left-circle me-2"></i>Kembali ke Daftar Pengguna</a>
</div>
@endsection
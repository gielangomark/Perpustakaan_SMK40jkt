@extends('layouts.admin')
@section('title', 'Manajemen Booking')
@section('content')
<div class="card">
    <div class="card-header"><h5 class="mb-0 fw-bold">Daftar Tunggu (Booking) Buku</h5></div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Judul Buku</th>
                        <th>Nama Pem-booking</th>
                        <th>Tanggal Booking</th>
                        <th>Status Buku</th>
                        <th style="width: 25%;">Aksi Persetujuan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $booking)
                    <tr>
                        <td>{{ $booking->book->title }}</td>
                        <td>{{ $booking->user->name }}</td>
                        <td>{{ $booking->created_at->format('d F Y') }}</td>
                        <td>
                            @if ($booking->book->status == 'Dipesan')
                                <span class="badge text-bg-info">Siap Diambil</span>
                            @else
                                <span class="badge text-bg-secondary">{{ $booking->book->status }}</span>
                            @endif
                        </td>
                        <td>
                            @if ($booking->book->status == 'Dipesan')
                            <form action="{{ route('admin.bookings.approve', $booking) }}" method="POST">
                                @csrf
                                <div class="input-group">
                                    <input type="date" name="due_date" class="form-control form-control-sm" required>
                                    <button type="submit" class="btn btn-sm btn-success">Approve</button>
                                </div>
                            </form>
                            @else
                            <button class="btn btn-sm btn-secondary" disabled>Tunggu Pengembalian</button>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted">Tidak ada data booking.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $bookings->links() }}
    </div>
</div>
@endsection
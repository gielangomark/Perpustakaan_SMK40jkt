@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    {{-- Kartu Statistik Utama --}}
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="card text-bg-primary shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Total Buku</h5>
                        <p class="card-text fs-2 fw-bold">{{ $totalBooks }}</p>
                    </div>
                    <i class="bi bi-book-half fs-1 text-white-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card text-bg-success shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Buku Tersedia</h5>
                        <p class="card-text fs-2 fw-bold">{{ $availableBooks }}</p>
                    </div>
                    <i class="bi bi-journal-check fs-1 text-white-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card text-bg-warning shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">DIPINJAM</h5>
                        <p class="card-text fs-2 fw-bold">{{ $borrowedBooks }}</p>
                    </div>
                    <i class="bi bi-hourglass-split fs-1 text-white-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card text-bg-info shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Total Pengguna</h5>
                        <p class="card-text fs-2 fw-bold">{{ $totalUsers }}</p>
                    </div>
                    <i class="bi bi-people-fill fs-1 text-white-50"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Grafik dan Diagram --}}
    <div class="row g-4">
        {{-- Kolom untuk Grafik Batang (Bar Chart) --}}
        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-header"><h5 class="mb-0 fw-bold">Tren Peminjaman (7 Hari Terakhir)</h5></div>
                <div class="card-body">
                    <canvas id="loansChart"></canvas>
                </div>
            </div>
        </div>

        {{-- Kolom untuk Diagram Lingkaran (Donut Chart) & Buku Populer --}}
        <div class="col-lg-5">
            <div class="card shadow-sm mb-4">
                <div class="card-header"><h5 class="mb-0 fw-bold">Komposisi Buku</h5></div>
                <div class="card-body">
                    <canvas id="booksCompositionChart" style="max-height: 250px;"></canvas>
                </div>
            </div>
            <div class="card shadow-sm">
                <div class="card-header"><h5 class="mb-0 fw-bold">Buku Terpopuler</h5></div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        @forelse ($popularBooks as $book)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="mb-0 fw-semibold">{{ Str::limit($book->title, 30) }}</p>
                                    <small class="text-muted">{{ $book->author }}</small>
                                </div>
                                <span class="badge bg-primary rounded-pill">{{ $book->total_loans }} kali</span>
                            </li>
                        @empty
                             <li class="list-group-item text-center text-muted">Belum ada data peminjaman.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
{{-- Memuat library Chart.js dari CDN --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Data untuk Chart Komposisi Buku
    const booksCompositionCtx = document.getElementById('booksCompositionChart');
    if (booksCompositionCtx) {
        new Chart(booksCompositionCtx, {
            type: 'doughnut',
            data: {
                labels: ['Tersedia', 'Dipinjam'],
                datasets: [{
                    label: 'Jumlah Buku',
                    data: [{{ $availableBooks }}, {{ $borrowedBooks }}],
                    backgroundColor: [
                        'rgba(25, 135, 84, 0.8)', // Success color
                        'rgba(255, 193, 7, 0.8)'  // Warning color
                    ],
                    borderColor: [
                        'rgba(25, 135, 84, 1)',
                        'rgba(255, 193, 7, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                    }
                }
            }
        });
    }

    // Data untuk Chart Tren Peminjaman
    const loansChartCtx = document.getElementById('loansChart');
    if (loansChartCtx) {
        new Chart(loansChartCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode(array_values($loan_labels)) !!},
                datasets: [{
                    label: 'Jumlah Peminjaman per Hari',
                    data: {!! json_encode(array_values($loan_counts)) !!},
                    backgroundColor: 'rgba(13, 110, 253, 0.6)',
                    borderColor: 'rgba(13, 110, 253, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0 // Hanya tampilkan angka bulat di sumbu Y
                        }
                    }
                }
            }
        });
    }
});
</script>
@endpush
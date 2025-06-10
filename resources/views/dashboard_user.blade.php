{{-- File: resources/views/dashboard_user.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@section('content')
<div class="container my-5">
    <div class="p-5 mb-4 bg-light rounded-3 shadow-sm">
        <div class="container-fluid py-5">
            <h1 class="display-5 fw-bold">Selamat Datang, {{ Auth::user()->name }}!</h1>
            <p class="col-md-8 fs-4">Ini adalah halaman dashboard Anda. Dari sini, Anda bisa melihat riwayat peminjaman buku Anda.</p>
            <a href="{{ route('user.history') }}" class="btn btn-primary btn-lg" type="button">Lihat Riwayat Peminjaman Saya</a>
        </div>
    </div>
</div>
@endsection
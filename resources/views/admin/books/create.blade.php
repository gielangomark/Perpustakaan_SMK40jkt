@extends('layouts.admin')
@section('title', 'Tambah Buku Baru')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white">
        <h5 class="card-title mb-0 fw-bold">Formulir Data Buku</h5>
        <p class="card-text text-muted small">Isi semua detail buku dengan lengkap.</p>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">

                {{-- Kolom Kiri --}}
                <div class="col-md-8">
                    {{-- Judul Buku dengan Floating Label --}}
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" placeholder="Judul Buku" value="{{ old('title') }}" required>
                        <label for="title">Judul Buku</label>
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Pengarang dengan Floating Label --}}
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control @error('author') is-invalid @enderror" id="author" name="author" placeholder="Pengarang" value="{{ old('author') }}" required>
                        <label for="author">Pengarang</label>
                        @error('author') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Sinopsis dengan Floating Label --}}
                    <div class="form-floating mb-3">
                        <textarea class="form-control @error('sinopsis') is-invalid @enderror" placeholder="Tulis sinopsis di sini" id="sinopsis" name="sinopsis" style="height: 198px">{{ old('sinopsis') }}</textarea>
                        <label for="sinopsis">Sinopsis</label>
                        @error('sinopsis') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                {{-- Kolom Kanan --}}
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="category" class="form-label">Kategori</label>
                        <select class="form-select @error('category') is-invalid @enderror" id="category" name="category">
                            <option value="" selected disabled>-- Pilih Kategori --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category }}" {{ old('category') == $category ? 'selected' : '' }}>{{ $category }}</option>
                            @endforeach
                        </select>
                        @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-floating mb-3">
                        <input type="text" class="form-control @error('publisher') is-invalid @enderror" id="publisher" name="publisher" placeholder="Penerbit" value="{{ old('publisher') }}">
                        <label for="publisher">Penerbit</label>
                        @error('publisher') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-floating mb-3">
                        <input type="number" class="form-control @error('year') is-invalid @enderror" id="year" name="year" placeholder="Tahun Terbit" value="{{ old('year') }}">
                        <label for="year">Tahun Terbit</label>
                        @error('year') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-floating mb-3">
                        <input type="number" class="form-control @error('stock') is-invalid @enderror" id="stock" name="stock" placeholder="Stok Buku" value="{{ old('stock', 1) }}" min="0">
                        <label for="stock">Stok Buku</label>
                        @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Sampul Buku</label>
                        <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" onchange="previewImage()">
                        <img id="image-preview" class="img-fluid mt-2 rounded" style="display: none;"/>
                        <div class="form-text">Maksimal ukuran file: 2MB.</div>
                        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-end">
                <a href="{{ route('admin.books.index') }}" class="btn btn-secondary me-2">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Buku</button>
            </div>
        </form>
    </div>
</div>
@endsection

{{-- Script untuk image preview --}}
@push('scripts')
<script>
    function previewImage() {
        const image = document.querySelector('#image');
        const imgPreview = document.querySelector('#image-preview');

        imgPreview.style.display = 'block';

        const oFReader = new FileReader();
        oFReader.readAsDataURL(image.files[0]);

        oFReader.onload = function(oFREvent) {
            imgPreview.src = oFREvent.target.result;
        }
    }
</script>
@endpush
@extends('layouts.admin')
@section('title', 'Edit Buku')

@section('content')
<div class="card border-0 shadow-sm">
    {{-- [PERUBAHAN] Menambahkan background biru dan teks putih pada header --}}
    <div class="card-header bg-primary text-white">
        <h5 class="card-title mb-0 fw-bold">Edit Detail Buku</h5>
        <p class="card-text small mb-0">Perbarui informasi untuk buku: {{ $book->title }}</p>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-3">

                {{-- Kolom Kiri --}}
                <div class="col-md-8">
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" placeholder="Judul Buku" value="{{ old('title', $book->title) }}" required>
                        <label for="title">Judul Buku</label>
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control @error('author') is-invalid @enderror" id="author" name="author" placeholder="Pengarang" value="{{ old('author', $book->author) }}" required>
                        <label for="author">Pengarang</label>
                        @error('author') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-floating mb-3">
                        <textarea class="form-control @error('sinopsis') is-invalid @enderror" placeholder="Tulis sinopsis di sini" id="sinopsis" name="sinopsis" style="height: 198px">{{ old('sinopsis', $book->sinopsis) }}</textarea>
                        <label for="sinopsis">Sinopsis</label>
                        @error('sinopsis') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                {{-- Kolom Kanan --}}
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="category" class="form-label">Kategori</label>
                        <select class="form-select @error('category') is-invalid @enderror" id="category" name="category">
                            <option value="" disabled>-- Pilih Kategori --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category }}" {{ old('category', $book->category) == $category ? 'selected' : '' }}>{{ $category }}</option>
                            @endforeach
                        </select>
                        @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control @error('publisher') is-invalid @enderror" id="publisher" name="publisher" placeholder="Penerbit" value="{{ old('publisher', $book->publisher) }}">
                        <label for="publisher">Penerbit</label>
                        @error('publisher') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-floating mb-3">
                        <input type="number" class="form-control @error('year') is-invalid @enderror" id="year" name="year" placeholder="Tahun Terbit" value="{{ old('year', $book->year) }}">
                        <label for="year">Tahun Terbit</label>
                        @error('year') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-floating mb-3">
                        <input type="number" class="form-control @error('stock') is-invalid @enderror" id="stock" name="stock" placeholder="Stok Buku" value="{{ old('stock', $book->stock) }}" min="0">
                        <label for="stock">Stok Buku</label>
                        @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                            <option value="Tersedia" @if(old('status', $book->status) == 'Tersedia') selected @endif>Tersedia</option>
                            <option value="Dipinjam" @if(old('status', $book->status) == 'Dipinjam') selected @endif>Dipinjam</option>
                        </select>
                         @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                
                {{-- Bagian Gambar --}}
                <div class="col-12">
                    <div class="mb-3">
                        <label for="image" class="form-label">Ganti Sampul Buku</label>
                        <input type="file" class="form-control" id="image" name="image" onchange="previewImage()">
                        <div class="form-text">Kosongkan jika tidak ingin mengubah gambar.</div>
                    </div>
                    {{-- [PERUBAHAN] Menambahkan border pada preview --}}
                    @if ($book->image_path)
                        <div class="mb-2">
                            <p class="mb-1 small text-muted">Gambar Saat Ini:</p>
                            <img src="{{ asset('storage/' . $book->image_path) }}" class="img-thumbnail" width="120" alt="Current Image">
                        </div>
                    @endif
                    <div class="mb-2">
                         <p class="mb-1 small text-muted">Preview Gambar Baru:</p>
                        <img id="image-preview" class="img-fluid img-thumbnail" width="120" style="display: none;"/>
                    </div>
                </div>

            </div>
            <hr class="my-4">
            <div class="d-flex justify-content-end">
                <a href="{{ route('admin.books.index') }}" class="btn btn-secondary me-2">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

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
@extends('layouts.app')
@section('title', 'Edit Profil')

@push('styles')
    {{-- Memuat CSS untuk Cropper.js dari CDN --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css" />
    <style>
        /* Style untuk modal crop agar gambar tidak pecah */
        #crop-preview-container {
            width: 100%;
            height: 450px; /* Beri tinggi yang cukup */
            overflow: hidden;
            background-color: #f7f7f7;
        }
        #image-to-crop {
            display: block;
            max-width: 100%; /* Gambar akan menyesuaikan lebar kontainer */
        }
        .cropper-view-box,
        .cropper-face {
            border-radius: 50%; /* Membuat area crop menjadi lingkaran */
        }
    </style>
@endpush

@section('content')
<div class="container py-5">
    <h2 class="fw-bolder mb-4">Pengaturan Profil</h2>

    <div class="row">
        {{-- KOLOM KIRI: FOTO PROFIL --}}
        <div class="col-lg-4">
            <div class="card shadow-sm mb-4">
                <div class="card-body text-center d-flex flex-column align-items-center p-4">
                    <p class="fw-bold mb-3 fs-5">Foto Profil</p>
                    
                    <img id="profile-image-display" 
                         src="{{ Auth::user()->foto_profil ? asset('storage/' . Auth::user()->foto_profil) : 'https://cdn.pixabay.com/photo/2015/10/05/22/37/blank-profile-picture-973460_960_720.png' }}" 
                         alt="Foto Profil" 
                         class="img-thumbnail rounded-circle mb-3" 
                         style="width: 150px; height: 150px; object-fit: cover;">
                    
                    {{-- Tombol ini akan memicu input file yang sebenarnya --}}
                    <label for="foto_profil_input" class="btn btn-sm btn-secondary">Upload Foto Baru</label>
                    <p class="text-muted small mt-2">Pilih gambar untuk di-crop.</p>
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN: DATA PROFIL & PASSWORD --}}
        <div class="col-lg-8">
            {{-- Form untuk Update Informasi Profil --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header"><h5 class="mb-0 fw-bold">Informasi Profil</h5></div>
                <div class="card-body">
                    <form method="post" action="{{ route('profile.update') }}" id="profileInfoForm">
                        @csrf
                        @method('patch')
                        {{-- Input file tersembunyi untuk di-trigger oleh JavaScript --}}
                        <input type="file" name="foto_profil" id="foto_profil_input" class="d-none">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Nama Lengkap</label>
                                <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="nis" class="form-label">NIS (Nomor Induk Siswa)</label>
                                <input id="nis" name="nis" type="text" class="form-control @error('nis') is-invalid @enderror" value="{{ old('nis', $user->nis) }}">
                                @error('nis')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="no_telepon" class="form-label">No. Telepon</label>
                            <input id="no_telepon" name="no_telepon" type="text" class="form-control @error('no_telepon') is-invalid @enderror" value="{{ old('no_telepon', $user->no_telepon) }}">
                            @error('no_telepon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea id="alamat" name="alamat" class="form-control @error('alamat') is-invalid @enderror" rows="3">{{ old('alamat', $user->alamat) }}</textarea>
                            @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        
                        @if (session('status') === 'profile-updated')
                            <div class="alert alert-success small p-2 mt-3">Profil berhasil diperbarui.</div>
                        @endif
                        <button type="submit" class="btn btn-primary">Simpan Informasi Profil</button>
                    </form>
                </div>
            </div>
            
            {{-- Form untuk Ganti Password --}}
            <div class="card shadow-sm">
                <div class="card-header"><h5 class="mb-0 fw-bold">Ubah Password</h5></div>
                <div class="card-body">
                     <form method="post" action="{{ route('password.update') }}">
                        @csrf
                        @method('put')
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Password Saat Ini</label>
                            <input id="current_password" name="current_password" type="password" class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" required>
                            @error('current_password', 'updatePassword')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password Baru</label>
                            <input id="password" name="password" type="password" class="form-control @error('password', 'updatePassword') is-invalid @enderror" required>
                             @error('password', 'updatePassword')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" required>
                        </div>
                        
                        @if (session('status') === 'password-updated')
                            <div class="alert alert-success small p-2 mt-3">Password berhasil diperbarui.</div>
                        @endif
                        <button type="submit" class="btn btn-primary">Simpan Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="cropModal" tabindex="-1" aria-labelledby="cropModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title" id="cropModalLabel">Sesuaikan Foto Profil Anda</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
      <div class="modal-body"><div id="crop-preview-container"><img id="image-to-crop" src=""></div></div>
      <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="button" class="btn btn-primary" id="crop-and-save-button">Crop & Gunakan Foto</button></div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const imageInput = document.getElementById('foto_profil_input');
    const uploadButtonLabel = document.querySelector('label[for="foto_profil_input"]');
    const imageToCrop = document.getElementById('image-to-crop');
    const cropModalElement = document.getElementById('cropModal');
    const cropModal = new bootstrap.Modal(cropModalElement);
    const cropAndSaveButton = document.getElementById('crop-and-save-button');
    let cropper;

    // Saat tombol "Upload Foto Baru" diklik, picu input file
    uploadButtonLabel.addEventListener('click', (e) => {
        e.preventDefault();
        imageInput.click();
    });

    // Saat pengguna memilih file, tampilkan modal crop
    imageInput.addEventListener('change', function (e) {
        const files = e.target.files;
        if (files && files.length > 0) {
            const reader = new FileReader();
            reader.onload = function (event) {
                imageToCrop.src = event.target.result;
                cropModal.show();
            };
            reader.readAsDataURL(files[0]);
        }
    });

    // Saat modal ditampilkan, inisialisasi Cropper.js
    cropModalElement.addEventListener('shown.bs.modal', function () {
        cropper = new Cropper(imageToCrop, {
            aspectRatio: 1 / 1,
            viewMode: 1,
        });
    });

    // Saat modal ditutup, hancurkan instance cropper
    cropModalElement.addEventListener('hidden.bs.modal', function () {
        if (cropper) { cropper.destroy(); }
        imageInput.value = '';
    });

    // Saat tombol "Crop & Gunakan Foto" di modal diklik
    cropAndSaveButton.addEventListener('click', function () {
        if (!cropper) { return; }

        this.disabled = true;
        this.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Mengunggah...';

        cropper.getCroppedCanvas({
            width: 250,
            height: 250,
        }).toBlob((blob) => {
            const formData = new FormData();
            formData.append('foto_profil', blob, 'profile.webp');
            
            fetch('{{ route('profile.photo.update') }}', {
                method: 'POST',
                body: formData,
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    window.location.reload();
                } else {
                    alert('Gagal mengupload foto.');
                    this.disabled = false;
                    this.innerHTML = 'Crop & Gunakan Foto';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat mengupload.');
                this.disabled = false;
                this.innerHTML = 'Crop & Gunakan Foto';
            });
        }, 'image/webp');
    });
});
</script>
@endpush
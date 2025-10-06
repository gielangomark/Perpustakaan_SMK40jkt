<x-guest-layout>
    <div class="text-center mb-4">
        <h4 class="card-title fw-bold">Buat Akun Baru</h4>
        <p class="text-muted">Daftar untuk mulai meminjam buku</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="form-floating mb-3">
            <input type="text" class="form-control" id="name" name="name" placeholder="Nama Lengkap" :value="old('name')" required autofocus>
            <label for="name">Nama Lengkap</label>
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="form-floating mb-3">
            <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" :value="old('email')" required>
            <label for="email">Alamat Email</label>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="form-floating mb-3">
            <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
            <label for="password">Password</label>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="form-floating mb-4">
            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Konfirmasi Password" required>
            <label for="password_confirmation">Konfirmasi Password</label>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-primary btn-lg fw-bold">Register</button>
        </div>
        
        <div class="text-center mt-4">
            <p class="text-muted mb-0">Sudah punya akun? <a href="{{ route('login') }}" class="fw-bold text-decoration-none">Login</a></p>
        </div>
    </form>
</x-guest-layout>
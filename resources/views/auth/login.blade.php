<x-guest-layout>
    <div class="text-center mb-4">
        <h4 class="card-title fw-bold">Selamat Datang Kembali</h4>
        <p class="text-muted">Silakan masuk untuk melanjutkan</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-floating mb-3">
            <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" :value="old('email')" required autofocus>
            <label for="email">Alamat Email</label>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="form-floating mb-3">
            <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
            <label for="password">Password</label>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                <label class="form-check-label" for="remember_me">
                    Ingat saya
                </label>
            </div>
            @if (Route::has('password.request'))
                <a class="small text-decoration-none" href="{{ route('password.request') }}">
                    Lupa password?
                </a>
            @endif
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-primary btn-lg fw-bold">Login</button>
        </div>
        
        <div class="text-center mt-4">
            <p class="text-muted mb-0">Belum punya akun? <a href="{{ route('register') }}" class="fw-bold text-decoration-none">Daftar di sini</a></p>
        </div>
    </form>
</x-guest-layout>
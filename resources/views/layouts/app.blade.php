{{-- File: resources/views/layouts/app.blade.php (Versi Final dengan @stack) --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Perpustakaan Digital SMK 65 JAKARTA')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    
    <style> body { font-family: 'Poppins', sans-serif; } </style>
    
    {{-- [PERBAIKAN 1] Menyiapkan 'slot' untuk CSS tambahan dari halaman lain --}}
    @stack('styles')
</head>
<body>
    <header class="sticky-top">
        <nav class="navbar navbar-expand-md bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand fs-4 fw-bolder text-primary" href="{{ url('/') }}">
                    <i class="bi bi-book-half"></i> PERPUSTAKAAN DIGITAL
                </a>
                <ul class="navbar-nav ms-auto flex-row align-items-center">
                    <li class="nav-item me-3"><a href="{{ url('/') }}" class="nav-link text-dark fw-semibold">Beranda</a></li>
                    <li class="nav-item me-3"><a href="{{ url('/#katalog') }}" class="nav-link text-dark fw-semibold">Katalog</a></li>
                    
                    @guest
                        <li class="nav-item me-2"><a href="{{ route('login') }}" class="btn btn-outline-primary fw-semibold">Login</a></li>
                        <li class="nav-item"><a href="{{ route('register') }}" class="btn btn-primary fw-semibold">Register</a></li>
                    @else
                                    <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle fw-bold d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        @if(Auth::user()->foto_profil)
                                            <img src="{{ asset('storage/' . Auth::user()->foto_profil) }}" alt="foto profil" class="rounded-circle me-2" style="width: 32px; height: 32px; object-fit: cover;">
                                        @endif
                                        {{ Auth::user()->name }}
                                    </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('dashboard') }}">Dashboard</a></li>

                                {{-- TAMBAHKAN INI --}}
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profil Saya</a></li>

                                <li><a class="dropdown-item" href="{{ route('user.history') }}">Peminjaman Saya</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Logout</button>
                                    </form>
                                </li>
                           <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('dashboard') }}">Dashboard</a></li>

                                {{-- TAMBAHKAN INI --}}
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profil Saya</a></li>

                                <li><a class="dropdown-item" href="{{ route('user.history') }}">Peminjaman Saya</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Logout</button>
                                    </form>
                                </li>
                            </ul>
                                                    </li>
                    @endguest
                </ul>
            </div>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="py-4 mt-5 bg-white border-top">
        <div class="container text-center">
            <p class="mb-0 text-secondary">&copy; {{ date('Y') }} Perpustakaan Digital SMKN 40 JAKARTA BY GIELANG OMAR KHADAVI</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- [PERBAIKAN 2] Menyiapkan 'slot' untuk JavaScript tambahan dari halaman lain --}}
    @stack('scripts')
</body>
</html>
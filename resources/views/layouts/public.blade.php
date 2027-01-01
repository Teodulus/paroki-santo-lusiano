<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Paroki Santo Lusiano — Jatiluhur Selatan')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="d-flex flex-column min-vh-100">
    <a href="#main-content" class="skip-link">Loncat ke konten utama</a>

    <header class="psl-navbar sticky-top">
        <div class="container">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <a href="{{ route('home') }}" class="d-flex align-items-center gap-3 text-decoration-none text-dark">
                    <span class="psl-brand-mark" aria-hidden="true">
                        <i class="bi bi-building-fill"></i>
                    </span>
                    <div>
                        <div class="fw-extrabold fs-5 lh-1" style="font-weight: 800;">Paroki Santo Lusiano</div>
                        <small class="psl-text-muted fw-semibold">Jatiluhur Selatan &bull; 2027–2030</small>
                    </div>
                </a>

                <nav aria-label="Navigasi utama" class="d-flex flex-wrap align-items-center gap-2">
                    <a href="{{ route('home') }}" class="psl-nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                    <a href="{{ route('home') }}#struktur-wilayah" class="psl-nav-link">Wilayah &amp; Stasi</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-psl btn-psl-gold">
                            <i class="bi bi-speedometer2 me-1"></i> Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-psl btn-psl-primary">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                        </a>
                    @endauth
                </nav>
            </div>
        </div>
    </header>

    <main id="main-content" class="flex-grow-1">
        @if (session('success'))
            <div class="container pt-4">
                <div class="alert border border-2 border-dark rounded-3 fw-semibold" style="background-color: #E7F0D0; color: #1A1718;" role="status">
                    <i class="bi bi-check-circle-fill me-2" style="color: var(--psl-olive);"></i>{{ session('success') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="psl-footer mt-5 py-4">
        <div class="container">
            <div class="row g-3 align-items-center">
                <div class="col-md-8">
                    <div class="fw-bold fs-6">Sistem Informasi &amp; Manajemen Paroki Santo Lusiano</div>
                    <div class="small opacity-75">
                        Jatiluhur Selatan &bull; Periode Kepengurusan 2027–2030 &bull; Zona Waktu: WIB (Asia/Jakarta)
                    </div>
                </div>
                <div class="col-md-4 text-md-end small">
                    <span class="psl-badge psl-bg-gold">Tahap 1 — Fondasi Sistem</span>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Paroki Santo Lusiano — Jatiluhur Selatan')</title>
    <meta name="description" content="@yield('meta_description', 'Website resmi Paroki Santo Lusiano, Jatiluhur Selatan (2027–2030): jadwal Misa, direktori 6 stasi, 22 wilayah, 86 lingkungan, pelayanan sakramen, berita, dan Warta Paroki.')">
    <link rel="canonical" href="@yield('canonical', url()->current())">

    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="Paroki Santo Lusiano">
    <meta property="og:title" content="@yield('title', 'Paroki Santo Lusiano — Jatiluhur Selatan')">
    <meta property="og:description" content="@yield('meta_description', 'Informasi resmi Paroki Santo Lusiano, Jatiluhur Selatan.')">
    <meta property="og:url" content="@yield('canonical', url()->current())">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="d-flex flex-column min-vh-100">
    <a href="#main-content" class="skip-link">Loncat ke konten utama</a>

    <header class="psl-navbar sticky-top">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between gap-2">
                <a href="{{ route('home') }}" class="d-flex align-items-center gap-2 text-decoration-none text-dark">
                    <span class="psl-brand-mark" aria-hidden="true">
                        <i class="bi bi-building-fill"></i>
                    </span>
                    <div>
                        <div class="psl-display-font fs-4 lh-1">Paroki Santo Lusiano</div>
                        <small class="psl-text-muted fw-semibold">Jatiluhur Selatan &bull; 2027–2030</small>
                    </div>
                </a>

                {{-- Desktop Navigation --}}
                <nav aria-label="Navigasi utama" class="d-none d-xl-flex align-items-center gap-1">
                    <a href="{{ route('home') }}" class="psl-nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>

                    <div class="dropdown">
                        <button class="btn psl-nav-link dropdown-toggle {{ request()->routeIs('profile.*') ? 'active' : '' }}" type="button" data-bs-toggle="dropdown" aria-expanded="false">Profil</button>
                        <ul class="dropdown-menu psl-dropdown">
                            <li><a class="dropdown-item" href="{{ route('profile.show', 'sejarah') }}">Sejarah Paroki</a></li>
                            <li><a class="dropdown-item" href="{{ route('profile.show', 'santo-pelindung') }}">Santo Pelindung</a></li>
                            <li><a class="dropdown-item" href="{{ route('profile.show', 'visi-misi') }}">Visi &amp; Misi</a></li>
                            <li><a class="dropdown-item" href="{{ route('profile.show', 'arah-dasar-pastoral') }}">Arah Dasar Pastoral</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('profile.show', 'struktur-dpp') }}">Struktur DPP</a></li>
                            <li><a class="dropdown-item" href="{{ route('profile.show', 'dewan-keuangan') }}">Dewan Keuangan Paroki</a></li>
                        </ul>
                    </div>

                    <div class="dropdown">
                        <button class="btn psl-nav-link dropdown-toggle {{ request()->routeIs('territory.*') ? 'active' : '' }}" type="button" data-bs-toggle="dropdown" aria-expanded="false">Wilayah</button>
                        <ul class="dropdown-menu psl-dropdown">
                            <li><a class="dropdown-item fw-bold" href="{{ route('territory.search') }}"><i class="bi bi-search me-1"></i> Cari Lingkungan Saya</a></li>
                            <li><a class="dropdown-item" href="{{ route('territory.map') }}">Peta Paroki</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('territory.stasi.index') }}">6 Stasi</a></li>
                            <li><a class="dropdown-item" href="{{ route('territory.wilayah.index') }}">22 Wilayah</a></li>
                            <li><a class="dropdown-item" href="{{ route('territory.lingkungan.index') }}">86 Lingkungan</a></li>
                        </ul>
                    </div>

                    <div class="dropdown">
                        <button class="btn psl-nav-link dropdown-toggle {{ request()->routeIs('sacraments.*', 'communities.*') ? 'active' : '' }}" type="button" data-bs-toggle="dropdown" aria-expanded="false">Pelayanan</button>
                        <ul class="dropdown-menu psl-dropdown">
                            <li><a class="dropdown-item fw-bold" href="{{ route('sacraments.index') }}">Pelayanan Sakramen</a></li>
                            <li><a class="dropdown-item" href="{{ route('communities.index') }}">Kegiatan &amp; Komunitas</a></li>
                            <li><a class="dropdown-item" href="{{ route('offering.index') }}">Persembahan &amp; Sosial</a></li>
                        </ul>
                    </div>

                    <div class="dropdown">
                        <button class="btn psl-nav-link dropdown-toggle {{ request()->routeIs('news.*', 'warta.*') ? 'active' : '' }}" type="button" data-bs-toggle="dropdown" aria-expanded="false">Informasi</button>
                        <ul class="dropdown-menu psl-dropdown">
                            <li><a class="dropdown-item" href="{{ route('news.index') }}">Berita &amp; Pengumuman</a></li>
                            <li><a class="dropdown-item" href="{{ route('warta.index') }}">Warta Paroki</a></li>
                            <li><a class="dropdown-item" href="{{ route('contact.index') }}">Kontak Sekretariat</a></li>
                        </ul>
                    </div>

                    <a href="{{ route('mass.index') }}" class="btn btn-psl btn-psl-gold ms-1">
                        <i class="bi bi-clock me-1"></i> Jadwal Misa
                    </a>
                    <a href="{{ route('territory.search') }}" class="btn btn-psl btn-psl-surface" aria-label="Cari Lingkungan">
                        <i class="bi bi-search"></i>
                    </a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-psl btn-psl-primary">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-psl btn-psl-primary">Masuk</a>
                    @endauth
                </nav>

                {{-- Mobile Quick Actions --}}
                <div class="d-flex d-xl-none align-items-center gap-2">
                    <a href="{{ route('territory.search') }}" class="btn btn-psl btn-psl-surface" aria-label="Cari Lingkungan">
                        <i class="bi bi-search"></i>
                    </a>
                    <button class="btn btn-psl btn-psl-gold" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNav" aria-controls="mobileNav" aria-label="Buka menu navigasi">
                        <i class="bi bi-list fs-5"></i> Menu
                    </button>
                </div>
            </div>
        </div>
    </header>

    {{-- Mobile Offcanvas Navigation --}}
    <div class="offcanvas offcanvas-end" tabindex="-1" id="mobileNav" aria-labelledby="mobileNavLabel" style="background-color: var(--psl-ivory); border-left: 2px solid var(--psl-charcoal);">
        <div class="offcanvas-header border-bottom border-dark">
            <h2 class="offcanvas-title fs-4 psl-display-font" id="mobileNavLabel">Paroki Santo Lusiano</h2>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup menu"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column gap-2">
            <a href="{{ route('home') }}" class="psl-quick-tile"><i class="bi bi-house-door"></i> Beranda</a>
            <a href="{{ route('mass.index') }}" class="psl-quick-tile" style="background-color: var(--psl-gold);"><i class="bi bi-clock"></i> Jadwal Misa</a>
            <a href="{{ route('territory.search') }}" class="psl-quick-tile"><i class="bi bi-search"></i> Cari Lingkungan Saya</a>
            <a href="{{ route('territory.map') }}" class="psl-quick-tile"><i class="bi bi-map"></i> Peta &amp; Direktori Wilayah</a>
            <a href="{{ route('profile.show', 'sejarah') }}" class="psl-quick-tile"><i class="bi bi-book"></i> Profil Paroki</a>
            <a href="{{ route('sacraments.index') }}" class="psl-quick-tile"><i class="bi bi-droplet"></i> Pelayanan Sakramen</a>
            <a href="{{ route('communities.index') }}" class="psl-quick-tile"><i class="bi bi-people"></i> Kegiatan &amp; Komunitas</a>
            <a href="{{ route('news.index') }}" class="psl-quick-tile"><i class="bi bi-newspaper"></i> Berita &amp; Pengumuman</a>
            <a href="{{ route('warta.index') }}" class="psl-quick-tile"><i class="bi bi-file-earmark-pdf"></i> Warta Paroki</a>
            <a href="{{ route('offering.index') }}" class="psl-quick-tile"><i class="bi bi-heart"></i> Persembahan &amp; Sosial</a>
            <a href="{{ route('contact.index') }}" class="psl-quick-tile"><i class="bi bi-telephone"></i> Kontak Sekretariat</a>
            <hr>
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-psl btn-psl-primary w-100">Dashboard Internal</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-psl btn-psl-primary w-100">Masuk Portal Internal</a>
            @endauth
        </div>
    </div>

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

    <footer class="psl-footer mt-5 py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h2 class="h4 text-white mb-2">Paroki Santo Lusiano</h2>
                    <p class="small opacity-75 mb-2">Jatiluhur Selatan &bull; Masa Bakti 2027–2030</p>
                    <p class="small opacity-75 mb-0">
                        Alamat, nomor telepon, email resmi, jam sekretariat, dan media sosial: <strong>DATA MENUNGGU KONFIRMASI</strong>.
                    </p>
                </div>
                <div class="col-6 col-lg-2">
                    <div class="fw-bold mb-2 text-warning">Navigasi</div>
                    <ul class="list-unstyled small d-grid gap-1 mb-0">
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="{{ route('mass.index') }}">Jadwal Misa</a></li>
                        <li><a href="{{ route('mass.english') }}">English Mass</a></li>
                        <li><a href="{{ route('warta.index') }}">Warta Paroki</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="fw-bold mb-2 text-warning">Wilayah &amp; Layanan</div>
                    <ul class="list-unstyled small d-grid gap-1 mb-0">
                        <li><a href="{{ route('territory.map') }}">Peta Paroki</a></li>
                        <li><a href="{{ route('territory.stasi.index') }}">6 Stasi &amp; 22 Wilayah</a></li>
                        <li><a href="{{ route('territory.search') }}">Cari Lingkungan Saya</a></li>
                        <li><a href="{{ route('sacraments.index') }}">Pelayanan Sakramen</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <div class="fw-bold mb-2 text-warning">Informasi</div>
                    <ul class="list-unstyled small d-grid gap-1 mb-0">
                        <li><a href="{{ route('news.index') }}">Berita &amp; Pengumuman</a></li>
                        <li><a href="{{ route('communities.index') }}">Komunitas Kategorial</a></li>
                        <li><a href="{{ route('offering.index') }}">Persembahan &amp; Sosial</a></li>
                        <li><a href="{{ route('contact.index') }}">Kontak Sekretariat</a></li>
                    </ul>
                </div>
            </div>
            <hr class="my-4 border-secondary">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 small opacity-75">
                <div>&copy; {{ date('Y') }} Paroki Santo Lusiano, Jatiluhur Selatan.</div>
                <div>Zona Waktu Operasional: WIB (Asia/Jakarta) &bull; <a href="{{ route('sitemap') }}">Sitemap XML</a></div>
            </div>
        </div>
    </footer>
</body>
</html>

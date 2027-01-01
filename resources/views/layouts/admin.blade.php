<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard — Paroki Santo Lusiano')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a href="#admin-content" class="skip-link">Loncat ke konten utama</a>

    <div class="container-fluid p-0">
        <div class="row g-0">
            <aside class="col-lg-3 col-xl-2 psl-sidebar p-3 d-flex flex-column gap-3">
                <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none text-dark pb-2 border-bottom">
                    <span class="psl-brand-mark" style="width: 38px; height: 38px; font-size: 1rem;">
                        <i class="bi bi-building-fill"></i>
                    </span>
                    <div>
                        <div class="fw-bold lh-1">Santo Lusiano</div>
                        <small class="psl-text-muted">Portal Internal</small>
                    </div>
                </a>

                <nav class="d-flex flex-column gap-1" aria-label="Menu internal">
                    <a href="{{ route('dashboard') }}" class="psl-sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                    <a href="{{ route('home') }}" class="psl-sidebar-link">
                        <i class="bi bi-globe2"></i> Website Publik
                    </a>
                    <div class="small text-uppercase fw-bold psl-text-muted px-2 pt-3">Modul Tahap Berikutnya</div>
                    <span class="psl-sidebar-link opacity-50" aria-disabled="true">
                        <i class="bi bi-diagram-3"></i> Wilayah &amp; Lingkungan (T2)
                    </span>
                    <span class="psl-sidebar-link opacity-50" aria-disabled="true">
                        <i class="bi bi-calendar-week"></i> Jadwal &amp; Liturgi (T4)
                    </span>
                    <span class="psl-sidebar-link opacity-50" aria-disabled="true">
                        <i class="bi bi-file-earmark-medical"></i> Sakramen &amp; Arsip (T5)
                    </span>
                    <span class="psl-sidebar-link opacity-50" aria-disabled="true">
                        <i class="bi bi-cash-stack"></i> Keuangan DKP (T5)
                    </span>
                </nav>

                <div class="mt-auto pt-3 border-top">
                    <div class="small fw-bold mb-1">{{ auth()->user()?->name }}</div>
                    <div class="small psl-text-muted mb-2 text-break">{{ auth()->user()?->email }}</div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-psl btn-psl-surface w-100">
                            <i class="bi bi-box-arrow-right me-1"></i> Keluar
                        </button>
                    </form>
                </div>
            </aside>

            <main id="admin-content" class="col-lg-9 col-xl-10 p-3 p-md-4 p-xl-5">
                @if (session('success'))
                    <div class="alert border border-2 border-dark rounded-3 fw-semibold mb-4" style="background-color: #E7F0D0; color: #1A1718;" role="status">
                        <i class="bi bi-check-circle-fill me-2" style="color: var(--psl-olive);"></i>{{ session('success') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>

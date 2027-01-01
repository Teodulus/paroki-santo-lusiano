<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard — Paroki Santo Lusiano')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a href="#admin-content" class="skip-link">Loncat ke konten utama</a>

    @php($currentUser = auth()->user())

    <div class="d-flex min-vh-100">
        {{-- Desktop Permission-Based Sidebar --}}
        <aside id="adminSidebar" class="psl-sidebar d-none d-lg-flex flex-column p-3 gap-2" style="width: 270px; flex-shrink: 0;">
            <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none text-dark pb-3 mb-2 border-bottom">
                <span class="psl-brand-mark" style="width: 40px; height: 40px; font-size: 1.05rem;">
                    <i class="bi bi-building-fill"></i>
                </span>
                <div>
                    <div class="psl-display-font fs-5 lh-1">Santo Lusiano</div>
                    <small class="psl-text-muted fw-semibold">Dashboard Internal</small>
                </div>
            </a>

            @include('admin.partials.sidebar-menu', ['currentUser' => $currentUser])

            <div class="mt-auto pt-3 border-top">
                <div class="small fw-bold text-truncate">{{ $currentUser?->name }}</div>
                <div class="small psl-text-muted mb-2 text-truncate">{{ $currentUser?->email }}</div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-psl btn-psl-surface w-100">
                        <i class="bi bi-box-arrow-right me-1"></i> Keluar
                    </button>
                </form>
            </div>
        </aside>

        {{-- Mobile Offcanvas Sidebar --}}
        <div class="offcanvas offcanvas-start" tabindex="-1" id="adminMobileNav" aria-labelledby="adminMobileNavLabel" style="background-color: var(--psl-surface); border-right: 2px solid var(--psl-charcoal);">
            <div class="offcanvas-header border-bottom border-dark">
                <h2 class="offcanvas-title fs-4 psl-display-font" id="adminMobileNavLabel">Dashboard Internal</h2>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup menu"></button>
            </div>
            <div class="offcanvas-body d-flex flex-column gap-2">
                @include('admin.partials.sidebar-menu', ['currentUser' => $currentUser])
                <hr>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-psl btn-psl-surface w-100">
                        <i class="bi bi-box-arrow-right me-1"></i> Keluar
                    </button>
                </form>
            </div>
        </div>

        {{-- Main Content --}}
        <div class="flex-grow-1 d-flex flex-column" style="min-width: 0;">
            <header class="psl-navbar px-3 px-md-4 py-2 d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-psl btn-psl-surface d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminMobileNav" aria-label="Buka sidebar">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <button id="toggleSidebarBtn" class="btn btn-sm btn-psl btn-psl-surface d-none d-lg-inline-flex" type="button" aria-label="Tampilkan/sembunyikan sidebar">
                        <i class="bi bi-layout-sidebar-inset"></i>
                    </button>
                    <div class="small fw-semibold psl-text-muted d-none d-sm-block">
                        @yield('breadcrumb', 'Dashboard')
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('home') }}" class="btn btn-sm btn-psl btn-psl-surface">
                        <i class="bi bi-globe2 me-1"></i> Website Publik
                    </a>
                    <span class="psl-badge psl-bg-gold d-none d-md-inline-flex">
                        <i class="bi bi-person-circle"></i> {{ $currentUser?->name }}
                    </span>
                </div>
            </header>

            <main id="admin-content" class="flex-grow-1 p-3 p-md-4">
                @if (session('success'))
                    <div class="alert border border-2 border-dark rounded-3 fw-semibold mb-4" style="background-color: #E7F0D0; color: #1A1718;" role="status">
                        <i class="bi bi-check-circle-fill me-2" style="color: var(--psl-olive);"></i>{{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert border border-2 border-dark rounded-3 fw-semibold mb-4" style="background-color: #FBEAEA; color: #5C0E14;" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        document.getElementById('toggleSidebarBtn')?.addEventListener('click', () => {
            const sidebar = document.getElementById('adminSidebar');
            if (sidebar) {
                sidebar.classList.toggle('d-lg-flex');
                sidebar.classList.toggle('d-lg-none');
            }
        });
    </script>
</body>
</html>

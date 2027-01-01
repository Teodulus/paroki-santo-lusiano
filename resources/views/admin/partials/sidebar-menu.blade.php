<nav class="d-flex flex-column gap-1" aria-label="Menu administrasi">
    <a href="{{ route('dashboard') }}" class="psl-sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    @if ($currentUser?->hasPermission('parishioners.view'))
        <div class="small text-uppercase fw-bold psl-text-muted px-2 pt-3">Umat &amp; Keluarga</div>
        <a href="{{ route('admin.people.index') }}" class="psl-sidebar-link {{ request()->routeIs('admin.people.*') ? 'active' : '' }}">
            <i class="bi bi-person-vcard"></i> Data Umat
        </a>
        <a href="{{ route('admin.families.index') }}" class="psl-sidebar-link {{ request()->routeIs('admin.families.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Data Keluarga
        </a>
    @endif

    @if ($currentUser?->hasPermission('territorial.view'))
        <div class="small text-uppercase fw-bold psl-text-muted px-2 pt-3">Wilayah &amp; Pengurus</div>
        <a href="{{ route('admin.territory.hierarchy') }}" class="psl-sidebar-link {{ request()->routeIs('admin.territory.hierarchy') ? 'active' : '' }}">
            <i class="bi bi-diagram-3"></i> Hierarki Paroki
        </a>
        <a href="{{ route('admin.territory.stasi') }}" class="psl-sidebar-link {{ request()->routeIs('admin.territory.stasi*') ? 'active' : '' }}">
            <i class="bi bi-geo-alt"></i> Stasi
        </a>
        <a href="{{ route('admin.territory.wilayah') }}" class="psl-sidebar-link {{ request()->routeIs('admin.territory.wilayah*') ? 'active' : '' }}">
            <i class="bi bi-grid"></i> Wilayah
        </a>
        <a href="{{ route('admin.territory.lingkungan') }}" class="psl-sidebar-link {{ request()->routeIs('admin.territory.lingkungan*') ? 'active' : '' }}">
            <i class="bi bi-houses"></i> Lingkungan
        </a>
        <a href="{{ route('admin.appointments.index') }}" class="psl-sidebar-link {{ request()->routeIs('admin.appointments.*') ? 'active' : '' }}">
            <i class="bi bi-person-badge"></i> Pengurus
        </a>
    @endif

    @if ($currentUser?->hasPermission('users.manage') || $currentUser?->hasPermission('audit.view'))
        <div class="small text-uppercase fw-bold psl-text-muted px-2 pt-3">Sistem &amp; Keamanan</div>
        @if ($currentUser?->hasPermission('users.manage'))
            <a href="{{ route('admin.users.index') }}" class="psl-sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-person-gear"></i> Pengguna &amp; RBAC
            </a>
        @endif
        @if ($currentUser?->hasPermission('audit.view'))
            <a href="{{ route('admin.audit.index') }}" class="psl-sidebar-link {{ request()->routeIs('admin.audit.*') ? 'active' : '' }}">
                <i class="bi bi-shield-check"></i> Audit Log
            </a>
        @endif
    @endif

    @if ($currentUser?->hasPermission('territorial.view') || $currentUser?->hasPermission('parishioners.view'))
        <a href="{{ route('admin.reports.index') }}" class="psl-sidebar-link mt-2 {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-bar-graph"></i> Laporan Dasar
        </a>
    @endif

    <a href="{{ route('admin.settings.index') }}" class="psl-sidebar-link mt-1 {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
        <i class="bi bi-gear"></i> Pengaturan
    </a>
</nav>

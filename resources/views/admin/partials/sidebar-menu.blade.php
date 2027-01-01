<nav class="d-flex flex-column gap-1" aria-label="Menu administrasi">
    <a href="{{ route('dashboard') }}" class="psl-sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    @if ($currentUser?->hasPermission('parishioners.view'))
        <div class="small text-uppercase fw-bold psl-text-muted px-2 pt-3">Umat &amp; Keluarga</div>
        <a href="{{ route('admin.people.index') }}" class="psl-sidebar-link {{ request()->routeIs('admin.people.*') ? 'active' : '' }}"><i class="bi bi-person-vcard"></i> Data Umat</a>
        <a href="{{ route('admin.families.index') }}" class="psl-sidebar-link {{ request()->routeIs('admin.families.*') ? 'active' : '' }}"><i class="bi bi-people"></i> Data Keluarga</a>
    @endif

    @if ($currentUser?->hasPermission('territorial.view'))
        <div class="small text-uppercase fw-bold psl-text-muted px-2 pt-3">Wilayah &amp; Pengurus</div>
        <a href="{{ route('admin.territory.hierarchy') }}" class="psl-sidebar-link {{ request()->routeIs('admin.territory.hierarchy') ? 'active' : '' }}"><i class="bi bi-diagram-3"></i> Hierarki Paroki</a>
        <a href="{{ route('admin.territory.stasi') }}" class="psl-sidebar-link {{ request()->routeIs('admin.territory.stasi*') ? 'active' : '' }}"><i class="bi bi-geo-alt"></i> Stasi</a>
        <a href="{{ route('admin.territory.wilayah') }}" class="psl-sidebar-link {{ request()->routeIs('admin.territory.wilayah*') ? 'active' : '' }}"><i class="bi bi-grid"></i> Wilayah</a>
        <a href="{{ route('admin.territory.lingkungan') }}" class="psl-sidebar-link {{ request()->routeIs('admin.territory.lingkungan*') ? 'active' : '' }}"><i class="bi bi-houses"></i> Lingkungan</a>
        <a href="{{ route('admin.appointments.index') }}" class="psl-sidebar-link {{ request()->routeIs('admin.appointments.*') ? 'active' : '' }}"><i class="bi bi-person-badge"></i> Pengurus</a>
    @endif

    <div class="small text-uppercase fw-bold psl-text-muted px-2 pt-3">Operasional Paroki</div>
    <a href="{{ route('admin.ops.sacraments.index') }}" class="psl-sidebar-link {{ request()->routeIs('admin.ops.sacraments.*') ? 'active' : '' }}"><i class="bi bi-droplet"></i> Sakramen</a>
    @if ($currentUser?->hasPermission('mass_schedule.manage') || $currentUser?->hasPermission('mass_schedule.verify'))
        <a href="{{ route('admin.ops.mass.index') }}" class="psl-sidebar-link {{ request()->routeIs('admin.ops.mass.*') ? 'active' : '' }}"><i class="bi bi-clock"></i> Jadwal Misa</a>
    @endif
    <a href="{{ route('admin.ops.activities.index') }}" class="psl-sidebar-link {{ request()->routeIs('admin.ops.activities.*') ? 'active' : '' }}"><i class="bi bi-calendar-event"></i> Kegiatan</a>
    @if ($currentUser?->hasPermission('organization.manage'))
        <a href="{{ route('admin.ops.organizations.index') }}" class="psl-sidebar-link {{ request()->routeIs('admin.ops.organizations.*') ? 'active' : '' }}"><i class="bi bi-diagram-2"></i> Organisasi</a>
    @endif
    @if ($currentUser?->hasPermission('finance.view'))
        <a href="{{ route('admin.ops.finance.index') }}" class="psl-sidebar-link {{ request()->routeIs('admin.ops.finance.*') ? 'active' : '' }}"><i class="bi bi-cash-stack"></i> Keuangan DKP</a>
    @endif
    @if ($currentUser?->hasPermission('news.create') || $currentUser?->hasPermission('news.publish'))
        <a href="{{ route('admin.ops.news.index') }}" class="psl-sidebar-link {{ request()->routeIs('admin.ops.news.*') ? 'active' : '' }}"><i class="bi bi-newspaper"></i> Berita &amp; CMS</a>
    @endif
    @if ($currentUser?->hasPermission('warta.manage'))
        <a href="{{ route('admin.ops.warta.index') }}" class="psl-sidebar-link {{ request()->routeIs('admin.ops.warta.*') ? 'active' : '' }}"><i class="bi bi-file-earmark-pdf"></i> Warta Paroki</a>
    @endif
    <a href="{{ route('admin.ops.notifications.index') }}" class="psl-sidebar-link {{ request()->routeIs('admin.ops.notifications.*') ? 'active' : '' }}"><i class="bi bi-bell"></i> Notifikasi</a>
    @if ($currentUser?->hasPermission('report.view'))
        <a href="{{ route('admin.ops.reports.index') }}" class="psl-sidebar-link {{ request()->routeIs('admin.ops.reports.*') ? 'active' : '' }}"><i class="bi bi-bar-chart"></i> Laporan Ops.</a>
    @endif

    @if ($currentUser?->hasPermission('users.manage') || $currentUser?->hasPermission('audit.view'))
        <div class="small text-uppercase fw-bold psl-text-muted px-2 pt-3">Sistem &amp; Keamanan</div>
        @if ($currentUser?->hasPermission('users.manage'))
            <a href="{{ route('admin.users.index') }}" class="psl-sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"><i class="bi bi-person-gear"></i> Pengguna &amp; RBAC</a>
        @endif
        @if ($currentUser?->hasPermission('audit.view'))
            <a href="{{ route('admin.audit.index') }}" class="psl-sidebar-link {{ request()->routeIs('admin.audit.*') ? 'active' : '' }}"><i class="bi bi-shield-check"></i> Audit Log</a>
        @endif
    @endif

    <a href="{{ route('admin.settings.index') }}" class="psl-sidebar-link mt-1 {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}"><i class="bi bi-gear"></i> Pengaturan</a>
</nav>

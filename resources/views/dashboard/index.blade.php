@extends('layouts.admin')

@section('title', 'Dashboard — Paroki Santo Lusiano')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Dashboard Sistem</h1>
        <p class="psl-text-muted mb-0">Fondasi Tahap 1 — Autentikasi Native, RBAC 10 Role Inti, Permission Set, Konteks RLS &amp; Audit Log.</p>
    </div>
    <span class="psl-badge psl-bg-olive">
        <i class="bi bi-shield-lock-fill"></i> Akun Aktif &amp; Terverifikasi
    </span>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="psl-card h-100">
            <div class="small psl-text-muted fw-bold">Role Inti Terdaftar</div>
            <div class="display-6 fw-bold mt-1">{{ $stats['roles_count'] }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="psl-card h-100">
            <div class="small psl-text-muted fw-bold">Permission Set Aktif</div>
            <div class="display-6 fw-bold mt-1">{{ $stats['permission_sets_count'] }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="psl-card h-100">
            <div class="small psl-text-muted fw-bold">Role Anda</div>
            <div class="display-6 fw-bold mt-1">{{ $stats['user_roles_count'] }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="psl-card h-100">
            <div class="small psl-text-muted fw-bold">Permission Set Anda</div>
            <div class="display-6 fw-bold mt-1">{{ $stats['user_sets_count'] }}</div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="psl-card h-100">
            <h2 class="h5 fw-bold mb-3">Penugasan Role Aktif</h2>
            @forelse ($activeRoles as $assignment)
                <div class="psl-card-soft mb-2 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <div class="fw-bold">{{ $assignment->role?->name }}</div>
                        <small class="psl-text-muted">Kode: <code>{{ $assignment->role?->code }}</code></small>
                    </div>
                    <span class="psl-badge psl-bg-gold">
                        {{ $assignment->scope_type }}{{ $assignment->scope_id ? ': '.$assignment->scope_id : '' }}
                    </span>
                </div>
            @empty
                <p class="psl-text-muted mb-0">Tidak ada penugasan role aktif.</p>
            @endforelse
        </div>
    </div>

    <div class="col-lg-6">
        <div class="psl-card h-100">
            <h2 class="h5 fw-bold mb-3">Permission Set Tambahan</h2>
            @forelse ($activePermissionSets as $assignment)
                <div class="psl-card-soft mb-2 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <div class="fw-bold">{{ $assignment->permissionSet?->name }}</div>
                        <small class="psl-text-muted">Kode: <code>{{ $assignment->permissionSet?->code }}</code></small>
                    </div>
                    <span class="psl-badge psl-bg-violet">
                        {{ $assignment->scope_type }}{{ $assignment->scope_id ? ': '.$assignment->scope_id : '' }}
                    </span>
                </div>
            @empty
                <p class="psl-text-muted mb-0">Belum ada permission set tambahan (mis. Komsos/Editor atau Koordinator Liturgi).</p>
            @endforelse
        </div>
    </div>
</div>

@if ($recentLogs->isNotEmpty())
    <div class="psl-card">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h2 class="h5 fw-bold mb-0">Audit Log Terbaru (Append-Only)</h2>
            <span class="psl-badge psl-bg-sapphire">Khusus Izin <code>audit.view</code></span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Waktu (WIB)</th>
                        <th>Aksi</th>
                        <th>Pelaku</th>
                        <th>Hasil</th>
                        <th>IP</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recentLogs as $log)
                        <tr>
                            <td class="small text-nowrap">{{ $log->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i:s') }}</td>
                            <td><code>{{ $log->action }}</code></td>
                            <td class="small">{{ $log->actor_email ?? '—' }}</td>
                            <td>
                                <span class="psl-badge {{ $log->result === 'success' ? 'psl-bg-olive' : 'psl-bg-crimson' }}">
                                    {{ $log->result }}
                                </span>
                            </td>
                            <td class="small">{{ $log->ip_address ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection

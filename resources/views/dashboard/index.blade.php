@extends('layouts.admin')

@section('title', 'Dashboard — Paroki Santo Lusiano')
@section('breadcrumb', 'Dashboard / Ringkasan')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
        <h1 class="h2 mb-1">Dashboard Paroki Santo Lusiano</h1>
        <p class="psl-text-muted mb-0">Ringkasan data administratif sesuai peran dan cakupan wilayah Anda.</p>
    </div>
    <span class="psl-badge psl-bg-olive">
        <i class="bi bi-shield-lock-fill"></i> Akun Aktif &amp; Terverifikasi
    </span>
</div>

@if ($isDkpOnly)
    <div class="psl-unverified-banner mb-4">
        <strong>MODUL KEUANGAN DKP (TAHAP 5):</strong> Belum ada angka keuangan yang ditampilkan karena modul keuangan akan dibangun pada Tahap 5. Tidak ada data fiktif yang disajikan.
    </div>
@endif

<div class="row g-3 mb-4">
    @if ($user->hasPermission('territorial.view'))
        <div class="col-6 col-xl-3">
            <div class="psl-card h-100">
                <div class="small psl-text-muted fw-bold">Stasi (dalam scope)</div>
                <div class="display-6 fw-bold mt-1">{{ $stats['stasi_count'] }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="psl-card h-100">
                <div class="small psl-text-muted fw-bold">Wilayah (dalam scope)</div>
                <div class="display-6 fw-bold mt-1">{{ $stats['wilayah_count'] }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="psl-card h-100">
                <div class="small psl-text-muted fw-bold">Lingkungan (dalam scope)</div>
                <div class="display-6 fw-bold mt-1">{{ $stats['lingkungan_count'] }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="psl-card h-100">
                <div class="small psl-text-muted fw-bold">Pengurus Aktif</div>
                <div class="display-6 fw-bold mt-1">{{ $stats['appointments_count'] ?? 0 }}</div>
            </div>
        </div>
    @endif

    @if ($stats['people_count'] !== null)
        <div class="col-6 col-xl-3">
            <div class="psl-card-soft h-100">
                <div class="small psl-text-muted fw-bold">Master Orang / Umat</div>
                <div class="h2 fw-bold mt-1 mb-0">{{ $stats['people_count'] }}</div>
            </div>
        </div>
    @endif

    @if ($stats['families_count'] !== null)
        <div class="col-6 col-xl-3">
            <div class="psl-card-soft h-100">
                <div class="small psl-text-muted fw-bold">Data Keluarga</div>
                <div class="h2 fw-bold mt-1 mb-0">{{ $stats['families_count'] }}</div>
            </div>
        </div>
    @endif

    @if ($stats['users_count'] !== null)
        <div class="col-6 col-xl-3">
            <div class="psl-card-soft h-100">
                <div class="small psl-text-muted fw-bold">Total Akun Pengguna</div>
                <div class="h2 fw-bold mt-1 mb-0">{{ $stats['users_count'] }}</div>
            </div>
        </div>
    @endif

    @if ($stats['duplicate_people_count'] !== null)
        <div class="col-6 col-xl-3">
            <a href="{{ route('admin.appointments.duplicates') }}" class="text-decoration-none text-dark">
                <div class="psl-card-soft h-100" style="border-left: 5px solid var(--psl-amber);">
                    <div class="small psl-text-muted fw-bold">Perlu Review Nama Ganda</div>
                    <div class="h2 fw-bold mt-1 mb-0">{{ $stats['duplicate_people_count'] }}</div>
                </div>
            </a>
        </div>
    @endif
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="psl-card h-100">
            <h2 class="h4 mb-3">Role Aktif Anda</h2>
            @forelse ($activeRoles as $assignment)
                <div class="psl-card-soft mb-2 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <div class="fw-bold">{{ $assignment->role?->name }}</div>
                        <small class="psl-text-muted"><code>{{ $assignment->role?->code }}</code></small>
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
            <h2 class="h4 mb-3">Permission Set Tambahan</h2>
            @forelse ($activePermissionSets as $assignment)
                <div class="psl-card-soft mb-2 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <div class="fw-bold">{{ $assignment->permissionSet?->name }}</div>
                        <small class="psl-text-muted"><code>{{ $assignment->permissionSet?->code }}</code></small>
                    </div>
                    <span class="psl-badge psl-bg-violet">
                        {{ $assignment->scope_type }}{{ $assignment->scope_id ? ': '.$assignment->scope_id : '' }}
                    </span>
                </div>
            @empty
                <p class="psl-text-muted mb-0">Belum ada permission set tambahan (Komsos/Editor atau Koordinator Liturgi).</p>
            @endforelse
        </div>
    </div>
</div>

@if ($recentLogs->isNotEmpty())
    <div class="psl-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h4 mb-0">Aktivitas Terbaru (Audit Log)</h2>
            <a href="{{ route('admin.audit.index') }}" class="small fw-bold">Lihat semua &rarr;</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Waktu (WIB)</th>
                        <th>Aksi</th>
                        <th>Pelaku</th>
                        <th>Hasil</th>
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
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection

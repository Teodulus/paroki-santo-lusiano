@extends('layouts.admin')

@section('title', 'Manajemen Pengguna & RBAC — Dashboard')
@section('breadcrumb', 'Sistem / Pengguna & RBAC')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h2 mb-0">Manajemen Pengguna &amp; RBAC</h1>
    <form method="GET" class="d-flex gap-2">
        <input type="search" name="q" value="{{ $search }}" class="form-control psl-input" placeholder="Cari nama/email...">
        <button type="submit" class="btn btn-psl btn-psl-gold">Cari</button>
    </form>
</div>
<div class="psl-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Nama</th><th>Email</th><th>Status</th><th>Role Aktif</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @foreach ($users as $u)
                    <tr>
                        <td class="fw-semibold">{{ $u->name }}</td>
                        <td class="small">{{ $u->email }}</td>
                        <td><span class="psl-badge {{ $u->status === 'active' ? 'psl-bg-olive' : 'psl-bg-amber' }}">{{ $u->status }}</span></td>
                        <td class="small">
                            @foreach ($u->roleAssignments->where('is_active', true) as $a)
                                <span class="psl-badge psl-bg-gold me-1">{{ $a->role?->code }}</span>
                            @endforeach
                        </td>
                        <td class="text-end"><a href="{{ route('admin.users.show', $u) }}" class="btn btn-sm btn-psl btn-psl-surface">Kelola</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $users->links() }}</div>
@endsection

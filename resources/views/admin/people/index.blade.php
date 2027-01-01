@extends('layouts.admin')

@section('title', 'Data Umat — Dashboard')
@section('breadcrumb', 'Umat & Keluarga / Data Umat')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h2 mb-0">Data Umat</h1>
    @if (auth()->user()?->hasPermission('parishioners.manage'))
        <a href="{{ route('admin.people.create') }}" class="btn btn-psl btn-psl-primary">+ Tambah Umat</a>
    @endif
</div>

<div class="psl-card mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-7"><label class="form-label small">Cari Nama / Kode Internal</label><input type="search" name="q" value="{{ $search }}" class="form-control psl-input"></div>
        <div class="col-md-3">
            <label class="form-label small">Status</label>
            <select name="status" class="form-select psl-input">
                <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Semua</option>
            </select>
        </div>
        <div class="col-md-2"><button type="submit" class="btn btn-psl btn-psl-gold w-100">Filter</button></div>
    </form>
</div>

<div class="psl-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Kode</th><th>Nama Lengkap</th><th>Lingkungan</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse ($people as $p)
                    <tr>
                        <td><code>{{ $p->code }}</code></td>
                        <td class="fw-semibold">{{ $p->full_name }}</td>
                        <td class="small">{{ $p->currentAddress?->lingkungan ? $p->currentAddress->lingkungan->number.'. '.$p->currentAddress->lingkungan->name : '—' }}</td>
                        <td><span class="psl-badge {{ $p->is_active ? 'psl-bg-olive' : 'psl-bg-surface' }}">{{ $p->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td class="text-end"><a href="{{ route('admin.people.show', $p) }}" class="btn btn-sm btn-psl btn-psl-surface">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center psl-text-muted py-4">Tidak ada data umat dalam cakupan Anda.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $people->links() }}</div>
@endsection

@extends('layouts.admin')

@section('title', 'Manajemen Pengurus — Dashboard')
@section('breadcrumb', 'Wilayah & Pengurus / Pengurus')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h2 mb-0">Manajemen Pengurus</h1>
    @if (auth()->user()?->hasPermission('territorial.manage'))
        <div class="d-flex gap-2">
            <a href="{{ route('admin.appointments.duplicates') }}" class="btn btn-psl btn-psl-surface">Review Nama Ganda</a>
            <a href="{{ route('admin.appointments.create') }}" class="btn btn-psl btn-psl-primary">+ Tambah Penugasan</a>
        </div>
    @endif
</div>

<div class="psl-card mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-5"><label class="form-label small">Cari Nama Pengurus</label><input type="search" name="q" value="{{ $search }}" class="form-control psl-input"></div>
        <div class="col-md-3">
            <label class="form-label small">Tingkat</label>
            <select name="level" class="form-select psl-input">
                <option value="">Semua Tingkat</option>
                <option value="wilayah" {{ $level === 'wilayah' ? 'selected' : '' }}>Wilayah</option>
                <option value="lingkungan" {{ $level === 'lingkungan' ? 'selected' : '' }}>Lingkungan</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small">Status</label>
            <select name="status" class="form-select psl-input">
                <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="ended" {{ $status === 'ended' ? 'selected' : '' }}>Selesai</option>
                <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Semua</option>
            </select>
        </div>
        <div class="col-md-2"><button type="submit" class="btn btn-psl btn-psl-gold w-100">Filter</button></div>
    </form>
</div>

<div class="psl-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Nama</th><th>Jabatan</th><th>Unit</th><th>Masa Bakti</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse ($appointments as $a)
                    <tr>
                        <td class="fw-semibold">
                            {{ $a->person?->full_name }}
                            @if ($a->person?->possible_duplicate)
                                <span class="psl-badge psl-bg-amber ms-1">Cek Duplikat</span>
                            @endif
                        </td>
                        <td>{{ $a->position?->name }}</td>
                        <td class="small">{{ $a->wilayah ? 'Wil. '.$a->wilayah->name : 'Lingk. '.$a->lingkungan?->number.'. '.$a->lingkungan?->name }}</td>
                        <td class="small">{{ $a->term?->code }}</td>
                        <td><span class="psl-badge {{ $a->status === 'active' ? 'psl-bg-olive' : 'psl-bg-surface' }}">{{ $a->status }}</span></td>
                        <td class="text-end">
                            @if ($a->status === 'active' && auth()->user()?->hasPermission('territorial.manage'))
                                <form method="POST" action="{{ route('admin.appointments.end', $a) }}" onsubmit="return confirm('Akhiri penugasan ini? Histori akan tetap tersimpan.')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-psl btn-psl-surface">Akhiri</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center psl-text-muted py-4">Tidak ada data penugasan sesuai filter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $appointments->links() }}</div>
@endsection

@extends('layouts.admin')

@section('title', 'Manajemen Lingkungan — Dashboard')
@section('breadcrumb', 'Wilayah & Pengurus / Lingkungan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h2 mb-0">Daftar Lingkungan</h1>
    <form method="GET" class="d-flex gap-2">
        <input type="search" name="q" value="{{ $search }}" class="form-control psl-input" placeholder="Cari nama/nomor/wilayah...">
        <button class="btn btn-psl btn-psl-gold" type="submit">Cari</button>
    </form>
</div>
<div class="psl-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>No.</th><th>Lingkungan</th><th>Wilayah</th><th>Keluarga</th><th>Pengurus</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse ($lingkungan as $l)
                    <tr>
                        <td class="fw-bold">{{ $l->number }}</td>
                        <td class="fw-semibold">{{ $l->name }}</td>
                        <td class="small">{{ $l->wilayah?->name }}</td>
                        <td>{{ $l->families_count }}</td>
                        <td>{{ $l->appointments_count }}</td>
                        <td class="text-end"><a href="{{ route('admin.territory.lingkungan.show', $l) }}" class="btn btn-sm btn-psl btn-psl-surface">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center psl-text-muted py-4">Tidak ada lingkungan dalam cakupan akses Anda.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $lingkungan->links() }}</div>
@endsection

@extends('layouts.admin')

@section('title', 'Manajemen Wilayah — Dashboard')
@section('breadcrumb', 'Wilayah & Pengurus / Wilayah')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h2 mb-0">Daftar Wilayah</h1>
    <form method="GET" class="d-flex gap-2">
        <input type="search" name="q" value="{{ $search }}" class="form-control psl-input" placeholder="Cari wilayah...">
        <button class="btn btn-psl btn-psl-gold" type="submit">Cari</button>
    </form>
</div>
<div class="psl-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Kode</th><th>Nama Wilayah</th><th>Induk</th><th>Lingkungan</th><th>Pengurus Aktif</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse ($wilayah as $w)
                    <tr>
                        <td><code>{{ $w->code }}</code></td>
                        <td class="fw-bold">{{ $w->name }}</td>
                        <td class="small">{{ $w->stasi?->name ?? 'Gereja Utama' }}</td>
                        <td>{{ $w->lingkungan_count }}</td>
                        <td>{{ $w->appointments_count }}</td>
                        <td class="text-end"><a href="{{ route('admin.territory.wilayah.show', $w) }}" class="btn btn-sm btn-psl btn-psl-surface">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center psl-text-muted py-4">Tidak ada wilayah dalam cakupan akses Anda.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $wilayah->links() }}</div>
@endsection

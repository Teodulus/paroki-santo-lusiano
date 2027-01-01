@extends('layouts.admin')

@section('title', 'Manajemen Stasi — Dashboard')
@section('breadcrumb', 'Wilayah & Pengurus / Stasi')

@section('content')
<h1 class="h2 mb-3">Daftar Stasi</h1>
<div class="psl-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Kode</th><th>Nama Stasi</th><th>Jumlah Wilayah</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse ($stasi as $s)
                    <tr>
                        <td><code>{{ $s->code }}</code></td>
                        <td class="fw-bold">{{ $s->name }}</td>
                        <td>{{ $s->wilayah_count }}</td>
                        <td><span class="psl-badge psl-bg-olive">{{ $s->verification_status }}</span></td>
                        <td class="text-end"><a href="{{ route('admin.territory.stasi.show', $s) }}" class="btn btn-sm btn-psl btn-psl-surface">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center psl-text-muted py-4">Tidak ada stasi dalam cakupan akses Anda.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

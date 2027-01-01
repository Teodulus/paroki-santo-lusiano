@extends('layouts.admin')

@section('title', 'Data Keluarga — Dashboard')
@section('breadcrumb', 'Umat & Keluarga / Data Keluarga')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h2 mb-0">Data Keluarga</h1>
    @if (auth()->user()?->hasPermission('parishioners.manage'))
        <a href="{{ route('admin.families.create') }}" class="btn btn-psl btn-psl-primary">+ Tambah Keluarga</a>
    @endif
</div>
<div class="psl-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Kode Keluarga</th><th>Lingkungan</th><th>Alamat</th><th>Anggota</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse ($families as $f)
                    <tr>
                        <td><code>{{ $f->family_code }}</code></td>
                        <td>{{ $f->lingkungan?->number }}. {{ $f->lingkungan?->name }}</td>
                        <td class="small">{{ $f->current_address ?? '—' }}</td>
                        <td>{{ $f->members_count }}</td>
                        <td class="text-end"><a href="{{ route('admin.families.show', $f) }}" class="btn btn-sm btn-psl btn-psl-surface">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center psl-text-muted py-4">Belum ada data keluarga.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $families->links() }}</div>
@endsection

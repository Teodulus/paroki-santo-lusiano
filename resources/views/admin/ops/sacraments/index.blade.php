@extends('layouts.admin')

@section('title', 'Manajemen Sakramen — Dashboard')
@section('breadcrumb', 'Operasional / Sakramen')

@section('content')
<h1 class="h2 mb-3">Pelayanan Sakramen</h1>

<div class="psl-card mb-4">
    <h2 class="h5 mb-3">Buat Pengajuan Baru</h2>
    <form method="POST" action="{{ route('admin.ops.sacraments.store') }}" class="row g-3">
        @csrf
        <div class="col-md-4">
            <label class="form-label small">Jenis Pelayanan *</label>
            <select name="sacrament_type_id" class="form-select psl-input" required>
                @foreach ($types as $t)<option value="{{ $t->id }}">{{ $t->name }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label small">Nama Pemohon *</label>
            <input type="text" name="applicant_name" class="form-control psl-input" required>
        </div>
        <div class="col-md-4 d-flex align-items-end">
            <button type="submit" class="btn btn-psl btn-psl-primary w-100">Kirim Pengajuan</button>
        </div>
    </form>
</div>

<div class="psl-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Nomor</th><th>Jenis</th><th>Pemohon</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse ($applications as $a)
                    <tr>
                        <td><code>{{ $a->application_number }}</code></td>
                        <td>{{ $a->type_name }}</td>
                        <td class="fw-semibold">{{ $a->applicant_name }}</td>
                        <td><span class="psl-badge psl-bg-gold">{{ $a->status }}</span></td>
                        <td class="text-end"><a href="{{ route('admin.ops.sacraments.show', $a->id) }}" class="btn btn-sm btn-psl btn-psl-surface">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center psl-text-muted py-4">Belum ada pengajuan sakramen.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $applications->links() }}</div>
@endsection

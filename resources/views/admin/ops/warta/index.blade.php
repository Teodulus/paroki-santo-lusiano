@extends('layouts.admin')

@section('title', 'Warta Paroki — Dashboard')
@section('breadcrumb', 'Operasional / Warta Paroki')

@section('content')
<h1 class="h2 mb-3">Manajemen Warta Paroki (PDF)</h1>
<div class="psl-card mb-4">
    <form method="POST" action="{{ route('admin.ops.warta.store') }}" enctype="multipart/form-data" class="row g-2 align-items-end">
        @csrf
        <div class="col-md-2"><label class="form-label small">Nomor Edisi</label><input type="text" name="issue_number" class="form-control psl-input" required></div>
        <div class="col-md-4"><label class="form-label small">Judul Edisi</label><input type="text" name="title" class="form-control psl-input" required></div>
        <div class="col-md-2"><label class="form-label small">Tanggal Terbit</label><input type="date" name="publish_date" class="form-control psl-input" required></div>
        <div class="col-md-3"><label class="form-label small">File PDF</label><input type="file" name="file" class="form-control psl-input" accept=".pdf" required></div>
        <div class="col-md-1"><button type="submit" class="btn btn-psl btn-psl-primary w-100">+</button></div>
    </form>
</div>
<div class="psl-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Edisi</th><th>Judul</th><th>Tanggal</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse ($editions as $e)
                    <tr>
                        <td><code>{{ $e->issue_number }}</code></td>
                        <td class="fw-bold">{{ $e->title }}</td>
                        <td>{{ $e->publish_date }}</td>
                        <td><span class="psl-badge psl-bg-gold">{{ $e->status }}</span></td>
                        <td class="text-end">
                            @if ($e->status === 'draft')
                                <form method="POST" action="{{ route('admin.ops.warta.publish', $e->id) }}">@csrf<button class="btn btn-sm btn-psl btn-psl-primary">Terbitkan</button></form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center psl-text-muted py-4">Belum ada edisi Warta Paroki.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

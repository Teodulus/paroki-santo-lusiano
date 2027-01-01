@extends('layouts.admin')

@section('title', 'Kegiatan Paroki — Dashboard')
@section('breadcrumb', 'Operasional / Kegiatan')

@section('content')
<h1 class="h2 mb-3">Kegiatan &amp; Acara Paroki</h1>
@if (auth()->user()?->hasPermission('activity.manage'))
<div class="psl-card mb-4">
    <form method="POST" action="{{ route('admin.ops.activities.store') }}" class="row g-2 align-items-end">
        @csrf
        <div class="col-md-3"><label class="form-label small">Kategori</label><select name="activity_category_id" class="form-select psl-input">@foreach ($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
        <div class="col-md-4"><label class="form-label small">Judul Kegiatan *</label><input type="text" name="title" class="form-control psl-input" required></div>
        <div class="col-md-2"><label class="form-label small">Mulai *</label><input type="datetime-local" name="starts_at" class="form-control psl-input" required></div>
        <div class="col-md-1"><label class="form-label small">Kuota</label><input type="number" name="quota" class="form-control psl-input" min="1"></div>
        <div class="col-md-2"><button type="submit" class="btn btn-psl btn-psl-primary w-100">Buat</button></div>
    </form>
</div>
@endif
<div class="psl-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Judul</th><th>Kategori</th><th>Waktu</th><th>Kuota</th><th>Status</th></tr></thead>
            <tbody>
                @forelse ($activities as $a)
                    <tr><td class="fw-bold">{{ $a->title }}</td><td>{{ $a->category_name }}</td><td class="small">{{ $a->starts_at }}</td><td>{{ $a->quota ?? '∞' }}</td><td><span class="psl-badge psl-bg-gold">{{ $a->status }}</span></td></tr>
                @empty
                    <tr><td colspan="5" class="text-center psl-text-muted py-4">Belum ada kegiatan terdaftar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

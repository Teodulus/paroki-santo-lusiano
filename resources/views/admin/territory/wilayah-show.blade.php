@extends('layouts.admin')

@section('title', 'Wilayah '.$wilayah->name.' — Dashboard')
@section('breadcrumb', 'Wilayah / '.$wilayah->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h2 mb-0">Wilayah {{ $wilayah->name }}</h1>
        <small class="psl-text-muted">{{ $wilayah->stasi?->name ?? 'Gereja Utama Santo Lusiano' }} &bull; <code>{{ $wilayah->code }}</code></small>
    </div>
    <a href="{{ route('admin.territory.wilayah') }}" class="btn btn-psl btn-psl-surface">&larr; Kembali</a>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="psl-card h-100">
            <h2 class="h4 mb-3">Pengurus Wilayah Aktif</h2>
            <ul class="list-group list-group-flush">
                @forelse ($wilayah->appointments as $a)
                    <li class="list-group-item bg-transparent d-flex justify-content-between">
                        <div>
                            <div class="fw-bold">{{ $a->person?->full_name }}</div>
                            <small class="psl-text-muted">{{ $a->position?->name }}</small>
                        </div>
                        <span class="psl-badge psl-bg-gold">{{ $a->term?->code }}</span>
                    </li>
                @empty
                    <li class="list-group-item bg-transparent psl-text-muted">Belum ada pengurus aktif.</li>
                @endforelse
            </ul>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="psl-card h-100">
            <h2 class="h4 mb-3">Lingkungan ({{ $wilayah->lingkungan->count() }})</h2>
            <ul class="list-group list-group-flush">
                @foreach ($wilayah->lingkungan as $l)
                    <li class="list-group-item bg-transparent d-flex justify-content-between align-items-center">
                        <span><strong>{{ $l->number }}.</strong> {{ $l->name }}</span>
                        <a href="{{ route('admin.territory.lingkungan.show', $l) }}" class="btn btn-sm btn-psl btn-psl-surface">Detail</a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection

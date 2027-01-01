@extends('layouts.admin')

@section('title', 'Lingkungan '.$lingkungan->number.'. '.$lingkungan->name.' — Dashboard')
@section('breadcrumb', 'Lingkungan / '.$lingkungan->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h2 mb-0">{{ $lingkungan->number }}. {{ $lingkungan->name }}</h1>
        <small class="psl-text-muted">Wilayah {{ $lingkungan->wilayah?->name }} &bull; {{ $lingkungan->wilayah?->stasi?->name ?? 'Gereja Utama' }}</small>
    </div>
    <a href="{{ route('admin.territory.lingkungan') }}" class="btn btn-psl btn-psl-surface">&larr; Kembali</a>
</div>
<div class="psl-card mb-4">
    <h2 class="h4 mb-3">Pengurus Lingkungan Aktif</h2>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Jabatan</th><th>Nama</th><th>Masa Bakti</th></tr></thead>
            <tbody>
                @forelse ($lingkungan->appointments as $a)
                    <tr>
                        <td>{{ $a->position?->name }}</td>
                        <td class="fw-semibold">{{ $a->person?->full_name }}</td>
                        <td><span class="psl-badge psl-bg-gold">{{ $a->term?->code }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="psl-text-muted">Belum ada pengurus aktif.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

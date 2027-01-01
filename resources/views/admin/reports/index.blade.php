@extends('layouts.admin')

@section('title', 'Laporan Dasar — Dashboard')
@section('breadcrumb', 'Laporan Dasar')

@section('content')
<h1 class="h2 mb-3">Laporan Dasar Paroki</h1>
<p class="psl-text-muted mb-4">Seluruh angka berasal langsung dari database aktual sesuai cakupan kewenangan Anda.</p>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="psl-card"><div class="small fw-bold psl-text-muted">Stasi</div><div class="display-6 fw-bold">{{ $summary['stasi'] }}</div></div></div>
    <div class="col-6 col-lg-3"><div class="psl-card"><div class="small fw-bold psl-text-muted">Wilayah</div><div class="display-6 fw-bold">{{ $summary['wilayah'] }}</div></div></div>
    <div class="col-6 col-lg-3"><div class="psl-card"><div class="small fw-bold psl-text-muted">Lingkungan</div><div class="display-6 fw-bold">{{ $summary['lingkungan'] }}</div></div></div>
    <div class="col-6 col-lg-3"><div class="psl-card"><div class="small fw-bold psl-text-muted">Pengurus Aktif</div><div class="display-6 fw-bold">{{ $summary['appointments_active'] }}</div></div></div>
</div>

<div class="psl-card">
    <h2 class="h4 mb-3">Distribusi Lingkungan per Wilayah</h2>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Wilayah</th><th>Induk</th><th class="text-end">Jumlah Lingkungan</th></tr></thead>
            <tbody>
                @foreach ($distribution as $w)
                    <tr>
                        <td class="fw-semibold">{{ $w->name }}</td>
                        <td class="small">{{ $w->stasi?->name ?? 'Gereja Utama' }}</td>
                        <td class="text-end fw-bold">{{ $w->lingkungan_count }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

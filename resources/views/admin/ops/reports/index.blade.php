@extends('layouts.admin')

@section('title', 'Laporan Operasional — Dashboard')
@section('breadcrumb', 'Operasional / Laporan')

@section('content')
<h1 class="h2 mb-3">Laporan Operasional Paroki</h1>
<div class="row g-3">
    <div class="col-6 col-lg-3"><div class="psl-card"><div class="small fw-bold psl-text-muted">Pengajuan Sakramen</div><div class="display-6 fw-bold">{{ $report['sacraments_total'] }}</div></div></div>
    <div class="col-6 col-lg-3"><div class="psl-card"><div class="small fw-bold psl-text-muted">Sakramen Selesai</div><div class="display-6 fw-bold">{{ $report['sacraments_completed'] }}</div></div></div>
    <div class="col-6 col-lg-3"><div class="psl-card"><div class="small fw-bold psl-text-muted">Total Kegiatan</div><div class="display-6 fw-bold">{{ $report['activities_total'] }}</div></div></div>
    <div class="col-6 col-lg-3"><div class="psl-card"><div class="small fw-bold psl-text-muted">Organisasi Kategorial</div><div class="display-6 fw-bold">{{ $report['organizations_total'] }}</div></div></div>
    <div class="col-6 col-lg-3"><div class="psl-card-soft"><div class="small fw-bold psl-text-muted">Berita Terbit</div><div class="h3 fw-bold mb-0">{{ $report['news_published'] }}</div></div></div>
    <div class="col-6 col-lg-3"><div class="psl-card-soft"><div class="small fw-bold psl-text-muted">Warta Terbit</div><div class="h3 fw-bold mb-0">{{ $report['warta_published'] }}</div></div></div>
    @if ($report['finance_income'] !== null)
        <div class="col-6 col-lg-3"><div class="psl-card-soft"><div class="small fw-bold psl-text-muted">Pemasukan Posted</div><div class="h4 fw-bold mb-0">Rp {{ number_format($report['finance_income'], 0, ',', '.') }}</div></div></div>
        <div class="col-6 col-lg-3"><div class="psl-card-soft"><div class="small fw-bold psl-text-muted">Pengeluaran Posted</div><div class="h4 fw-bold mb-0">Rp {{ number_format($report['finance_expense'], 0, ',', '.') }}</div></div></div>
    @endif
</div>
@endsection

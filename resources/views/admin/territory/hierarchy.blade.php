@extends('layouts.admin')

@section('title', 'Hierarki Paroki — Dashboard')
@section('breadcrumb', 'Wilayah & Pengurus / Hierarki Paroki')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h2 mb-1">Hierarki Teritorial Paroki</h1>
        <p class="psl-text-muted mb-0">Struktur ditampilkan sesuai cakupan unit dan wilayah yang menjadi kewenangan Anda.</p>
    </div>
</div>

@if ($mainWilayah->isNotEmpty())
    <div class="psl-card mb-4">
        <div class="d-flex align-items-center gap-2 mb-3">
            <span class="psl-badge psl-bg-crimson">Gereja Utama</span>
            <h2 class="h4 mb-0">Paroki Santo Lusiano ({{ $mainWilayah->count() }} Wilayah)</h2>
        </div>
        <div class="row g-2">
            @foreach ($mainWilayah as $w)
                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('admin.territory.wilayah.show', $w) }}" class="text-decoration-none text-dark">
                        <div class="psl-card-soft d-flex justify-content-between align-items-center">
                            <span class="fw-semibold">{{ $w->name }}</span>
                            <span class="psl-badge psl-bg-gold">{{ $w->lingkungan_count }}</span>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
@endif

@if ($stasi->isNotEmpty())
    <div class="psl-card">
        <div class="d-flex align-items-center gap-2 mb-3">
            <span class="psl-badge psl-bg-sapphire">Stasi</span>
            <h2 class="h4 mb-0">Daftar Stasi ({{ $stasi->count() }})</h2>
        </div>
        <div class="row g-3">
            @foreach ($stasi as $s)
                <div class="col-md-6">
                    <div class="psl-card-soft h-100">
                        <a href="{{ route('admin.territory.stasi.show', $s) }}" class="fw-bold fs-5 text-decoration-none">{{ $s->name }}</a>
                        <ul class="mt-2 mb-0 ps-3 small">
                            @foreach ($s->wilayah as $w)
                                <li>
                                    <a href="{{ route('admin.territory.wilayah.show', $w) }}">Wilayah {{ $w->name }}</a>
                                    ({{ $w->lingkungan_count }} Lingkungan)
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif
@endsection

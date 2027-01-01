@extends('layouts.public')

@section('title', 'Warta Paroki — Paroki Santo Lusiano')
@section('meta_description', 'Arsip edisi Warta Paroki Santo Lusiano, Jatiluhur Selatan.')

@section('content')
<x-public.page-header
    title="Warta Paroki"
    subtitle="Arsip edisi Warta Paroki mingguan dalam format dokumen PDF."
    badge="Arsip Publik"
    badgeClass="psl-bg-violet"
    :breadcrumbs="[['label' => 'Warta Paroki']]"
/>

<div class="container py-5">
    @if ($editions->isNotEmpty())
        <div class="row g-3">
            @foreach ($editions as $edition)
                <div class="col-md-6 col-lg-4">
                    <div class="psl-card h-100 d-flex flex-column justify-content-between">
                        <div>
                            <span class="psl-badge psl-bg-violet mb-2">{{ $edition->issue_number }}</span>
                            <h2 class="h4 mb-1">{{ $edition->title }}</h2>
                            <div class="small psl-text-muted mb-2">Terbit: {{ $edition->publish_date }}</div>
                            @if ($edition->summary)
                                <p class="small mb-0">{{ $edition->summary }}</p>
                            @endif
                        </div>
                        @if ($edition->storage_path)
                            <a href="{{ asset('storage/'.$edition->storage_path) }}" class="btn btn-psl btn-psl-gold w-100 mt-3" target="_blank" rel="noopener">
                                <i class="bi bi-file-earmark-pdf me-1"></i> Lihat / Unduh PDF
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-4">{{ $editions->links() }}</div>
    @else
        <div class="psl-card">
            <x-public.unverified-notice
                label="DATA MENUNGGU KONFIRMASI"
                message="Belum ada edisi PDF Warta Paroki yang diunggah dan disetujui untuk publikasi."
            />
        </div>
    @endif
</div>
@endsection

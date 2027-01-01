@extends('layouts.public')

@section('title', 'Peta Paroki — Paroki Santo Lusiano')
@section('meta_description', 'Peta referensi visual wilayah Paroki Santo Lusiano: 1 Gereja Utama, 6 stasi, 22 wilayah, 86 lingkungan, dan 4 kapel.')

@section('content')
<x-public.page-header
    title="Peta Lingkungan Paroki"
    subtitle="Referensi visual sebaran 1 Gereja Utama, 6 Stasi, 22 Wilayah, 86 Lingkungan, dan 4 Kapel."
    badge="Referensi Visual"
    badgeClass="psl-bg-olive"
    :breadcrumbs="[
        ['label' => 'Wilayah Paroki', 'url' => route('territory.stasi.index')],
        ['label' => 'Peta Paroki'],
    ]"
/>

<div class="container py-5">
    <div class="psl-map-frame mb-4">
        <img
            src="{{ asset('images/peta-paroki-santo-lusiano.jpg') }}"
            alt="Peta Lingkungan Paroki Santo Lusiano Jatiluhur Selatan, 22 Wilayah dan 86 Lingkungan"
            class="img-fluid w-100"
            loading="lazy"
        >
    </div>

    <x-public.unverified-notice
        label="CATATAN AUDIT PETA — DATA MENUNGGU KONFIRMASI"
        message="Tabel tertulis (6 stasi, 22 wilayah, 86 lingkungan nomor 1–86) menjadi sumber kebenaran utama. Pada gambar peta terdapat label nomor ganda (6, 8, 13, 33, 48, 76) dan nomor 9 tidak tampak pada Wilayah St. Paulus; koordinat geografis resmi juga belum tersedia sehingga pin interaktif tidak dibuat berdasarkan perkiraan."
    />

    <div class="row g-4 mt-2">
        <div class="col-lg-6">
            <div class="psl-card h-100">
                <h2 class="h4 mb-3">10 Wilayah Gereja Utama</h2>
                <div class="list-group list-group-flush">
                    @foreach ($mainWilayah as $w)
                        <a href="{{ route('territory.wilayah.show', $w->code) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center bg-transparent">
                            <span class="fw-semibold">{{ $w->name }}</span>
                            <span class="psl-badge psl-bg-gold">{{ $w->lingkungan_count }} Lingk.</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="psl-card h-100">
                <h2 class="h4 mb-3">6 Stasi &amp; 12 Wilayah Stasi</h2>
                @foreach ($stasi as $s)
                    <div class="psl-card-soft mb-2">
                        <a href="{{ route('territory.stasi.show', $s->code) }}" class="fw-bold text-decoration-none">{{ $s->name }}</a>
                        <div class="small psl-text-muted mt-1">
                            @foreach ($s->wilayah as $w)
                                <a href="{{ route('territory.wilayah.show', $w->code) }}" class="me-2">{{ $w->name }} ({{ $w->lingkungan_count }})</a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
                <hr>
                <h3 class="h5 mb-2">4 Kapel (DATA MENUNGGU KONFIRMASI)</h3>
                <ul class="small mb-0">
                    @foreach ($chapels as $c)
                        <li>{{ $c->name }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

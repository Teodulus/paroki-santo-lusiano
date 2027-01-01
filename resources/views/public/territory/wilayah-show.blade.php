@extends('layouts.public')

@section('title', 'Wilayah '.$wilayah->name.' — Paroki Santo Lusiano')
@section('meta_description', 'Daftar lingkungan di Wilayah '.$wilayah->name.', Paroki Santo Lusiano.')

@section('content')
<x-public.page-header
    :title="'Wilayah '.$wilayah->name"
    :subtitle="$wilayah->stasi ? 'Bagian dari '.$wilayah->stasi->name : 'Bagian dari Gereja Utama Santo Lusiano'"
    badge="Wilayah"
    badgeClass="psl-bg-olive"
    :breadcrumbs="[
        ['label' => '22 Wilayah', 'url' => route('territory.wilayah.index')],
        ['label' => $wilayah->name],
    ]"
/>

<div class="container py-5">
    <div class="mb-4">
        <x-public.unverified-notice
            label="PRIVASI & STATUS PUBLIKASI"
            message="Nama pengurus wilayah dan kontak resmi belum ditampilkan secara publik sebelum ada persetujuan publikasi resmi dari Paroki Santo Lusiano."
        />
    </div>

    <div class="psl-card">
        <h2 class="h4 mb-3">Daftar Lingkungan ({{ $wilayah->lingkungan->count() }})</h2>
        <div class="row g-3">
            @foreach ($wilayah->lingkungan as $l)
                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('territory.lingkungan.show', $l->number) }}" class="text-decoration-none text-dark">
                        <div class="psl-card-soft h-100">
                            <span class="psl-badge psl-bg-gold mb-2">No. {{ $l->number }}</span>
                            <h3 class="h5 mb-1">{{ $l->name }}</h3>
                            <small class="psl-text-muted">Lihat detail lingkungan &rarr;</small>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

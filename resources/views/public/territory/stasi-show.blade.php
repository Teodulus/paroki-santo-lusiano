@extends('layouts.public')

@section('title', $stasi->name.' — Paroki Santo Lusiano')
@section('meta_description', 'Detail '.$stasi->name.' beserta wilayah dan daftar lingkungan di bawahnya.')

@section('content')
<x-public.page-header
    :title="$stasi->name"
    subtitle="Detail stasi, wilayah binaan, dan daftar lingkungan."
    badge="Stasi"
    badgeClass="psl-bg-sapphire"
    :breadcrumbs="[
        ['label' => '6 Stasi', 'url' => route('territory.stasi.index')],
        ['label' => $stasi->name],
    ]"
/>

<div class="container py-5">
    <div class="mb-4">
        <x-public.unverified-notice
            label="DATA MENUNGGU KONFIRMASI"
            message="Alamat lengkap, koordinat peta, kontak resmi, serta jadwal Misa untuk stasi ini belum diverifikasi."
        />
    </div>

    <div class="row g-4">
        @foreach ($stasi->wilayah as $w)
            <div class="col-lg-6">
                <div class="psl-card h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h4 mb-0">Wilayah {{ $w->name }}</h2>
                        <a href="{{ route('territory.wilayah.show', $w->code) }}" class="small fw-bold">Detail &rarr;</a>
                    </div>
                    <div class="list-group list-group-flush">
                        @foreach ($w->lingkungan as $l)
                            <a href="{{ route('territory.lingkungan.show', $l->number) }}" class="list-group-item list-group-item-action bg-transparent d-flex justify-content-between">
                                <span><strong>{{ $l->number }}.</strong> {{ $l->name }}</span>
                                <span class="small psl-text-muted">Detail &rarr;</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

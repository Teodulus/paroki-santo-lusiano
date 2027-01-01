@extends('layouts.public')

@section('title', 'Direktori 22 Wilayah — Paroki Santo Lusiano')
@section('meta_description', 'Daftar lengkap 22 wilayah Paroki Santo Lusiano (10 wilayah Gereja Utama dan 12 wilayah Stasi).')

@section('content')
<x-public.page-header
    title="Direktori 22 Wilayah"
    subtitle="10 wilayah Gereja Utama dan 12 wilayah pada enam stasi."
    badge="22 Wilayah"
    badgeClass="psl-bg-olive"
    :breadcrumbs="[['label' => '22 Wilayah']]"
/>

<div class="container py-5">
    <div class="row g-3">
        @foreach ($wilayah as $w)
            <div class="col-md-6 col-lg-4">
                <div class="psl-card-soft h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="psl-badge {{ $w->wilayah_type === 'main_church' ? 'psl-bg-crimson' : 'psl-bg-sapphire' }}">
                                {{ $w->wilayah_type === 'main_church' ? 'Gereja Utama' : $w->stasi?->name }}
                            </span>
                            <small class="fw-bold">{{ $w->lingkungan_count }} Lingk.</small>
                        </div>
                        <h2 class="h5 mb-2">Wilayah {{ $w->name }}</h2>
                    </div>
                    <a href="{{ route('territory.wilayah.show', $w->code) }}" class="btn btn-psl btn-psl-surface w-100 mt-2">
                        Lihat Lingkungan
                    </a>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-4">{{ $wilayah->links() }}</div>
</div>
@endsection

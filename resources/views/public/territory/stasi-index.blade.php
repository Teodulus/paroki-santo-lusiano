@extends('layouts.public')

@section('title', 'Daftar 6 Stasi — Paroki Santo Lusiano')
@section('meta_description', 'Direktori resmi enam stasi Paroki Santo Lusiano beserta dua belas wilayah di bawahnya.')

@section('content')
<x-public.page-header
    title="Direktori 6 Stasi"
    subtitle="Seluruh stasi aktif di bawah pelayanan Paroki Santo Lusiano, masing-masing menaungi dua wilayah."
    badge="6 Stasi • 12 Wilayah"
    badgeClass="psl-bg-sapphire"
    :breadcrumbs="[['label' => '6 Stasi']]"
/>

<div class="container py-5">
    <div class="row g-4">
        @foreach ($stasi as $s)
            <div class="col-md-6 col-lg-4">
                <div class="psl-folder-wrap">
                    <div class="psl-folder-tab psl-bg-sapphire"></div>
                    <div class="psl-folder-card d-flex flex-column">
                        <h2 class="h4 mb-2">{{ $s->name }}</h2>
                        <ul class="small psl-text-muted ps-3 mb-3 flex-grow-1">
                            @foreach ($s->wilayah as $w)
                                <li>Wilayah {{ $w->name }} ({{ $w->lingkungan_count }} Lingkungan)</li>
                            @endforeach
                        </ul>
                        <a href="{{ route('territory.stasi.show', $s->code) }}" class="btn btn-psl btn-psl-gold w-100">
                            Lihat Detail Stasi
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

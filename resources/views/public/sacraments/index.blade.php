@extends('layouts.public')

@section('title', 'Pelayanan Sakramen — Paroki Santo Lusiano')
@section('meta_description', 'Informasi publik pelayanan sakramen: Baptis, Komuni Pertama, Krisma, Katekumen, Perkawinan, Pengurapan Orang Sakit, dan umat berpindah.')

@section('content')
<x-public.page-header
    title="Pelayanan Sakramen"
    subtitle="Panduan informasi publik pelayanan sakramen dan pastoral Paroki Santo Lusiano."
    badge="Informasi Publik"
    badgeClass="psl-bg-sapphire"
    :breadcrumbs="[['label' => 'Pelayanan Sakramen']]"
/>

<div class="container py-5">
    <div class="row g-4">
        @foreach ($sacraments as $slug => $item)
            <div class="col-md-6 col-lg-4">
                <div class="psl-folder-wrap">
                    <div class="psl-folder-tab" style="background-color: {{ $item['color'] }};"></div>
                    <div class="psl-folder-card d-flex flex-column justify-content-between">
                        <div>
                            <span class="psl-icon-box text-white mb-3" style="background-color: {{ $item['color'] }};">
                                <i class="bi {{ $item['icon'] }}"></i>
                            </span>
                            <h2 class="h4 mb-2">{{ $item['title'] }}</h2>
                            <p class="small psl-text-muted mb-3">{{ $item['summary'] }}</p>
                        </div>
                        <a href="{{ route('sacraments.show', $slug) }}" class="btn btn-psl btn-psl-surface w-100">
                            Lihat Informasi
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

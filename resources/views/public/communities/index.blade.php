@extends('layouts.public')

@section('title', 'Kegiatan & Komunitas Kategorial — Paroki Santo Lusiano')
@section('meta_description', 'Profil organisasi kategorial dan kelompok pelayanan di Paroki Santo Lusiano.')

@section('content')
<x-public.page-header
    title="Kegiatan & Komunitas"
    subtitle="Direktori organisasi kategorial dan kelompok pelayanan Paroki Santo Lusiano."
    badge="Kategorial"
    badgeClass="psl-bg-violet"
    :breadcrumbs="[['label' => 'Kegiatan & Komunitas']]"
/>

<div class="container py-5">
    <div class="row g-4">
        @foreach ($communities as $slug => $c)
            <div class="col-md-6 col-lg-3">
                <a href="{{ route('communities.show', $slug) }}" class="text-decoration-none text-dark">
                    <div class="psl-card-soft h-100">
                        <span class="psl-icon-box text-white mb-3" style="background-color: {{ $c['color'] }};">
                            <i class="bi {{ $c['icon'] }}"></i>
                        </span>
                        <h2 class="h5 mb-1">{{ $c['name'] }}</h2>
                        <p class="small psl-text-muted mb-0">{{ $c['full_name'] }}</p>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
</div>
@endsection

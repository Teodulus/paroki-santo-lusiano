@extends('layouts.public')

@section('title', $section['title'].' — Paroki Santo Lusiano')
@section('meta_description', $section['subtitle'])

@section('content')
<x-public.page-header
    :title="$section['title']"
    :subtitle="$section['subtitle']"
    :badge="$section['badge']"
    badgeClass="psl-bg-sapphire"
    :breadcrumbs="[
        ['label' => 'Profil Paroki'],
        ['label' => $section['title']],
    ]"
/>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-3">
            <div class="psl-card-soft">
                <div class="fw-bold small text-uppercase psl-text-muted mb-2">Navigasi Profil</div>
                <nav class="d-flex flex-column gap-1" aria-label="Submenu profil paroki">
                    @foreach ($sections as $key => $meta)
                        <a href="{{ route('profile.show', $key) }}"
                           class="psl-sidebar-link {{ $key === $slug ? 'active' : '' }}">
                            {{ $meta['title'] }}
                        </a>
                    @endforeach
                </nav>
            </div>
        </div>
        <div class="col-lg-9">
            <article class="psl-card">
                <x-public.unverified-notice
                    label="DATA MENUNGGU KONFIRMASI"
                    message="Naskah resmi, dokumen pastoral, serta susunan nama pengurus DPP/DKP masa bakti 2027–2030 untuk bagian ini belum dikonfirmasi oleh pihak paroki."
                />
                <p class="mt-4 psl-text-muted mb-0">
                    Bagian <strong>{{ $section['title'] }}</strong> disiapkan dengan tata letak editorial Minimal Neo-Brutalism yang mudah dibaca dan akan langsung diisi setelah dokumen resmi disetujui untuk publikasi.
                </p>
            </article>
        </div>
    </div>
</div>
@endsection

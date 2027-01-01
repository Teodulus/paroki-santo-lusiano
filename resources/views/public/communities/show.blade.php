@extends('layouts.public')

@section('title', $community['name'].' — Paroki Santo Lusiano')
@section('meta_description', 'Profil '.$community['full_name'].' di Paroki Santo Lusiano.')

@section('content')
<x-public.page-header
    :title="$community['name']"
    :subtitle="$community['full_name']"
    badge="Komunitas Kategorial"
    badgeClass="psl-bg-violet"
    :breadcrumbs="[
        ['label' => 'Komunitas', 'url' => route('communities.index')],
        ['label' => $community['name']],
    ]"
/>

<div class="container py-5">
    <div class="psl-card" style="max-width: 820px;">
        <x-public.unverified-notice
            label="DATA MENUNGGU KONFIRMASI"
            message="Profil lengkap, tujuan, jadwal kegiatan, kontak pengurus, dan tata cara bergabung komunitas ini masih menunggu konfirmasi dari pengurus terkait."
        />
        <div class="mt-4">
            <a href="{{ route('communities.index') }}" class="btn btn-psl btn-psl-surface">&larr; Semua Komunitas</a>
        </div>
    </div>
</div>
@endsection

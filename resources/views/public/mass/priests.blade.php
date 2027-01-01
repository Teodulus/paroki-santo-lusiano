@extends('layouts.public')

@section('title', 'Jadwal Imam — Paroki Santo Lusiano')
@section('meta_description', 'Informasi profil dan jadwal imam Paroki Santo Lusiano (menunggu konfirmasi resmi).')

@section('content')
<x-public.page-header
    title="Jadwal & Profil Imam"
    subtitle="Informasi resmi imam paroki dan rotasi tugas pelayanan."
    badge="Liturgi"
    badgeClass="psl-bg-violet"
    :breadcrumbs="[
        ['label' => 'Jadwal Misa', 'url' => route('mass.index')],
        ['label' => 'Jadwal Imam'],
    ]"
/>

<div class="container py-5">
    <div class="psl-card">
        <x-public.unverified-notice
            label="DATA MENUNGGU KONFIRMASI"
            message="Daftar nama imam, biografi publik, dan jadwal rotasi imam belum disahkan untuk dipublikasikan pada Tahap 3."
        />
    </div>
</div>
@endsection

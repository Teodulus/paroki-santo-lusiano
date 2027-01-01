@extends('layouts.public')

@section('title', 'Warta Paroki — Paroki Santo Lusiano')
@section('meta_description', 'Arsip edisi Warta Paroki Santo Lusiano, Jatiluhur Selatan.')

@section('content')
<x-public.page-header
    title="Warta Paroki"
    subtitle="Arsip edisi Warta Paroki mingguan dalam format dokumen PDF."
    badge="Arsip Publik"
    badgeClass="psl-bg-violet"
    :breadcrumbs="[['label' => 'Warta Paroki']]"
/>

<div class="container py-5">
    <div class="psl-card">
        <x-public.unverified-notice
            label="DATA MENUNGGU KONFIRMASI"
            message="Belum ada edisi PDF Warta Paroki yang diunggah dan disetujui untuk publikasi."
        />
    </div>
</div>
@endsection

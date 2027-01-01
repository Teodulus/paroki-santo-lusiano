@extends('layouts.public')

@section('title', 'Persembahan & Pelayanan Sosial — Paroki Santo Lusiano')
@section('meta_description', 'Informasi persembahan resmi terverifikasi dan program pelayanan sosial (PSE) Paroki Santo Lusiano.')

@section('content')
<x-public.page-header
    title="Persembahan & Pelayanan Sosial"
    subtitle="Informasi kanal persembahan terverifikasi dan karya Pelayanan Sosial Ekonomi (PSE)."
    badge="Transparansi"
    badgeClass="psl-bg-olive"
    :breadcrumbs="[['label' => 'Persembahan & Sosial']]"
/>

<div class="container py-5">
    <div class="psl-card">
        <x-public.unverified-notice
            label="DATA MENUNGGU KONFIRMASI"
            message="Nomor rekening resmi, QRIS, maupun laporan penyaluran dana DKP belum disahkan untuk dipublikasikan. Demi mencegah penipuan, tidak ada kanal pembayaran sementara yang ditampilkan."
        />
    </div>
</div>
@endsection

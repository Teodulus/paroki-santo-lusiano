@extends('layouts.public')

@section('title', 'Kontak & Sekretariat — Paroki Santo Lusiano')
@section('meta_description', 'Informasi alamat, jam layanan, dan kontak resmi Sekretariat Paroki Santo Lusiano.')

@section('content')
<x-public.page-header
    title="Kontak & Sekretariat"
    subtitle="Kanal komunikasi resmi Sekretariat Paroki Santo Lusiano, Jatiluhur Selatan."
    badge="Kontak Resmi"
    badgeClass="psl-bg-crimson"
    :breadcrumbs="[['label' => 'Kontak']]"
/>

<div class="container py-5">
    <div class="psl-card" style="max-width: 820px;">
        <x-public.unverified-notice
            label="DATA MENUNGGU KONFIRMASI"
            message="Alamat lengkap, nomor telepon, email resmi, jam pelayanan sekretariat, serta kontak darurat kedukaan dan orang sakit masih menunggu verifikasi resmi dari Sekretariat Paroki."
        />
        <div class="row g-3 mt-3">
            <div class="col-md-6"><div class="psl-card-soft"><strong>Alamat:</strong> DATA MENUNGGU KONFIRMASI</div></div>
            <div class="col-md-6"><div class="psl-card-soft"><strong>Jam Sekretariat:</strong> DATA MENUNGGU KONFIRMASI</div></div>
            <div class="col-md-6"><div class="psl-card-soft"><strong>Telepon / WhatsApp:</strong> DATA MENUNGGU KONFIRMASI</div></div>
            <div class="col-md-6"><div class="psl-card-soft"><strong>Email Resmi:</strong> DATA MENUNGGU KONFIRMASI</div></div>
        </div>
    </div>
</div>
@endsection

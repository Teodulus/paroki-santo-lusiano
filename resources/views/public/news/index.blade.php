@extends('layouts.public')

@section('title', 'Berita & Pengumuman — Paroki Santo Lusiano')
@section('meta_description', 'Kumpulan berita dan pengumuman resmi Paroki Santo Lusiano, Jatiluhur Selatan.')

@section('content')
<x-public.page-header
    title="Berita & Pengumuman"
    subtitle="Kabar resmi dan pengumuman yang telah disetujui untuk publikasi."
    badge="Informasi Publik"
    badgeClass="psl-bg-crimson"
    :breadcrumbs="[['label' => 'Berita & Pengumuman']]"
/>

<div class="container py-5">
    <div class="psl-card">
        <x-public.unverified-notice
            label="DATA MENUNGGU KONFIRMASI"
            message="Belum ada berita atau pengumuman resmi yang disetujui untuk tayang. Integrasi penuh dengan modul CMS dan alur persetujuan Komsos dijadwalkan pada Tahap 5."
        />
    </div>
</div>
@endsection

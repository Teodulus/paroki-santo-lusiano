@extends('layouts.public')

@section('title', $item['title'].' — Paroki Santo Lusiano')
@section('meta_description', $item['summary'])

@section('content')
<x-public.page-header
    :title="$item['title']"
    :subtitle="$item['summary']"
    badge="Pelayanan Sakramen"
    badgeClass="psl-bg-sapphire"
    :breadcrumbs="[
        ['label' => 'Pelayanan Sakramen', 'url' => route('sacraments.index')],
        ['label' => $item['title']],
    ]"
/>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-3">
            <div class="psl-card-soft">
                <div class="fw-bold small text-uppercase psl-text-muted mb-2">Daftar Layanan</div>
                <nav class="d-flex flex-column gap-1" aria-label="Menu layanan sakramen">
                    @foreach ($sacraments as $key => $meta)
                        <a href="{{ route('sacraments.show', $key) }}" class="psl-sidebar-link {{ $key === $slug ? 'active' : '' }}">
                            {{ $meta['title'] }}
                        </a>
                    @endforeach
                </nav>
            </div>
        </div>
        <div class="col-lg-9">
            <div class="psl-card">
                <x-public.unverified-notice
                    label="DATA MENUNGGU KONFIRMASI"
                    message="Persyaratan resmi, daftar dokumen, tahapan pelayanan, jadwal, dan kontak sekretariat untuk layanan ini belum disahkan. Tidak ada formulir atau unggah dokumen sensitif yang dibuka pada Tahap 3."
                />
                <div class="row g-3 mt-3">
                    <div class="col-md-6"><div class="psl-card-soft"><strong>Persyaratan:</strong> DATA MENUNGGU KONFIRMASI</div></div>
                    <div class="col-md-6"><div class="psl-card-soft"><strong>Dokumen:</strong> DATA MENUNGGU KONFIRMASI</div></div>
                    <div class="col-md-6"><div class="psl-card-soft"><strong>Tahapan Pelayanan:</strong> DATA MENUNGGU KONFIRMASI</div></div>
                    <div class="col-md-6"><div class="psl-card-soft"><strong>Kontak Sekretariat:</strong> DATA MENUNGGU KONFIRMASI</div></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

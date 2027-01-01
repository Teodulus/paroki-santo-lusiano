@extends('layouts.public')

@section('title', 'Lingkungan '.$lingkungan->number.'. '.$lingkungan->name.' — Paroki Santo Lusiano')
@section('meta_description', 'Informasi Lingkungan '.$lingkungan->name.' (No. '.$lingkungan->number.') di Wilayah '.$lingkungan->wilayah->name.'.')

@section('content')
<x-public.page-header
    :title="$lingkungan->number.'. '.$lingkungan->name"
    :subtitle="'Wilayah '.$lingkungan->wilayah->name.' • '.($lingkungan->wilayah->stasi?->name ?? 'Gereja Utama Santo Lusiano')"
    :badge="'No. '.$lingkungan->number"
    badgeClass="psl-bg-gold"
    :breadcrumbs="[
        ['label' => '86 Lingkungan', 'url' => route('territory.lingkungan.index')],
        ['label' => $lingkungan->name],
    ]"
/>

<div class="container py-5">
    <div class="psl-card" style="max-width: 760px;">
        <dl class="row mb-4">
            <dt class="col-sm-4">Nomor Lingkungan</dt>
            <dd class="col-sm-8 fw-bold">{{ $lingkungan->number }}</dd>
            <dt class="col-sm-4">Nama Lingkungan</dt>
            <dd class="col-sm-8">{{ $lingkungan->name }}</dd>
            <dt class="col-sm-4">Wilayah Induk</dt>
            <dd class="col-sm-8">
                <a href="{{ route('territory.wilayah.show', $lingkungan->wilayah->code) }}">Wilayah {{ $lingkungan->wilayah->name }}</a>
            </dd>
            <dt class="col-sm-4">Stasi / Pusat</dt>
            <dd class="col-sm-8">
                @if ($lingkungan->wilayah->stasi)
                    <a href="{{ route('territory.stasi.show', $lingkungan->wilayah->stasi->code) }}">{{ $lingkungan->wilayah->stasi->name }}</a>
                @else
                    Gereja Utama Santo Lusiano
                @endif
            </dd>
        </dl>

        <x-public.unverified-notice
            label="KONTAK & PEMETAAN ALAMAT"
            message="Pemetaan jalan/cluster serta kontak resmi lingkungan belum diverifikasi untuk publikasi. Nomor telepon pribadi dan data keluarga tidak ditampilkan demi privasi umat."
        />
    </div>
</div>
@endsection

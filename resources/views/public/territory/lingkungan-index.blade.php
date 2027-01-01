@extends('layouts.public')

@section('title', 'Direktori 86 Lingkungan — Paroki Santo Lusiano')
@section('meta_description', 'Daftar lengkap 86 lingkungan Paroki Santo Lusiano beserta wilayah dan stasi induknya.')

@section('content')
<x-public.page-header
    title="Direktori 86 Lingkungan"
    subtitle="Seluruh lingkungan terdata nomor 1 sampai 86 sesuai data resmi tertulis."
    badge="86 Lingkungan"
    badgeClass="psl-bg-amber"
    :breadcrumbs="[['label' => '86 Lingkungan']]"
/>

<div class="container py-5">
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('territory.search') }}" class="btn btn-psl btn-psl-gold">
            <i class="bi bi-search me-1"></i> Cari Lingkungan Saya
        </a>
    </div>

    <div class="psl-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Lingkungan</th>
                        <th>Wilayah</th>
                        <th>Induk</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($lingkungan as $l)
                        <tr>
                            <td class="fw-bold">{{ $l->number }}</td>
                            <td class="fw-semibold">{{ $l->name }}</td>
                            <td>
                                <a href="{{ route('territory.wilayah.show', $l->wilayah->code) }}">
                                    {{ $l->wilayah->name }}
                                </a>
                            </td>
                            <td class="small psl-text-muted">
                                {{ $l->wilayah->stasi?->name ?? 'Gereja Utama' }}
                            </td>
                            <td class="text-end">
                                <a href="{{ route('territory.lingkungan.show', $l->number) }}" class="btn btn-sm btn-psl btn-psl-surface">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">{{ $lingkungan->links() }}</div>
</div>
@endsection

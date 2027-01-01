@extends('layouts.public')

@section('title', 'English Mass — Paroki Santo Lusiano')
@section('meta_description', 'English Mass information and preliminary schedule notes at Santo Lusiano Parish, Jatiluhur Selatan.')

@section('content')
<x-public.page-header
    title="English Mass"
    subtitle="Information for expatriates and the English-speaking Catholic community at Santo Lusiano Parish."
    badge="English / Bahasa Inggris"
    badgeClass="psl-bg-sapphire"
    :breadcrumbs="[
        ['label' => 'Jadwal Misa', 'url' => route('mass.index')],
        ['label' => 'English Mass'],
    ]"
/>

<div class="container py-5">
    <div class="psl-card" style="max-width: 820px;">
        <x-public.unverified-notice
            label="DATA MENUNGGU KONFIRMASI"
            message="The preliminary schedule and Parish John the Apostle (JtA) collaboration listed below require official verification before publication as confirmed schedules."
        />
        <h2 class="h4 mt-4 mb-3">Preliminary Schedule Notes (Pending Verification)</h2>
        <ul class="mb-4">
            @foreach ($englishMass['notes'] as $note)
                <li class="mb-2">{{ $note }}</li>
            @endforeach
        </ul>
        <a href="{{ route('mass.index') }}" class="btn btn-psl btn-psl-gold">&larr; Kembali ke Jadwal Misa</a>
    </div>
</div>
@endsection

@extends('layouts.public')

@section('title', 'Cari Lingkungan Saya — Paroki Santo Lusiano')
@section('meta_description', 'Cari nama lingkungan, nomor lingkungan, wilayah, atau stasi di Paroki Santo Lusiano.')

@section('content')
<x-public.page-header
    title="Cari Lingkungan Saya"
    subtitle="Cari berdasarkan nama lingkungan, nomor (1–86), wilayah, stasi, jalan, perumahan, atau cluster."
    badge="Pencarian Publik"
    badgeClass="psl-bg-gold"
    :breadcrumbs="[
        ['label' => 'Wilayah Paroki', 'url' => route('territory.stasi.index')],
        ['label' => 'Cari Lingkungan'],
    ]"
/>

<div class="container py-5">
    <div class="psl-card mb-4">
        <form method="GET" action="{{ route('territory.search') }}" class="row g-3 align-items-end">
            <div class="col-md-9">
                <label for="q" class="form-label">Kata Kunci Pencarian</label>
                <input
                    type="search"
                    id="q"
                    name="q"
                    class="form-control psl-input"
                    value="{{ $query }}"
                    placeholder="Contoh: Petrus, Margaretha, 12, atau nama perumahan..."
                    list="lingkungan-suggestions"
                    autocomplete="off"
                >
                <datalist id="lingkungan-suggestions"></datalist>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-psl btn-psl-primary w-100">
                    <i class="bi bi-search me-1"></i> Cari
                </button>
            </div>
        </form>
    </div>

    @if ($query !== '')
        @if ($results->isNotEmpty())
            <div class="mb-3 fw-bold">Ditemukan {{ $results->count() }} lingkungan untuk "{{ $query }}":</div>
            <div class="row g-3">
                @foreach ($results as $l)
                    <div class="col-md-6 col-lg-4">
                        <div class="psl-card-soft h-100 d-flex flex-column justify-content-between">
                            <div>
                                <span class="psl-badge psl-bg-gold mb-2">No. {{ $l->number }}</span>
                                <h2 class="h5 mb-1">{{ $l->name }}</h2>
                                <div class="small psl-text-muted">Wilayah {{ $l->wilayah?->name }}</div>
                                <div class="small psl-text-muted">{{ $l->wilayah?->stasi?->name ?? 'Gereja Utama Santo Lusiano' }}</div>
                            </div>
                            <a href="{{ route('territory.lingkungan.show', $l->number) }}" class="btn btn-psl btn-psl-surface w-100 mt-3">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="psl-card">
                <x-public.unverified-notice
                    label="HASIL TIDAK DITEMUKAN / ALAMAT BELUM DIPETAKAN"
                    message="Data pemetaan alamat belum tersedia. Silakan hubungi sekretariat paroki untuk mendapatkan informasi."
                />
                <div class="mt-3">
                    <a href="{{ route('contact.index') }}" class="btn btn-psl btn-psl-gold">Hubungi Sekretariat</a>
                </div>
            </div>
        @endif
    @else
        <x-public.unverified-notice
            label="CATATAN PEMETAAN ALAMAT"
            message="Saat ini pencarian mendukung nama lingkungan, nomor lingkungan (1–86), nama wilayah, dan nama stasi. Pemetaan otomatis nama jalan/perumahan/cluster ke lingkungan masih menunggu data resmi."
        />
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('q');
    const list = document.getElementById('lingkungan-suggestions');
    let timer;
    input?.addEventListener('input', () => {
        clearTimeout(timer);
        const val = input.value.trim();
        if (val.length < 2) {
            list.innerHTML = '';
            return;
        }
        timer = setTimeout(async () => {
            try {
                const res = await fetch(`{{ route('territory.search.autocomplete') }}?q=${encodeURIComponent(val)}`);
                if (!res.ok) return;
                const items = await res.json();
                list.innerHTML = items.map(i => `<option value="${i.name}">${i.number}. ${i.name} — ${i.wilayah}</option>`).join('');
            } catch (e) {}
        }, 250);
    });
});
</script>
@endsection

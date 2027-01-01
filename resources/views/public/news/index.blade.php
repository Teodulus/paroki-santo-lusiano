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
    @if ($articles->isNotEmpty())
        <div class="row g-4">
            @foreach ($articles as $article)
                <div class="col-md-6 col-lg-4">
                    <article class="psl-card h-100 d-flex flex-column justify-content-between">
                        <div>
                            <span class="psl-badge psl-bg-gold mb-2">{{ $article->category_name }}</span>
                            <h2 class="h4 mb-2">{{ $article->title }}</h2>
                            @if ($article->excerpt)
                                <p class="small psl-text-muted">{{ $article->excerpt }}</p>
                            @endif
                        </div>
                        <a href="{{ route('news.show', $article->slug) }}" class="btn btn-psl btn-psl-surface w-100 mt-3">
                            Baca Selengkapnya
                        </a>
                    </article>
                </div>
            @endforeach
        </div>
        <div class="mt-4">{{ $articles->links() }}</div>
    @else
        <div class="psl-card">
            <x-public.unverified-notice
                label="DATA MENUNGGU KONFIRMASI"
                message="Belum ada berita atau pengumuman resmi yang disetujui untuk tayang."
            />
        </div>
    @endif
</div>
@endsection

@extends('layouts.public')

@section('title', $article->title.' — Paroki Santo Lusiano')
@section('meta_description', $article->excerpt ?? $article->title)

@section('content')
<x-public.page-header
    :title="$article->title"
    :subtitle="$article->category_name"
    badge="Berita Terbit"
    badgeClass="psl-bg-crimson"
    :breadcrumbs="[
        ['label' => 'Berita & Pengumuman', 'url' => route('news.index')],
        ['label' => $article->title],
    ]"
/>

<div class="container py-5">
    <article class="psl-card" style="max-width: 820px;">
        <div class="small psl-text-muted mb-3">
            Dipublikasikan: {{ $article->published_at }}
        </div>
        <div style="white-space: pre-line;">{{ $article->body }}</div>
        <hr class="my-4">
        <a href="{{ route('news.index') }}" class="btn btn-psl btn-psl-surface">&larr; Semua Berita</a>
    </article>
</div>
@endsection

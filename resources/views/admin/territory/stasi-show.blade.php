@extends('layouts.admin')

@section('title', $stasi->name.' — Dashboard')
@section('breadcrumb', 'Stasi / '.$stasi->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h2 mb-0">{{ $stasi->name }}</h1>
    <a href="{{ route('admin.territory.stasi') }}" class="btn btn-psl btn-psl-surface">&larr; Kembali</a>
</div>
<div class="psl-card">
    <h2 class="h4 mb-3">Wilayah di bawah {{ $stasi->name }}</h2>
    <div class="row g-3">
        @foreach ($stasi->wilayah as $w)
            <div class="col-md-6">
                <a href="{{ route('admin.territory.wilayah.show', $w) }}" class="text-decoration-none text-dark">
                    <div class="psl-card-soft h-100 d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-bold">Wilayah {{ $w->name }}</div>
                            <small class="psl-text-muted"><code>{{ $w->code }}</code></small>
                        </div>
                        <span class="psl-badge psl-bg-gold">{{ $w->lingkungan_count }} Lingk.</span>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
</div>
@endsection

@extends('layouts.public')

@section('title', '403 — Akses Ditolak')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 text-center">
            <div class="psl-card">
                <span class="psl-badge psl-bg-crimson mb-3">Kode 403</span>
                <h1 class="h2 fw-bold mb-2">Akses Ditolak</h1>
                <p class="psl-text-muted mb-4">
                    {{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses atau cakupan unit yang sesuai untuk membuka halaman ini.' }}
                </p>
                <a href="{{ route('home') }}" class="btn btn-psl btn-psl-gold">
                    <i class="bi bi-house-door me-1"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

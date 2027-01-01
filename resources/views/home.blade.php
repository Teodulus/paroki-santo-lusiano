@extends('layouts.public')

@section('title', 'Beranda — Sistem Informasi Paroki Santo Lusiano')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-7">
                <span class="psl-badge psl-bg-gold mb-3">
                    <i class="bi bi-shield-check"></i> Periode Kepengurusan 2027–2030
                </span>
                <h1 class="display-5 fw-bold mb-3" style="letter-spacing: -0.02em;">
                    Sistem Informasi &amp; Manajemen<br>Paroki Santo Lusiano
                </h1>
                <p class="lead psl-text-muted mb-4">
                    Platform pelayanan pastoral, administrasi paroki, dan pusat informasi resmi bagi seluruh umat, pengurus wilayah, stasi, dan masyarakat di Jatiluhur Selatan.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('login') }}" class="btn btn-psl btn-psl-primary">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Portal Internal
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-psl btn-psl-surface">
                        <i class="bi bi-person-plus me-1"></i> Daftar Akun Umat
                    </a>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="psl-card">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                        <h2 class="h5 fw-bold mb-0">Jadwal Misa Hari Ini (WIB)</h2>
                        <span class="psl-badge psl-bg-amber">
                            <i class="bi bi-clock-history"></i> Status
                        </span>
                    </div>
                    <div class="psl-unverified-banner">
                        <div class="fw-bold mb-1">DATA MENUNGGU KONFIRMASI</div>
                        <p class="mb-0 small">
                            Jadwal Misa resmi Gereja Utama, 6 stasi, 4 kapel, dan English Mass akan dipublikasikan pada Tahap 3 setelah diverifikasi oleh Koordinator Liturgi dan Pastor Paroki.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="struktur-wilayah" class="py-4">
    <div class="container">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-2 mb-4">
            <div>
                <h2 class="h3 fw-bold mb-1">Struktur Teritorial Paroki</h2>
                <p class="psl-text-muted mb-0">Baseline resmi sesuai dokumen SRS Paroki Santo Lusiano versi 1.0.</p>
            </div>
            <span class="psl-badge psl-bg-surface">
                <i class="bi bi-info-circle"></i> Rincian 86 Lingkungan &amp; 4 Kapel: DATA MENUNGGU KONFIRMASI
            </span>
        </div>

        <div class="row g-3 mb-5">
            @foreach ($structure as $item)
                <div class="col-6 col-md-4 col-lg">
                    <div class="psl-folder-wrap">
                        <div class="psl-folder-tab" style="background-color: {{ $item['color'] }};"></div>
                        <div class="psl-folder-card d-flex flex-column justify-content-between">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="psl-icon-box text-white" style="background-color: {{ $item['color'] }};">
                                    <i class="bi {{ $item['icon'] }}"></i>
                                </span>
                                <span class="display-6 fw-bold">{{ $item['count'] }}</span>
                            </div>
                            <div>
                                <div class="fw-bold">{{ $item['label'] }}</div>
                                <small class="psl-text-muted">{{ $item['note'] }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="row g-4">
            <div class="col-lg-5">
                <div class="psl-card h-100">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="psl-badge psl-bg-crimson">Gereja Utama</span>
                        <h3 class="h5 fw-bold mb-0">10 Wilayah</h3>
                    </div>
                    <ol class="mb-0 ps-3 d-grid gap-1">
                        @foreach ($wilayahGerejaUtama as $w)
                            <li class="fw-medium">{{ $w }}</li>
                        @endforeach
                    </ol>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="psl-card h-100">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="psl-badge psl-bg-sapphire">6 Stasi</span>
                        <h3 class="h5 fw-bold mb-0">12 Wilayah Stasi</h3>
                    </div>
                    <div class="row g-3">
                        @foreach ($stasi as $s)
                            <div class="col-md-6">
                                <div class="psl-card-soft h-100">
                                    <div class="fw-bold mb-1">{{ $s['name'] }}</div>
                                    <ul class="mb-0 ps-3 small psl-text-muted">
                                        @foreach ($s['wilayah'] as $w)
                                            <li>Wilayah {{ $w }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

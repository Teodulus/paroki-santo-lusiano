@extends('layouts.public')

@section('title', 'Paroki Santo Lusiano — Jatiluhur Selatan')
@section('meta_description', 'Website resmi Paroki Santo Lusiano, Jatiluhur Selatan: jadwal Misa, direktori 6 stasi, 22 wilayah, 86 lingkungan, pelayanan sakramen, berita, dan Warta Paroki.')

@section('content')
{{-- Hero Section --}}
<section class="py-5">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-7">
                <span class="psl-badge psl-bg-gold mb-3">
                    <i class="bi bi-shield-check"></i> Jatiluhur Selatan &bull; Masa Bakti 2027–2030
                </span>
                <h1 class="display-4 mb-3">Paroki Santo Lusiano</h1>
                <p class="lead psl-text-muted mb-4" style="max-width: 60ch;">
                    Pusat informasi resmi, jadwal pelayanan pastoral, direktori wilayah, dan persekutuan umat Katolik Paroki Santo Lusiano, Jatiluhur Selatan.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('mass.index') }}" class="btn btn-psl btn-psl-primary">
                        <i class="bi bi-clock me-1"></i> Jadwal Misa
                    </a>
                    <a href="{{ route('profile.show', 'sejarah') }}" class="btn btn-psl btn-psl-surface">
                        <i class="bi bi-book me-1"></i> Kenali Paroki
                    </a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="psl-hero-frame text-center">
                    {{-- Ilustrasi kaca patri geometris sementara (bukan klaim foto gereja asli) --}}
                    <svg viewBox="0 0 280 200" width="100%" style="max-width: 280px;" role="img" aria-label="Ilustrasi kaca patri simbolis Paroki Santo Lusiano">
                        <rect x="10" y="10" width="260" height="180" rx="14" fill="#FAF7F2" stroke="#1A1718" stroke-width="3"/>
                        <path d="M140 28 C100 50, 88 95, 88 172 L192 172 C192 95, 180 50, 140 28 Z" fill="#22296B" stroke="#1A1718" stroke-width="3"/>
                        <path d="M140 38 C115 58, 108 98, 108 164 L172 164 C172 98, 165 58, 140 38 Z" fill="#E8BE54" stroke="#1A1718" stroke-width="2.5"/>
                        <rect x="133" y="64" width="14" height="72" fill="#7C131B" stroke="#1A1718" stroke-width="2"/>
                        <rect x="112" y="84" width="56" height="14" fill="#7C131B" stroke="#1A1718" stroke-width="2"/>
                        <circle cx="52" cy="100" r="20" fill="#7A8A2B" stroke="#1A1718" stroke-width="2.5"/>
                        <circle cx="228" cy="100" r="20" fill="#947AB0" stroke="#1A1718" stroke-width="2.5"/>
                    </svg>
                    <div class="small mt-2 fw-semibold">Ilustrasi simbolis kaca patri — Foto resmi gereja: DATA MENUNGGU KONFIRMASI</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Informasi Cepat --}}
<section class="py-3">
    <div class="container">
        <div class="row g-3">
            <div class="col-6 col-md-4 col-xl">
                <a href="{{ route('mass.index') }}" class="psl-quick-tile">
                    <span class="psl-icon-box psl-bg-gold"><i class="bi bi-clock"></i></span>
                    <span>Jadwal Misa</span>
                </a>
            </div>
            <div class="col-6 col-md-4 col-xl">
                <a href="{{ route('territory.search') }}" class="psl-quick-tile">
                    <span class="psl-icon-box psl-bg-olive"><i class="bi bi-search"></i></span>
                    <span>Cari Lingkungan</span>
                </a>
            </div>
            <div class="col-6 col-md-4 col-xl">
                <a href="{{ route('sacraments.index') }}" class="psl-quick-tile">
                    <span class="psl-icon-box psl-bg-sapphire"><i class="bi bi-droplet"></i></span>
                    <span>Sakramen</span>
                </a>
            </div>
            <div class="col-6 col-md-6 col-xl">
                <a href="{{ route('warta.index') }}" class="psl-quick-tile">
                    <span class="psl-icon-box psl-bg-violet"><i class="bi bi-file-earmark-pdf"></i></span>
                    <span>Warta Paroki</span>
                </a>
            </div>
            <div class="col-12 col-md-6 col-xl">
                <a href="{{ route('contact.index') }}" class="psl-quick-tile">
                    <span class="psl-icon-box psl-bg-crimson"><i class="bi bi-telephone"></i></span>
                    <span>Kontak Sekretariat</span>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Jadwal Misa Terdekat & Berita --}}
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="psl-card h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h3 mb-0">Jadwal Misa Terdekat</h2>
                        <span class="psl-badge psl-bg-amber">WIB</span>
                    </div>
                    <x-public.unverified-notice
                        label="DATA JADWAL MENUNGGU KONFIRMASI"
                        message="Jadwal Misa resmi Gereja Utama, 6 stasi, 4 kapel, dan English Mass akan ditampilkan setelah disahkan oleh Koordinator Liturgi dan Pastor Paroki."
                    />
                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <a href="{{ route('mass.index') }}" class="btn btn-psl btn-psl-gold">Lihat Halaman Jadwal</a>
                        <a href="{{ route('mass.english') }}" class="btn btn-psl btn-psl-surface">English Mass</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="psl-card h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h3 mb-0">Berita &amp; Pengumuman</h2>
                        <a href="{{ route('news.index') }}" class="small fw-bold">Lihat semua &rarr;</a>
                    </div>
                    <x-public.unverified-notice
                        label="DATA MENUNGGU KONFIRMASI"
                        message="Berita dan pengumuman resmi akan tayang di sini setelah modul CMS diaktifkan dan konten disetujui untuk publikasi."
                    />
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Ringkasan Direktori Wilayah --}}
<section class="py-4">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
            <div>
                <h2 class="h2 mb-1">Direktori Wilayah Paroki</h2>
                <p class="psl-text-muted mb-0">Data terstruktur langsung dari master database Paroki Santo Lusiano.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('territory.map') }}" class="btn btn-psl btn-psl-surface">Peta Paroki</a>
                <a href="{{ route('territory.search') }}" class="btn btn-psl btn-psl-gold">Cari Lingkungan Saya</a>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="psl-folder-wrap">
                    <div class="psl-folder-tab psl-bg-sapphire"></div>
                    <div class="psl-folder-card">
                        <div class="display-5 fw-bold">{{ $counts['stasi'] }}</div>
                        <div class="fw-bold">Stasi</div>
                        <a href="{{ route('territory.stasi.index') }}" class="small fw-semibold">Lihat daftar &rarr;</a>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="psl-folder-wrap">
                    <div class="psl-folder-tab psl-bg-olive"></div>
                    <div class="psl-folder-card">
                        <div class="display-5 fw-bold">{{ $counts['wilayah'] }}</div>
                        <div class="fw-bold">Wilayah</div>
                        <a href="{{ route('territory.wilayah.index') }}" class="small fw-semibold">Lihat daftar &rarr;</a>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="psl-folder-wrap">
                    <div class="psl-folder-tab psl-bg-amber"></div>
                    <div class="psl-folder-card">
                        <div class="display-5 fw-bold">{{ $counts['lingkungan'] }}</div>
                        <div class="fw-bold">Lingkungan</div>
                        <a href="{{ route('territory.lingkungan.index') }}" class="small fw-semibold">Lihat daftar &rarr;</a>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="psl-folder-wrap">
                    <div class="psl-folder-tab psl-bg-violet"></div>
                    <div class="psl-folder-card">
                        <div class="display-5 fw-bold">{{ $counts['kapel'] }}</div>
                        <div class="fw-bold">Kapel</div>
                        <small class="psl-text-muted">DATA MENUNGGU KONFIRMASI</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            @foreach ($sacraments as $slug => $item)
                <div class="col-md-6 col-lg-3">
                    <a href="{{ route('sacraments.show', $slug) }}" class="text-decoration-none text-dark">
                        <div class="psl-card-soft h-100">
                            <span class="psl-icon-box text-white mb-2" style="background-color: {{ $item['color'] }};">
                                <i class="bi {{ $item['icon'] }}"></i>
                            </span>
                            <h3 class="h5 mb-1">{{ $item['title'] }}</h3>
                            <p class="small psl-text-muted mb-0">{{ $item['summary'] }}</p>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection

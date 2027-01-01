@extends('layouts.public')

@section('title', 'Jadwal Misa — Paroki Santo Lusiano')
@section('meta_description', 'Informasi jadwal Misa Gereja Utama, 6 stasi, 4 kapel, Misa khusus, dan English Mass Paroki Santo Lusiano (WIB).')

@section('content')
<x-public.page-header
    title="Jadwal Misa"
    subtitle="Pusat informasi jadwal perayaan Ekaristi di Gereja Utama, enam stasi, dan empat kapel (WIB / Asia/Jakarta)."
    badge="WIB • Asia/Jakarta"
    badgeClass="psl-bg-gold"
    :breadcrumbs="[['label' => 'Jadwal Misa']]"
/>

<div class="container py-5">
    <div class="psl-card mb-4">
        <form method="GET" action="{{ route('mass.index') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="lokasi" class="form-label">Lokasi Ibadah</label>
                <select id="lokasi" name="lokasi" class="form-select psl-input">
                    <option value="">Semua Lokasi</option>
                    @foreach ($locations as $loc)
                        <option value="{{ $loc->code }}" {{ $selectedLocation === $loc->code ? 'selected' : '' }}>
                            {{ $loc->name }} ({{ $loc->locationType?->name }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="hari" class="form-label">Hari</label>
                <select id="hari" name="hari" class="form-select psl-input">
                    <option value="">Semua Hari</option>
                    @foreach (['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $day)
                        <option value="{{ $day }}" {{ $selectedDay === $day ? 'selected' : '' }}>{{ $day }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="jenis" class="form-label">Jenis Misa</label>
                <select id="jenis" name="jenis" class="form-select psl-input">
                    <option value="">Semua Jenis</option>
                    @foreach (['Misa Harian','Misa Mingguan','Misa Hari Raya','Misa Bahasa Inggris','Misa Khusus'] as $type)
                        <option value="{{ $type }}" {{ $selectedType === $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-psl btn-psl-primary w-100">Terapkan</button>
            </div>
        </form>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="psl-card mb-4">
                <h2 class="h3 mb-3">Daftar Jadwal Terkonfirmasi</h2>
                @if ($schedules->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead><tr><th>Tanggal</th><th>Jam (WIB)</th><th>Lokasi</th><th>Jenis</th></tr></thead>
                            <tbody>
                                @foreach ($schedules as $s)
                                    <tr>
                                        <td>{{ $s->schedule_date }} ({{ $s->day_name }})</td>
                                        <td class="fw-bold">{{ $s->start_time }}–{{ $s->end_time }}</td>
                                        <td>{{ $s->location_name }}</td>
                                        <td>{{ $s->type_name }} ({{ strtoupper($s->language) }})</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <x-public.unverified-notice
                        label="DATA JADWAL MENUNGGU KONFIRMASI"
                        message="Belum ada jadwal Misa atau rotasi imam resmi yang disahkan untuk dipublikasikan. Informasi jadwal dapat berubah; silakan periksa pengumuman resmi terbaru."
                    />
                @endif
            </div>

            <div class="psl-card">
                <h2 class="h4 mb-3">Lokasi Pelayanan Ibadah (Master Database)</h2>
                <div class="row g-2">
                    @foreach ($locations as $loc)
                        <div class="col-md-6">
                            <div class="psl-card-soft h-100">
                                <div class="fw-bold">{{ $loc->name }}</div>
                                <div class="small psl-text-muted">{{ $loc->locationType?->name }} &bull; Status: <code>DATA MENUNGGU KONFIRMASI</code></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="psl-card mb-3">
                <span class="psl-badge psl-bg-sapphire mb-2">Bilingual / EN</span>
                <h2 class="h4 mb-2">English Mass</h2>
                <ul class="small ps-3 mb-3">
                    @foreach ($englishMass['notes'] as $note)
                        <li class="mb-1">{{ $note }}</li>
                    @endforeach
                </ul>
                <a href="{{ route('mass.english') }}" class="btn btn-psl btn-psl-sapphire w-100">Detail English Mass</a>
            </div>

            <div class="psl-card-soft">
                <h3 class="h5 mb-2">Jadwal Imam</h3>
                <p class="small psl-text-muted mb-3">Daftar imam dan rotasi tugas akan ditampilkan setelah diverifikasi.</p>
                <a href="{{ route('mass.priests') }}" class="btn btn-psl btn-psl-surface w-100">Lihat Halaman Imam</a>
            </div>
        </div>
    </div>
</div>
@endsection

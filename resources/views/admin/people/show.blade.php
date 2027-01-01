@extends('layouts.admin')

@section('title', $person->full_name.' — Dashboard')
@section('breadcrumb', 'Data Umat / Detail')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h2 mb-0">{{ $person->full_name }}</h1>
        <small class="psl-text-muted"><code>{{ $person->code }}</code></small>
    </div>
    <div class="d-flex gap-2">
        @if (auth()->user()?->hasPermission('parishioners.manage'))
            <a href="{{ route('admin.people.edit', $person) }}" class="btn btn-psl btn-psl-gold">Edit</a>
            @if ($person->is_active)
                <form method="POST" action="{{ route('admin.people.deactivate', $person) }}" onsubmit="return confirm('Nonaktifkan data umat ini?')">
                    @csrf
                    <button type="submit" class="btn btn-psl btn-psl-surface">Nonaktifkan</button>
                </form>
            @endif
        @endif
        <a href="{{ route('admin.people.index') }}" class="btn btn-psl btn-psl-surface">&larr; Kembali</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="psl-card h-100">
            <h2 class="h4 mb-3">Identitas Dasar</h2>
            <dl class="row mb-0">
                <dt class="col-sm-5">Jenis Kelamin</dt><dd class="col-sm-7">{{ $person->gender ?? '—' }}</dd>
                <dt class="col-sm-5">TTL</dt><dd class="col-sm-7">{{ $person->birth_place ?? '—' }}, {{ $person->birth_date?->format('d/m/Y') ?? '—' }}</dd>
                <dt class="col-sm-5">Status Perkawinan</dt><dd class="col-sm-7">{{ $person->marital_status ?? '—' }}</dd>
                <dt class="col-sm-5">Keanggotaan</dt><dd class="col-sm-7">{{ $person->membership_status ?? 'active' }}</dd>
                <dt class="col-sm-5">Status Record</dt><dd class="col-sm-7"><span class="psl-badge {{ $person->is_active ? 'psl-bg-olive' : 'psl-bg-surface' }}">{{ $person->is_active ? 'Aktif' : 'Nonaktif' }}</span></dd>
            </dl>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="psl-card h-100">
            <h2 class="h4 mb-3">Riwayat Kepengurusan &amp; Kontak</h2>
            @forelse ($person->appointments as $a)
                <div class="psl-card-soft mb-2 small">
                    <strong>{{ $a->position?->name }}</strong> ({{ $a->term?->code }}) —
                    {{ $a->wilayah ? 'Wil. '.$a->wilayah->name : 'Lingk. '.$a->lingkungan?->number.'. '.$a->lingkungan?->name }}
                </div>
            @empty
                <p class="small psl-text-muted">Tidak ada penugasan kepengurusan.</p>
            @endforelse
            <hr>
            @forelse ($person->contacts as $c)
                <div class="small"><strong>{{ strtoupper($c->contact_type) }}:</strong> {{ $c->value }}</div>
            @empty
                <p class="small psl-text-muted mb-0">Belum ada kontak tersimpan.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

@extends('layouts.admin')

@section('title', 'Detail Keluarga '.$family->family_code.' — Dashboard')
@section('breadcrumb', 'Data Keluarga / Detail')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h2 mb-0">Keluarga {{ $family->family_code }}</h1>
        <small class="psl-text-muted">{{ $family->lingkungan?->number }}. {{ $family->lingkungan?->name }} — {{ $family->lingkungan?->wilayah?->name }}</small>
    </div>
    <a href="{{ route('admin.families.index') }}" class="btn btn-psl btn-psl-surface">&larr; Kembali</a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="psl-card mb-4">
            <h2 class="h4 mb-3">Anggota Keluarga</h2>
            <ul class="list-group list-group-flush mb-3">
                @forelse ($family->members as $m)
                    <li class="list-group-item bg-transparent d-flex justify-content-between">
                        <span class="fw-semibold">{{ $m->person?->full_name }}</span>
                        <span class="psl-badge psl-bg-gold">{{ $m->relation_type }}</span>
                    </li>
                @empty
                    <li class="list-group-item bg-transparent psl-text-muted">Belum ada anggota terdaftar.</li>
                @endforelse
            </ul>
            @if (auth()->user()?->hasPermission('parishioners.manage'))
                <form method="POST" action="{{ route('admin.families.members.add', $family) }}" class="row g-2 align-items-end">
                    @csrf
                    <div class="col-md-6">
                        <label class="form-label small">Tambah Umat</label>
                        <select name="person_id" class="form-select psl-input" required>
                            @foreach ($people as $p)<option value="{{ $p->id }}">{{ $p->full_name }} ({{ $p->code }})</option>@endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">Relasi</label>
                        <select name="relation_type" class="form-select psl-input" required>
                            <option value="head">Kepala Keluarga</option>
                            <option value="spouse">Pasangan</option>
                            <option value="child">Anak</option>
                            <option value="parent">Orang Tua</option>
                            <option value="other">Lainnya</option>
                        </select>
                    </div>
                    <div class="col-md-2"><button type="submit" class="btn btn-psl btn-psl-primary w-100">+</button></div>
                </form>
            @endif
        </div>
    </div>

    <div class="col-lg-5">
        <div class="psl-card">
            <h2 class="h4 mb-3">Pindah Lingkungan</h2>
            @if (auth()->user()?->hasPermission('parishioners.manage'))
                <form method="POST" action="{{ route('admin.families.move', $family) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small">Lingkungan Tujuan</label>
                        <select name="lingkungan_id" class="form-select psl-input" required>
                            @foreach ($lingkungan as $l)
                                <option value="{{ $l->id }}" {{ $family->lingkungan_id === $l->id ? 'selected' : '' }}>{{ $l->number }}. {{ $l->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3"><label class="form-label small">Alamat Baru</label><textarea name="current_address" class="form-control psl-input" rows="2">{{ $family->current_address }}</textarea></div>
                    <button type="submit" class="btn btn-psl btn-psl-gold w-100">Simpan Perpindahan</button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection

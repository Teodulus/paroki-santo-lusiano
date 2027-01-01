@extends('layouts.admin')

@section('title', 'Tambah Penugasan Pengurus — Dashboard')
@section('breadcrumb', 'Pengurus / Tambah')

@section('content')
<h1 class="h2 mb-3">Tambah Penugasan Pengurus</h1>
<div class="psl-card" style="max-width: 760px;">
    @if ($errors->any())
        <div class="alert border border-2 border-dark rounded-3 mb-3" style="background-color:#FBEAEA;color:#5C0E14;">
            <ul class="mb-0 ps-3 small">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif
    <form method="POST" action="{{ route('admin.appointments.store') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Orang (Master Person)</label>
            <select name="person_id" class="form-select psl-input" required>
                <option value="">— Pilih —</option>
                @foreach ($people as $p)<option value="{{ $p->id }}">{{ $p->full_name }} ({{ $p->code }})</option>@endforeach
            </select>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label">Jabatan</label>
                <select name="position_id" class="form-select psl-input" required>
                    @foreach ($positions as $pos)<option value="{{ $pos->id }}">{{ $pos->unit_level }} — {{ $pos->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Masa Bakti</label>
                <select name="term_id" class="form-select psl-input" required>
                    @foreach ($terms as $t)<option value="{{ $t->id }}">{{ $t->name }}</option>@endforeach
                </select>
            </div>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label">Wilayah (jika tingkat wilayah)</label>
                <select name="wilayah_id" class="form-select psl-input">
                    <option value="">— Kosongkan jika lingkungan —</option>
                    @foreach ($wilayah as $w)<option value="{{ $w->id }}">{{ $w->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Lingkungan (jika tingkat lingkungan)</label>
                <select name="lingkungan_id" class="form-select psl-input">
                    <option value="">— Kosongkan jika wilayah —</option>
                    @foreach ($lingkungan as $l)<option value="{{ $l->id }}">{{ $l->number }}. {{ $l->name }}</option>@endforeach
                </select>
            </div>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-6"><label class="form-label">Mulai</label><input type="date" name="term_start" class="form-control psl-input" value="2027-01-01" required></div>
            <div class="col-md-6"><label class="form-label">Selesai</label><input type="date" name="term_end" class="form-control psl-input" value="2030-12-31" required></div>
        </div>
        <div class="mb-3"><label class="form-label">Catatan</label><textarea name="notes" class="form-control psl-input" rows="2"></textarea></div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-psl btn-psl-primary">Simpan Penugasan</button>
            <a href="{{ route('admin.appointments.index') }}" class="btn btn-psl btn-psl-surface">Batal</a>
        </div>
    </form>
</div>
@endsection

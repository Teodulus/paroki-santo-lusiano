@extends('layouts.admin')

@section('title', 'Tambah Keluarga — Dashboard')
@section('breadcrumb', 'Data Keluarga / Tambah')

@section('content')
<h1 class="h2 mb-3">Tambah Data Keluarga</h1>
<div class="psl-card" style="max-width: 720px;">
    <form method="POST" action="{{ route('admin.families.store') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Lingkungan *</label>
            <select name="lingkungan_id" class="form-select psl-input" required>
                @foreach ($lingkungan as $l)<option value="{{ $l->id }}">{{ $l->number }}. {{ $l->name }} ({{ $l->wilayah?->name }})</option>@endforeach
            </select>
        </div>
        <div class="mb-4">
            <label class="form-label">Alamat</label>
            <textarea name="current_address" class="form-control psl-input" rows="2"></textarea>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-psl btn-psl-primary">Simpan Keluarga</button>
            <a href="{{ route('admin.families.index') }}" class="btn btn-psl btn-psl-surface">Batal</a>
        </div>
    </form>
</div>
@endsection

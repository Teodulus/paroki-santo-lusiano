@extends('layouts.admin')

@section('title', 'Tambah Umat — Dashboard')
@section('breadcrumb', 'Data Umat / Tambah')

@section('content')
<h1 class="h2 mb-3">Tambah Data Umat</h1>
<div class="psl-card" style="max-width: 760px;">
    @if ($errors->any())
        <div class="alert border border-2 border-dark rounded-3 mb-3" style="background-color:#FBEAEA;color:#5C0E14;">
            <ul class="mb-0 ps-3 small">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif
    <form method="POST" action="{{ route('admin.people.store') }}">
        @csrf
        <div class="mb-3"><label class="form-label">Nama Lengkap *</label><input type="text" name="full_name" class="form-control psl-input" value="{{ old('full_name') }}" required></div>
        <div class="row g-3 mb-3">
            <div class="col-md-4"><label class="form-label">Jenis Kelamin</label><select name="gender" class="form-select psl-input"><option value="">—</option><option value="L">Laki-laki</option><option value="P">Perempuan</option></select></div>
            <div class="col-md-4"><label class="form-label">Tempat Lahir</label><input type="text" name="birth_place" class="form-control psl-input" value="{{ old('birth_place') }}"></div>
            <div class="col-md-4"><label class="form-label">Tanggal Lahir</label><input type="date" name="birth_date" class="form-control psl-input" value="{{ old('birth_date') }}"></div>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-6"><label class="form-label">Status Perkawinan</label><input type="text" name="marital_status" class="form-control psl-input" value="{{ old('marital_status') }}"></div>
            <div class="col-md-6"><label class="form-label">Lingkungan</label><select name="lingkungan_id" class="form-select psl-input"><option value="">— Pilih —</option>@foreach ($lingkungan as $l)<option value="{{ $l->id }}">{{ $l->number }}. {{ $l->name }} ({{ $l->wilayah?->name }})</option>@endforeach</select></div>
        </div>
        <div class="mb-3"><label class="form-label">Alamat</label><textarea name="address_text" class="form-control psl-input" rows="2">{{ old('address_text') }}</textarea></div>
        <div class="row g-3 mb-4">
            <div class="col-md-6"><label class="form-label">Telepon (Privat)</label><input type="text" name="phone" class="form-control psl-input" value="{{ old('phone') }}"></div>
            <div class="col-md-6"><label class="form-label">Email (Privat)</label><input type="email" name="email" class="form-control psl-input" value="{{ old('email') }}"></div>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-psl btn-psl-primary">Simpan Data</button>
            <a href="{{ route('admin.people.index') }}" class="btn btn-psl btn-psl-surface">Batal</a>
        </div>
    </form>
</div>
@endsection

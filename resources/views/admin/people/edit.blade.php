@extends('layouts.admin')

@section('title', 'Edit Umat — Dashboard')
@section('breadcrumb', 'Data Umat / Edit')

@section('content')
<h1 class="h2 mb-3">Edit Data Umat</h1>
<div class="psl-card" style="max-width: 760px;">
    <form method="POST" action="{{ route('admin.people.update', $person) }}">
        @csrf @method('PUT')
        <div class="mb-3"><label class="form-label">Nama Lengkap *</label><input type="text" name="full_name" class="form-control psl-input" value="{{ old('full_name', $person->full_name) }}" required></div>
        <div class="row g-3 mb-3">
            <div class="col-md-4"><label class="form-label">Jenis Kelamin</label><select name="gender" class="form-select psl-input"><option value="">—</option><option value="L" {{ $person->gender === 'L' ? 'selected' : '' }}>Laki-laki</option><option value="P" {{ $person->gender === 'P' ? 'selected' : '' }}>Perempuan</option></select></div>
            <div class="col-md-4"><label class="form-label">Tempat Lahir</label><input type="text" name="birth_place" class="form-control psl-input" value="{{ old('birth_place', $person->birth_place) }}"></div>
            <div class="col-md-4"><label class="form-label">Tanggal Lahir</label><input type="date" name="birth_date" class="form-control psl-input" value="{{ old('birth_date', $person->birth_date?->format('Y-m-d')) }}"></div>
        </div>
        <div class="row g-3 mb-4">
            <div class="col-md-6"><label class="form-label">Status Perkawinan</label><input type="text" name="marital_status" class="form-control psl-input" value="{{ old('marital_status', $person->marital_status) }}"></div>
            <div class="col-md-6">
                <label class="form-label">Status Keanggotaan</label>
                <select name="membership_status" class="form-select psl-input" required>
                    @foreach (['active'=>'Aktif','moved'=>'Pindah','deceased'=>'Meninggal','temporary'=>'Sementara'] as $k => $v)
                        <option value="{{ $k }}" {{ ($person->membership_status ?? 'active') === $k ? 'selected' : '' }}>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-psl btn-psl-primary">Simpan Perubahan</button>
            <a href="{{ route('admin.people.show', $person) }}" class="btn btn-psl btn-psl-surface">Batal</a>
        </div>
    </form>
</div>
@endsection

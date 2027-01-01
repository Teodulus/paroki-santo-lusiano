@extends('layouts.admin')

@section('title', 'Jadwal Misa & Liturgi — Dashboard')
@section('breadcrumb', 'Operasional / Jadwal Misa')

@section('content')
<h1 class="h2 mb-3">Jadwal Misa &amp; Liturgi</h1>
<div class="psl-card mb-4">
    <h2 class="h5 mb-3">Tambah Jadwal (Draf)</h2>
    @if ($errors->any())
        <div class="alert border border-2 border-dark rounded-3 mb-3" style="background-color:#FBEAEA;color:#5C0E14;">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
    @endif
    <form method="POST" action="{{ route('admin.ops.mass.store') }}" class="row g-2 align-items-end">
        @csrf
        <div class="col-md-3"><label class="form-label small">Lokasi</label><select name="church_location_id" class="form-select psl-input">@foreach ($locations as $l)<option value="{{ $l->id }}">{{ $l->name }}</option>@endforeach</select></div>
        <div class="col-md-2"><label class="form-label small">Jenis</label><select name="mass_type_id" class="form-select psl-input">@foreach ($types as $t)<option value="{{ $t->id }}">{{ $t->name }}</option>@endforeach</select></div>
        <div class="col-md-2"><label class="form-label small">Tanggal</label><input type="date" name="schedule_date" class="form-control psl-input" required></div>
        <div class="col-md-1"><label class="form-label small">Hari</label><input type="text" name="day_name" class="form-control psl-input" value="Minggu" required></div>
        <div class="col-md-1"><label class="form-label small">Mulai</label><input type="time" name="start_time" class="form-control psl-input" required></div>
        <div class="col-md-1"><label class="form-label small">Selesai</label><input type="time" name="end_time" class="form-control psl-input" required></div>
        <div class="col-md-1"><label class="form-label small">Bahasa</label><select name="language" class="form-select psl-input"><option value="id">ID</option><option value="en">EN</option></select></div>
        <div class="col-md-1"><button type="submit" class="btn btn-psl btn-psl-primary w-100">+</button></div>
    </form>
</div>
<div class="psl-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Tanggal</th><th>Jam</th><th>Lokasi</th><th>Jenis</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse ($schedules as $s)
                    <tr>
                        <td>{{ $s->schedule_date }} ({{ $s->day_name }})</td>
                        <td>{{ $s->start_time }}–{{ $s->end_time }}</td>
                        <td>{{ $s->location_name }}</td>
                        <td>{{ $s->type_name }} ({{ strtoupper($s->language) }})</td>
                        <td><span class="psl-badge psl-bg-gold">{{ $s->status }}</span></td>
                        <td class="text-end">
                            @if ($s->status === 'draft' && auth()->user()?->hasPermission('mass_schedule.verify'))
                                <form method="POST" action="{{ route('admin.ops.mass.publish', $s->id) }}">@csrf<button class="btn btn-sm btn-psl btn-psl-surface">Sahkan</button></form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center psl-text-muted py-4">Belum ada jadwal Misa. DATA MENUNGGU KONFIRMASI.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

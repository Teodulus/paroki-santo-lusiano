@extends('layouts.admin')

@section('title', $org->name.' — Organisasi')
@section('breadcrumb', 'Organisasi / '.$org->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div><h1 class="h2 mb-0">{{ $org->name }}</h1><small class="psl-text-muted">{{ $org->full_name }}</small></div>
    <a href="{{ route('admin.ops.organizations.index') }}" class="btn btn-psl btn-psl-surface">&larr; Kembali</a>
</div>
<div class="psl-card">
    <form method="POST" action="{{ route('admin.ops.organizations.members.add', $org->id) }}" class="row g-2 mb-3">
        @csrf
        <div class="col-md-8"><input type="text" name="member_name" class="form-control psl-input" placeholder="Nama anggota baru..." required></div>
        <div class="col-md-4"><button type="submit" class="btn btn-psl btn-psl-primary w-100">+ Tambah Anggota</button></div>
    </form>
    <ul class="list-group list-group-flush">
        @forelse ($members as $m)
            <li class="list-group-item bg-transparent d-flex justify-content-between"><span class="fw-semibold">{{ $m->member_name }}</span><span class="psl-badge psl-bg-olive">{{ $m->status }}</span></li>
        @empty
            <li class="list-group-item bg-transparent psl-text-muted">Belum ada anggota terdaftar.</li>
        @endforelse
    </ul>
</div>
@endsection

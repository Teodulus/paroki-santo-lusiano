@extends('layouts.admin')

@section('title', 'Organisasi Kategorial — Dashboard')
@section('breadcrumb', 'Operasional / Organisasi')

@section('content')
<h1 class="h2 mb-3">Organisasi Kategorial</h1>
<div class="row g-3">
    @foreach ($organizations as $o)
        <div class="col-md-6 col-lg-4">
            <div class="psl-card h-100 d-flex flex-column justify-content-between">
                <div>
                    <h2 class="h4 mb-1">{{ $o->name }}</h2>
                    <p class="small psl-text-muted">{{ $o->full_name }}</p>
                    <span class="psl-badge psl-bg-violet">{{ $o->members_count }} anggota</span>
                </div>
                <a href="{{ route('admin.ops.organizations.show', $o->id) }}" class="btn btn-psl btn-psl-surface w-100 mt-3">Kelola</a>
            </div>
        </div>
    @endforeach
</div>
@endsection

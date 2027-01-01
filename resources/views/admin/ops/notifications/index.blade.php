@extends('layouts.admin')

@section('title', 'Notifikasi Internal — Dashboard')
@section('breadcrumb', 'Operasional / Notifikasi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h2 mb-0">Notifikasi Internal</h1>
    <form method="POST" action="{{ route('admin.ops.notifications.read_all') }}">@csrf<button type="submit" class="btn btn-psl btn-psl-surface">Tandai Semua Dibaca</button></form>
</div>
<div class="psl-card">
    @forelse ($notifications as $n)
        <div class="psl-card-soft mb-2 d-flex justify-content-between align-items-center gap-2 {{ $n->read_at ? 'opacity-75' : '' }}">
            <div>
                <div class="fw-bold">{{ $n->title }} @if(!$n->read_at)<span class="psl-badge psl-bg-crimson ms-1">Baru</span>@endif</div>
                <div class="small psl-text-muted">{{ $n->message }}</div>
            </div>
            @if (!$n->read_at)
                <form method="POST" action="{{ route('admin.ops.notifications.read', $n->id) }}">@csrf<button class="btn btn-sm btn-psl btn-psl-gold">Dibaca</button></form>
            @endif
        </div>
    @empty
        <p class="psl-text-muted mb-0 text-center py-3">Belum ada notifikasi.</p>
    @endforelse
</div>
@endsection

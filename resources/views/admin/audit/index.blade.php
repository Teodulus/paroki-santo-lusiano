@extends('layouts.admin')

@section('title', 'Audit Log — Dashboard')
@section('breadcrumb', 'Sistem / Audit Log')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h2 mb-0">Audit Log (Append-Only)</h1>
    <form method="GET" class="d-flex gap-2">
        <input type="search" name="action" value="{{ $action }}" class="form-control psl-input" placeholder="Filter aksi...">
        <select name="result" class="form-select psl-input" style="max-width: 150px;">
            <option value="">Semua</option>
            <option value="success" {{ $result === 'success' ? 'selected' : '' }}>success</option>
            <option value="denied" {{ $result === 'denied' ? 'selected' : '' }}>denied</option>
            <option value="failed" {{ $result === 'failed' ? 'selected' : '' }}>failed</option>
        </select>
        <button type="submit" class="btn btn-psl btn-psl-gold">Filter</button>
    </form>
</div>
<div class="psl-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Waktu (WIB)</th><th>Aksi</th><th>Pelaku</th><th>Hasil</th><th>Alasan</th><th>IP</th></tr></thead>
            <tbody>
                @forelse ($logs as $log)
                    <tr>
                        <td class="small text-nowrap">{{ $log->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i:s') }}</td>
                        <td><code>{{ $log->action }}</code></td>
                        <td class="small">{{ $log->actor_email ?? '—' }}</td>
                        <td><span class="psl-badge {{ $log->result === 'success' ? 'psl-bg-olive' : 'psl-bg-crimson' }}">{{ $log->result }}</span></td>
                        <td class="small">{{ $log->reason ?? '—' }}</td>
                        <td class="small">{{ $log->ip_address ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center psl-text-muted py-4">Belum ada catatan audit log.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $logs->links() }}</div>
@endsection

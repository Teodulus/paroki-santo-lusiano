@extends('layouts.admin')

@section('title', 'Keuangan DKP — Dashboard')
@section('breadcrumb', 'Operasional / Keuangan DKP')

@section('content')
<h1 class="h2 mb-3">Keuangan DKP</h1>
<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="psl-card"><div class="small fw-bold psl-text-muted">Total Pemasukan (Posted)</div><div class="h3 fw-bold mb-0">Rp {{ number_format($totals['income'], 0, ',', '.') }}</div></div></div>
    <div class="col-md-4"><div class="psl-card"><div class="small fw-bold psl-text-muted">Total Pengeluaran (Posted)</div><div class="h3 fw-bold mb-0">Rp {{ number_format($totals['expense'], 0, ',', '.') }}</div></div></div>
    <div class="col-md-4"><div class="psl-card"><div class="small fw-bold psl-text-muted">Saldo Bersih</div><div class="h3 fw-bold mb-0">Rp {{ number_format($totals['income'] - $totals['expense'], 0, ',', '.') }}</div></div></div>
</div>
<div class="psl-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Nomor</th><th>Tanggal</th><th>Jenis</th><th>Akun / Kategori</th><th>Nominal</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse ($transactions as $tx)
                    <tr>
                        <td><code>{{ $tx->transaction_number }}</code></td>
                        <td class="small">{{ $tx->transaction_date }}</td>
                        <td><span class="psl-badge {{ $tx->flow_type === 'income' ? 'psl-bg-olive' : 'psl-bg-crimson' }}">{{ $tx->flow_type }}</span></td>
                        <td class="small">{{ $tx->account_name }} / {{ $tx->category_name }}</td>
                        <td class="fw-bold">Rp {{ number_format($tx->amount, 0, ',', '.') }}</td>
                        <td><span class="psl-badge psl-bg-gold">{{ $tx->status }}</span></td>
                        <td class="text-end">
                            @if ($tx->status === 'submitted' && auth()->user()?->hasPermission('finance.approve'))
                                <form method="POST" action="{{ route('admin.ops.finance.transactions.approve', $tx->id) }}">@csrf<button class="btn btn-sm btn-psl btn-psl-primary">Setujui</button></form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center psl-text-muted py-4">Belum ada transaksi tercatat. Tidak ada angka keuangan fiktif.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@extends('layouts.admin')

@section('title', 'Review Nama Ganda Pengurus — Dashboard')
@section('breadcrumb', 'Pengurus / Review Nama Ganda')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h2 mb-0">Review Kemungkinan Nama Ganda</h1>
    <a href="{{ route('admin.appointments.index') }}" class="btn btn-psl btn-psl-surface">&larr; Kembali</a>
</div>
<div class="psl-unverified-banner mb-3">
    Sistem tidak pernah menggabungkan atau menghapus record orang secara otomatis berdasarkan kesamaan nama. Verifikasi wajib dilakukan secara manual oleh Sekretariat.
</div>
<div class="psl-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Kode</th><th>Nama Lengkap</th><th>Grup Duplikat</th><th>Penugasan</th></tr></thead>
            <tbody>
                @foreach ($duplicates as $p)
                    <tr>
                        <td><code>{{ $p->code }}</code></td>
                        <td class="fw-bold">{{ $p->full_name }}</td>
                        <td class="small"><code>{{ $p->duplicate_group_key }}</code></td>
                        <td class="small">
                            @foreach ($p->appointments as $a)
                                <div>{{ $a->position?->name }} — {{ $a->wilayah ? 'Wil. '.$a->wilayah->name : 'Lingk. '.$a->lingkungan?->number.'. '.$a->lingkungan?->name }}</div>
                            @endforeach
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $duplicates->links() }}</div>
@endsection

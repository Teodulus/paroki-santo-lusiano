@extends('layouts.admin')

@section('title', $application->application_number.' — Sakramen')
@section('breadcrumb', 'Sakramen / '.$application->application_number)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h2 mb-0">{{ $application->application_number }}</h1>
        <small class="psl-text-muted">{{ $application->type_name }} &bull; {{ $application->applicant_name }}</small>
    </div>
    <span class="psl-badge psl-bg-gold fs-6">{{ $application->status }}</span>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="psl-card mb-4">
            <h2 class="h5 mb-3">Dokumen Privat</h2>
            <form method="POST" action="{{ route('admin.ops.sacraments.documents.upload', $application->id) }}" enctype="multipart/form-data" class="mb-3">
                @csrf
                <div class="mb-2">
                    <select name="document_type" class="form-select psl-input" required>
                        <option value="requirement">Dokumen Persyaratan</option>
                        <option value="form">Formulir</option>
                        <option value="cover_letter">Surat Pengantar</option>
                        <option value="supporting">Dokumen Pendukung</option>
                    </select>
                </div>
                <div class="mb-2"><input type="file" name="file" class="form-control psl-input" accept=".pdf,.jpg,.jpeg,.png" required></div>
                <button type="submit" class="btn btn-psl btn-psl-gold">Unggah Privat</button>
            </form>
            <ul class="list-group list-group-flush">
                @forelse ($documents as $doc)
                    <li class="list-group-item bg-transparent d-flex justify-content-between align-items-center">
                        <span class="small">{{ $doc->original_name }}</span>
                        <a href="{{ route('admin.ops.sacraments.documents.download', $doc->id) }}" class="btn btn-sm btn-psl btn-psl-surface">Unduh</a>
                    </li>
                @empty
                    <li class="list-group-item bg-transparent small psl-text-muted">Belum ada dokumen.</li>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="col-lg-6">
        @if (auth()->user()?->hasPermission('sacrament.review'))
            <div class="psl-card mb-4">
                <h2 class="h5 mb-3">Perbarui Status</h2>
                <form method="POST" action="{{ route('admin.ops.sacraments.status', $application->id) }}">
                    @csrf
                    <div class="mb-2">
                        <select name="status" class="form-select psl-input" required>
                            @foreach (['under_review','need_revision','approved','rejected','scheduled','completed','cancelled'] as $st)
                                <option value="{{ $st }}">{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2"><input type="text" name="notes" class="form-control psl-input" placeholder="Catatan"></div>
                    <div class="mb-2"><input type="text" name="rejection_reason" class="form-control psl-input" placeholder="Alasan penolakan (wajib jika rejected)"></div>
                    <button type="submit" class="btn btn-psl btn-psl-primary">Simpan Status</button>
                </form>
            </div>
        @endif

        <div class="psl-card">
            <h2 class="h5 mb-3">Histori Status (Append-Only)</h2>
            @foreach ($history as $h)
                <div class="psl-card-soft mb-2 small">
                    <strong>{{ $h->from_status }} &rarr; {{ $h->to_status }}</strong>
                    <div class="psl-text-muted">{{ $h->notes }}</div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@extends('layouts.admin')

@section('title', 'Berita & CMS — Dashboard')
@section('breadcrumb', 'Operasional / Berita & CMS')

@section('content')
<h1 class="h2 mb-3">Berita &amp; Pengumuman (CMS)</h1>
<div class="psl-card mb-4">
    <form method="POST" action="{{ route('admin.ops.news.store') }}" class="row g-2">
        @csrf
        <div class="col-md-4"><select name="news_category_id" class="form-select psl-input">@foreach ($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
        <div class="col-md-8"><input type="text" name="title" class="form-control psl-input" placeholder="Judul berita..." required></div>
        <div class="col-12"><textarea name="body" class="form-control psl-input" rows="3" placeholder="Isi berita..." required></textarea></div>
        <div class="col-12"><button type="submit" class="btn btn-psl btn-psl-primary">Simpan Draf</button></div>
    </form>
</div>
<div class="psl-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Judul</th><th>Kategori</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse ($articles as $a)
                    <tr>
                        <td class="fw-bold">{{ $a->title }}</td>
                        <td>{{ $a->category_name }}</td>
                        <td><span class="psl-badge psl-bg-gold">{{ $a->status }}</span></td>
                        <td class="text-end d-flex gap-1 justify-content-end">
                            @if ($a->status === 'draft')
                                <form method="POST" action="{{ route('admin.ops.news.review', $a->id) }}">@csrf<button class="btn btn-sm btn-psl btn-psl-surface">Ajukan Review</button></form>
                            @endif
                            @if (in_array($a->status, ['draft','review']) && auth()->user()?->hasPermission('news.publish'))
                                <form method="POST" action="{{ route('admin.ops.news.publish', $a->id) }}">@csrf<button class="btn btn-sm btn-psl btn-psl-primary">Terbitkan</button></form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center psl-text-muted py-4">Belum ada artikel berita.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

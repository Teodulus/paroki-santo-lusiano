@extends('layouts.admin')

@section('title', 'Kelola Pengguna '.$user->name.' — Dashboard')
@section('breadcrumb', 'Pengguna / Kelola')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div><h1 class="h2 mb-0">{{ $user->name }}</h1><small class="psl-text-muted">{{ $user->email }}</small></div>
    <a href="{{ route('admin.users.index') }}" class="btn btn-psl btn-psl-surface">&larr; Kembali</a>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="psl-card">
            <h2 class="h4 mb-3">Status &amp; Verifikasi</h2>
            <form method="POST" action="{{ route('admin.users.status', $user) }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Status Akun</label>
                    <select name="status" class="form-select psl-input">
                        @foreach (['pending_verification','active','suspended'] as $s)
                            <option value="{{ $s }}" {{ $user->status === $s ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Terverifikasi</label>
                    <select name="is_verified" class="form-select psl-input">
                        <option value="1" {{ $user->is_verified ? 'selected' : '' }}>Ya</option>
                        <option value="0" {{ ! $user->is_verified ? 'selected' : '' }}>Tidak</option>
                    </select>
                </div>
                <div class="mb-3"><label class="form-label">Alasan</label><input type="text" name="reason" class="form-control psl-input"></div>
                <button type="submit" class="btn btn-psl btn-psl-primary w-100">Simpan Status</button>
            </form>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="psl-card mb-4">
            <h2 class="h4 mb-3">Role Inti</h2>
            @foreach ($user->roleAssignments as $a)
                <div class="psl-card-soft mb-2 d-flex justify-content-between align-items-center">
                    <div>
                        <strong>{{ $a->role?->name }}</strong>
                        <span class="psl-badge psl-bg-gold ms-1">{{ $a->scope_type }}{{ $a->scope_id ? ':'.$a->scope_id : '' }}</span>
                        @if (! $a->is_active)<span class="psl-badge psl-bg-surface ms-1">nonaktif</span>@endif
                    </div>
                    @if ($a->is_active && auth()->user()?->hasPermission('roles.assign'))
                        <form method="POST" action="{{ route('admin.users.roles.revoke', [$user, $a]) }}">@csrf<button class="btn btn-sm btn-psl btn-psl-surface">Cabut</button></form>
                    @endif
                </div>
            @endforeach
            @if (auth()->user()?->hasPermission('roles.assign'))
                <form method="POST" action="{{ route('admin.users.roles.assign', $user) }}" class="row g-2 mt-2 align-items-end">
                    @csrf
                    <div class="col-md-4"><label class="form-label small">Role</label><select name="role_id" class="form-select psl-input">@foreach ($roles as $r)<option value="{{ $r->id }}">{{ $r->name }}</option>@endforeach</select></div>
                    <div class="col-md-3"><label class="form-label small">Scope</label><select name="scope_type" class="form-select psl-input">@foreach (['self','lingkungan','wilayah','stasi','organization','finance','parish','system'] as $st)<option value="{{ $st }}">{{ $st }}</option>@endforeach</select></div>
                    <div class="col-md-3"><label class="form-label small">Scope ID</label><input type="text" name="scope_id" class="form-control psl-input" placeholder="UUID opsional"></div>
                    <div class="col-md-2"><button type="submit" class="btn btn-psl btn-psl-gold w-100">+</button></div>
                </form>
            @endif
        </div>

        @if (auth()->user()?->hasPermission('roles.assign'))
            <div class="psl-card">
                <h2 class="h4 mb-3">Permission Set Tambahan</h2>
                <form method="POST" action="{{ route('admin.users.sets.assign', $user) }}" class="row g-2 align-items-end">
                    @csrf
                    <div class="col-md-4"><label class="form-label small">Permission Set</label><select name="permission_set_id" class="form-select psl-input">@foreach ($permissionSets as $ps)<option value="{{ $ps->id }}">{{ $ps->name }}</option>@endforeach</select></div>
                    <div class="col-md-3"><label class="form-label small">Scope</label><select name="scope_type" class="form-select psl-input"><option value="parish">parish</option><option value="stasi">stasi</option><option value="wilayah">wilayah</option><option value="lingkungan">lingkungan</option></select></div>
                    <div class="col-md-3"><label class="form-label small">Scope ID</label><input type="text" name="scope_id" class="form-control psl-input"></div>
                    <div class="col-md-2"><button type="submit" class="btn btn-psl btn-psl-violet w-100" style="background-color:var(--psl-violet);">+</button></div>
                </form>
            </div>
        @endif
    </div>
</div>
@endsection

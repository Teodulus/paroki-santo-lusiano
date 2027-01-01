@extends('layouts.admin')

@section('title', 'Pengaturan — Dashboard')
@section('breadcrumb', 'Pengaturan')

@section('content')
<h1 class="h2 mb-3">Pengaturan &amp; Informasi Sistem</h1>
<div class="row g-4">
    <div class="col-lg-6">
        <div class="psl-card h-100">
            <h2 class="h4 mb-3">Profil Akun</h2>
            <dl class="row mb-0">
                <dt class="col-sm-4">Nama</dt><dd class="col-sm-8">{{ $user->name }}</dd>
                <dt class="col-sm-4">Email</dt><dd class="col-sm-8">{{ $user->email }}</dd>
                <dt class="col-sm-4">Status</dt><dd class="col-sm-8"><span class="psl-badge psl-bg-olive">{{ $user->status }}</span></dd>
            </dl>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="psl-card h-100">
            <h2 class="h4 mb-3">Informasi Lingkungan Aplikasi</h2>
            <dl class="row mb-0">
                <dt class="col-sm-5">Aplikasi</dt><dd class="col-sm-7">{{ $systemInfo['app_name'] }}</dd>
                <dt class="col-sm-5">Zona Waktu</dt><dd class="col-sm-7">{{ $systemInfo['timezone'] }}</dd>
                <dt class="col-sm-5">Bahasa</dt><dd class="col-sm-7">{{ $systemInfo['locale'] }}</dd>
                <dt class="col-sm-5">Driver DB Lokal</dt><dd class="col-sm-7"><code>{{ $systemInfo['db_driver'] }}</code></dd>
                <dt class="col-sm-5">Konteks RLS</dt><dd class="col-sm-7">{{ $systemInfo['rls_context_enabled'] }}</dd>
            </dl>
        </div>
    </div>
</div>
@endsection

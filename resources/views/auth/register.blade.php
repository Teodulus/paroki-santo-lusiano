@extends('layouts.public')

@section('title', 'Daftar Akun Umat — Paroki Santo Lusiano')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="psl-card">
                <span class="psl-badge psl-bg-olive mb-2">
                    <i class="bi bi-person-check-fill"></i> Pendaftaran Mandiri
                </span>
                <h1 class="h3 fw-bold mb-1">Daftar Akun Umat</h1>
                <p class="psl-text-muted mb-3">
                    Sesuai kebijakan keamanan (FR-AUTH-001), akun baru akan berstatus <strong>menunggu verifikasi Sekretariat</strong> sebelum dapat mengakses portal internal.
                </p>

                @if ($errors->any())
                    <div class="alert border border-2 border-dark rounded-3 mb-3" style="background-color: #FBEAEA; color: #5C0E14;" role="alert">
                        <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Periksa kembali isian formulir</div>
                        <ul class="mb-0 ps-3 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register.store') }}" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <input type="text" id="name" name="name" class="form-control psl-input" value="{{ old('name') }}" required autocomplete="name">
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Alamat Email</label>
                        <input type="email" id="email" name="email" class="form-control psl-input" value="{{ old('email') }}" required autocomplete="email">
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Kata Sandi</label>
                        <input type="password" id="password" name="password" class="form-control psl-input" required autocomplete="new-password">
                        <div class="form-text">Minimal 8 karakter dengan kombinasi huruf dan angka.</div>
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control psl-input" required autocomplete="new-password">
                    </div>

                    <button type="submit" class="btn btn-psl btn-psl-gold w-100 mb-3">
                        <i class="bi bi-send-check me-1"></i> Kirim Pendaftaran
                    </button>

                    <div class="text-center small">
                        Sudah memiliki akun?
                        <a href="{{ route('login') }}" class="fw-bold">Masuk di sini</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

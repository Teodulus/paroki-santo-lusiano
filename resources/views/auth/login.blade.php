@extends('layouts.public')

@section('title', 'Masuk — Paroki Santo Lusiano')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <div class="psl-card">
                <span class="psl-badge psl-bg-sapphire mb-2">
                    <i class="bi bi-lock-fill"></i> Portal Internal
                </span>
                <h1 class="h3 fw-bold mb-1">Masuk ke Sistem</h1>
                <p class="psl-text-muted mb-4">Gunakan akun terdaftar dan terverifikasi untuk mengakses layanan internal Paroki Santo Lusiano.</p>

                @if ($errors->any())
                    <div class="alert border border-2 border-dark rounded-3 mb-3" style="background-color: #FBEAEA; color: #5C0E14;" role="alert">
                        <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Gagal masuk</div>
                        <ul class="mb-0 ps-3 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.attempt') }}" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Alamat Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control psl-input @error('email') is-invalid @enderror"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="email"
                        >
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Kata Sandi</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control psl-input @error('password') is-invalid @enderror"
                            required
                            autocomplete="current-password"
                        >
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input border-dark" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label fw-medium" for="remember">Ingat sesi saya di perangkat ini</label>
                    </div>

                    <button type="submit" class="btn btn-psl btn-psl-primary w-100 mb-3">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                    </button>

                    <div class="text-center small">
                        Belum memiliki akun umat?
                        <a href="{{ route('register') }}" class="fw-bold">Daftar di sini</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

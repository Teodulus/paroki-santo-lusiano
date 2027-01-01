<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Role;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(
        private readonly AuditLogService $audit
    ) {}

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $throttleKey = Str::transliterate(Str::lower($request->input('email')).'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $this->audit->record(
                action: 'auth.login.rate_limited',
                result: 'denied',
                reason: 'Terlalu banyak percobaan login gagal.',
                metadata: ['email' => $request->input('email'), 'retry_after' => $seconds],
                request: $request,
            );

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => "Terlalu banyak percobaan masuk. Silakan coba kembali dalam {$seconds} detik."]);
        }

        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            RateLimiter::hit($throttleKey, 60);

            $this->audit->record(
                action: 'auth.login.failed',
                result: 'failed',
                reason: 'Kredensial tidak cocok.',
                metadata: ['email' => $request->input('email')],
                request: $request,
            );

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau kata sandi tidak sesuai.']);
        }

        /** @var User $user */
        $user = Auth::user();

        if (! $user->isActiveAndVerified()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $this->audit->record(
                action: 'auth.login.blocked',
                result: 'denied',
                actor: $user,
                reason: "Status akun: {$user->status}, terverifikasi: ".($user->is_verified ? 'ya' : 'tidak'),
                request: $request,
            );

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Akun Anda belum diverifikasi oleh Sekretariat atau sedang ditangguhkan.']);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();

        $user->forceFill([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ])->save();

        $this->audit->record(
            action: 'auth.login.succeeded',
            result: 'success',
            actor: $user,
            entityType: User::class,
            entityId: (string) $user->id,
            request: $request,
        );

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Selamat datang kembali, '.$user->name.'.');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        // FR-AUTH-001: Akun baru berstatus belum terverifikasi hingga proses verifikasi selesai
        $user = User::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => $request->input('password'),
            'status' => User::STATUS_PENDING,
            'is_verified' => false,
        ]);

        // Tetapkan role awal 'umat' dalam kondisi belum aktif sampai verifikasi sekretariat
        $umatRole = Role::where('code', 'umat')->first();
        if ($umatRole) {
            $user->roleAssignments()->create([
                'role_id' => $umatRole->id,
                'scope_type' => 'self',
                'scope_id' => (string) $user->id,
                'is_active' => false,
                'reason' => 'Pendaftaran mandiri — menunggu verifikasi Sekretariat.',
            ]);
        }

        $this->audit->record(
            action: 'auth.register.pending',
            result: 'success',
            actor: $user,
            entityType: User::class,
            entityId: (string) $user->id,
            reason: 'Akun baru dibuat dengan status menunggu verifikasi.',
            request: $request,
        );

        return redirect()->route('login')
            ->with('success', 'Pendaftaran berhasil diterima. Akun Anda berstatus menunggu verifikasi Sekretariat sebelum dapat mengakses portal internal.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $user = $request->user();

        $this->audit->record(
            action: 'auth.logout',
            result: 'success',
            actor: $user,
            entityType: $user ? User::class : null,
            entityId: $user ? (string) $user->id : null,
            request: $request,
        );

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Anda telah keluar dari sistem dengan aman.');
    }
}

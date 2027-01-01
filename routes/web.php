<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Public\CommunityController;
use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\Public\MassScheduleController;
use App\Http\Controllers\Public\NewsController;
use App\Http\Controllers\Public\OfferingController;
use App\Http\Controllers\Public\ProfileController;
use App\Http\Controllers\Public\SacramentInfoController;
use App\Http\Controllers\Public\SitemapController;
use App\Http\Controllers\Public\TerritoryController;
use App\Http\Controllers\Public\TerritorySearchController;
use App\Http\Controllers\Public\WartaController;
use Illuminate\Support\Facades\Route;

// Website Publik — Beranda
Route::get('/', [HomeController::class, 'index'])->name('home');

// Profil Paroki
Route::get('/profil/{slug}', [ProfileController::class, 'show'])->name('profile.show');

// Jadwal Misa
Route::prefix('jadwal-misa')->name('mass.')->group(function () {
    Route::get('/', [MassScheduleController::class, 'index'])->name('index');
    Route::get('/english-mass', [MassScheduleController::class, 'englishMass'])->name('english');
    Route::get('/imam', [MassScheduleController::class, 'priests'])->name('priests');
});

// Wilayah Paroki & Pencarian Lingkungan
Route::prefix('wilayah-paroki')->name('territory.')->group(function () {
    Route::get('/peta', [TerritoryController::class, 'map'])->name('map');
    Route::get('/stasi', [TerritoryController::class, 'stasiIndex'])->name('stasi.index');
    Route::get('/stasi/{code}', [TerritoryController::class, 'stasiShow'])->name('stasi.show');
    Route::get('/wilayah', [TerritoryController::class, 'wilayahIndex'])->name('wilayah.index');
    Route::get('/wilayah/{code}', [TerritoryController::class, 'wilayahShow'])->name('wilayah.show');
    Route::get('/lingkungan', [TerritoryController::class, 'lingkunganIndex'])->name('lingkungan.index');
    Route::get('/lingkungan/{number}', [TerritoryController::class, 'lingkunganShow'])
        ->whereNumber('number')
        ->name('lingkungan.show');
    Route::get('/cari-lingkungan', [TerritorySearchController::class, 'index'])->name('search');
    Route::get('/api/cari-lingkungan', [TerritorySearchController::class, 'autocomplete'])
        ->middleware('throttle:60,1')
        ->name('search.autocomplete');
});

// Pelayanan Sakramen (Informasi Publik)
Route::prefix('sakramen')->name('sacraments.')->group(function () {
    Route::get('/', [SacramentInfoController::class, 'index'])->name('index');
    Route::get('/{slug}', [SacramentInfoController::class, 'show'])->name('show');
});

// Kegiatan & Komunitas Kategorial
Route::prefix('komunitas')->name('communities.')->group(function () {
    Route::get('/', [CommunityController::class, 'index'])->name('index');
    Route::get('/{slug}', [CommunityController::class, 'show'])->name('show');
});

// Berita, Warta, Persembahan & Kontak
Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('news.show');
Route::get('/warta-paroki', [WartaController::class, 'index'])->name('warta.index');
Route::get('/persembahan', [OfferingController::class, 'index'])->name('offering.index');
Route::get('/kontak', [ContactController::class, 'index'])->name('contact.index');

// SEO
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// Autentikasi Laravel Native (Tahap 1 — tidak diubah)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Portal / Dashboard Administrasi Internal (Tahap 1 — tidak diubah)
Route::middleware(['auth', 'permission:dashboard.access'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

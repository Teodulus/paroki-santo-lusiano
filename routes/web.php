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

// Portal / Dashboard Administrasi Internal (Tahap 1 & Tahap 4)
Route::middleware(['auth', 'permission:dashboard.access'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/pengaturan', [\App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('admin.settings.index');

    // Manajemen Wilayah (Stasi, Wilayah, Lingkungan)
    Route::middleware('permission:territorial.view')->prefix('dashboard/wilayah-paroki')->name('admin.territory.')->group(function () {
        Route::get('/hierarki', [\App\Http\Controllers\Admin\TerritoryManagementController::class, 'hierarchy'])->name('hierarchy');
        Route::get('/stasi', [\App\Http\Controllers\Admin\TerritoryManagementController::class, 'stasiIndex'])->name('stasi');
        Route::get('/stasi/{stasi}', [\App\Http\Controllers\Admin\TerritoryManagementController::class, 'stasiShow'])->name('stasi.show');
        Route::get('/wilayah', [\App\Http\Controllers\Admin\TerritoryManagementController::class, 'wilayahIndex'])->name('wilayah');
        Route::get('/wilayah/{wilayah}', [\App\Http\Controllers\Admin\TerritoryManagementController::class, 'wilayahShow'])->name('wilayah.show');
        Route::get('/lingkungan', [\App\Http\Controllers\Admin\TerritoryManagementController::class, 'lingkunganIndex'])->name('lingkungan');
        Route::get('/lingkungan/{lingkungan}', [\App\Http\Controllers\Admin\TerritoryManagementController::class, 'lingkunganShow'])->name('lingkungan.show');
    });

    // Manajemen Pengurus & Appointment
    Route::middleware('permission:territorial.view')->prefix('dashboard/pengurus')->name('admin.appointments.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\AppointmentManagementController::class, 'index'])->name('index');
        Route::middleware('permission:territorial.manage')->group(function () {
            Route::get('/tambah', [\App\Http\Controllers\Admin\AppointmentManagementController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\AppointmentManagementController::class, 'store'])->name('store');
            Route::post('/{appointment}/akhiri', [\App\Http\Controllers\Admin\AppointmentManagementController::class, 'end'])->name('end');
            Route::get('/duplikat', [\App\Http\Controllers\Admin\AppointmentManagementController::class, 'duplicates'])->name('duplicates');
        });
    });

    // Data Umat
    Route::middleware('permission:parishioners.view')->prefix('dashboard/umat')->name('admin.people.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\PersonController::class, 'index'])->name('index');
        Route::middleware('permission:parishioners.manage')->group(function () {
            Route::get('/tambah', [\App\Http\Controllers\Admin\PersonController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\PersonController::class, 'store'])->name('store');
            Route::get('/{person}/edit', [\App\Http\Controllers\Admin\PersonController::class, 'edit'])->name('edit');
            Route::put('/{person}', [\App\Http\Controllers\Admin\PersonController::class, 'update'])->name('update');
            Route::post('/{person}/nonaktifkan', [\App\Http\Controllers\Admin\PersonController::class, 'deactivate'])->name('deactivate');
        });
        Route::get('/{person}', [\App\Http\Controllers\Admin\PersonController::class, 'show'])->name('show');
    });

    // Data Keluarga
    Route::middleware('permission:parishioners.view')->prefix('dashboard/keluarga')->name('admin.families.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\FamilyController::class, 'index'])->name('index');
        Route::middleware('permission:parishioners.manage')->group(function () {
            Route::get('/tambah', [\App\Http\Controllers\Admin\FamilyController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\FamilyController::class, 'store'])->name('store');
            Route::post('/{family}/anggota', [\App\Http\Controllers\Admin\FamilyController::class, 'addMember'])->name('members.add');
            Route::post('/{family}/pindah', [\App\Http\Controllers\Admin\FamilyController::class, 'moveLingkungan'])->name('move');
        });
        Route::get('/{family}', [\App\Http\Controllers\Admin\FamilyController::class, 'show'])->name('show');
    });

    // Manajemen Pengguna & RBAC
    Route::middleware('permission:users.manage')->prefix('dashboard/pengguna')->name('admin.users.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\UserManagementController::class, 'index'])->name('index');
        Route::get('/{user}', [\App\Http\Controllers\Admin\UserManagementController::class, 'show'])->name('show');
        Route::post('/{user}/status', [\App\Http\Controllers\Admin\UserManagementController::class, 'updateStatus'])->name('status');
        Route::post('/{user}/role', [\App\Http\Controllers\Admin\UserManagementController::class, 'assignRole'])->middleware('permission:roles.assign')->name('roles.assign');
        Route::post('/{user}/role/{assignment}/cabut', [\App\Http\Controllers\Admin\UserManagementController::class, 'revokeRole'])->middleware('permission:roles.assign')->name('roles.revoke');
        Route::post('/{user}/permission-set', [\App\Http\Controllers\Admin\UserManagementController::class, 'assignPermissionSet'])->middleware('permission:roles.assign')->name('sets.assign');
    });

    // Audit Log (Append-Only Read-Only)
    Route::middleware('permission:audit.view')->get('/dashboard/audit-log', [\App\Http\Controllers\Admin\AuditLogController::class, 'index'])->name('admin.audit.index');

    // Laporan Dasar
    Route::middleware('permission:territorial.view')->get('/dashboard/laporan', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('admin.reports.index');

    // === TAHAP 5: MODUL OPERASIONAL PAROKI ===
    Route::prefix('dashboard/operasional')->name('admin.ops.')->group(function () {
        // 1. Sakramen
        Route::prefix('sakramen')->name('sacraments.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\Ops\SacramentController::class, 'index'])->name('index');
            Route::post('/', [\App\Http\Controllers\Admin\Ops\SacramentController::class, 'store'])->name('store');
            Route::get('/{id}', [\App\Http\Controllers\Admin\Ops\SacramentController::class, 'show'])->name('show');
            Route::post('/{id}/status', [\App\Http\Controllers\Admin\Ops\SacramentController::class, 'updateStatus'])->middleware('permission:sacrament.review')->name('status');
            Route::post('/{id}/dokumen', [\App\Http\Controllers\Admin\Ops\SacramentController::class, 'uploadDocument'])->name('documents.upload');
            Route::get('/dokumen/{docId}/unduh', [\App\Http\Controllers\Admin\Ops\SacramentController::class, 'downloadDocument'])->name('documents.download');
        });

        // 2. Jadwal Misa & Liturgi
        Route::middleware('permission:mass_schedule.manage')->prefix('jadwal-misa')->name('mass.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\Ops\MassScheduleController::class, 'index'])->name('index');
            Route::post('/', [\App\Http\Controllers\Admin\Ops\MassScheduleController::class, 'store'])->name('store');
            Route::post('/{id}/terbitkan', [\App\Http\Controllers\Admin\Ops\MassScheduleController::class, 'publish'])->middleware('permission:mass_schedule.verify')->name('publish');
        });

        // 3. Kegiatan & Pendaftaran
        Route::prefix('kegiatan')->name('activities.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\Ops\ActivityController::class, 'index'])->name('index');
            Route::post('/', [\App\Http\Controllers\Admin\Ops\ActivityController::class, 'store'])->middleware('permission:activity.manage')->name('store');
            Route::post('/{id}/daftar', [\App\Http\Controllers\Admin\Ops\ActivityController::class, 'register'])->name('register');
            Route::post('/presensi/{registrationId}', [\App\Http\Controllers\Admin\Ops\ActivityController::class, 'checkIn'])->middleware('permission:activity.manage')->name('checkin');
        });

        // 4. Organisasi Kategorial
        Route::middleware('permission:organization.manage')->prefix('organisasi')->name('organizations.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\Ops\OrganizationController::class, 'index'])->name('index');
            Route::get('/{id}', [\App\Http\Controllers\Admin\Ops\OrganizationController::class, 'show'])->name('show');
            Route::post('/{id}/anggota', [\App\Http\Controllers\Admin\Ops\OrganizationController::class, 'addMember'])->name('members.add');
        });

        // 5. Keuangan DKP (tertutup bagi non-DKP)
        Route::middleware('permission:finance.view')->prefix('keuangan')->name('finance.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\Ops\FinanceController::class, 'index'])->name('index');
            Route::post('/akun', [\App\Http\Controllers\Admin\Ops\FinanceController::class, 'storeAccount'])->middleware('permission:finance.create')->name('accounts.store');
            Route::post('/kategori', [\App\Http\Controllers\Admin\Ops\FinanceController::class, 'storeCategory'])->middleware('permission:finance.create')->name('categories.store');
            Route::post('/transaksi', [\App\Http\Controllers\Admin\Ops\FinanceController::class, 'storeTransaction'])->middleware('permission:finance.create')->name('transactions.store');
            Route::post('/transaksi/{id}/setujui', [\App\Http\Controllers\Admin\Ops\FinanceController::class, 'approve'])->middleware('permission:finance.approve')->name('transactions.approve');
            Route::post('/transaksi/{id}/reversal', [\App\Http\Controllers\Admin\Ops\FinanceController::class, 'reverse'])->middleware('permission:finance.approve')->name('transactions.reverse');
        });

        // 6. Berita & Pengumuman (CMS dengan SoD)
        Route::prefix('berita')->name('news.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\Ops\NewsController::class, 'index'])->middleware('permission:news.create')->name('index');
            Route::post('/', [\App\Http\Controllers\Admin\Ops\NewsController::class, 'store'])->middleware('permission:news.create')->name('store');
            Route::post('/{id}/review', [\App\Http\Controllers\Admin\Ops\NewsController::class, 'submitReview'])->middleware('permission:news.review')->name('review');
            Route::post('/{id}/terbitkan', [\App\Http\Controllers\Admin\Ops\NewsController::class, 'publish'])->middleware('permission:news.publish')->name('publish');
        });

        // 7. Warta Paroki
        Route::middleware('permission:warta.manage')->prefix('warta')->name('warta.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\Ops\WartaController::class, 'index'])->name('index');
            Route::post('/', [\App\Http\Controllers\Admin\Ops\WartaController::class, 'store'])->name('store');
            Route::post('/{id}/terbitkan', [\App\Http\Controllers\Admin\Ops\WartaController::class, 'publish'])->name('publish');
        });

        // 8. Notifikasi Internal
        Route::prefix('notifikasi')->name('notifications.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\Ops\NotificationController::class, 'index'])->name('index');
            Route::post('/baca-semua', [\App\Http\Controllers\Admin\Ops\NotificationController::class, 'markAllRead'])->name('read_all');
            Route::post('/{id}/baca', [\App\Http\Controllers\Admin\Ops\NotificationController::class, 'markRead'])->name('read');
        });

        // 9. Laporan Operasional
        Route::middleware('permission:report.view')->get('/laporan', [\App\Http\Controllers\Admin\Ops\OperationalReportController::class, 'index'])->name('reports.index');
    });
});

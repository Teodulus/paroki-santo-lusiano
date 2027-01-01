<?php

namespace Tests\Feature;

use App\Models\ChurchLocation;
use App\Models\Lingkungan;
use App\Models\PermissionSet;
use App\Models\Role;
use App\Models\User;
use App\Services\DocumentStorageService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Stage6IntegrationAndSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        Storage::fake('local');
        Storage::fake('public');
    }

    public function test_http_security_headers_are_present_on_responses(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        $this->assertStringContainsString("frame-ancestors 'self'", (string) $response->headers->get('Content-Security-Policy'));
    }

    public function test_public_website_shows_only_published_news_warta_and_mass_schedules(): void
    {
        $editor = $this->makeUser('editor6@example.test', 'umat', 'self');
        $editor->permissionSetAssignments()->create([
            'permission_set_id' => PermissionSet::where('code', 'komsos_editor')->value('id'),
            'scope_type' => 'parish',
            'is_active' => true,
        ]);
        $pastor = $this->makeUser('pastor6@example.test', 'pastor_paroki', 'parish');
        $catId = DB::table('news_categories')->where('code', 'pengumuman')->value('id');

        // F-DB-01: Pastor Paroki dapat membuka daftar berita untuk menyetujuinya
        $this->actingAs($pastor)->get('/dashboard/operasional/berita')->assertOk();

        // Buat draf berita — TIDAK boleh tampil publik
        $this->actingAs($editor)->post('/dashboard/operasional/berita', [
            'news_category_id' => $catId,
            'title' => 'Berita Draf Rahasia',
            'body' => 'Belum terbit.',
        ])->assertRedirect();

        $draft = DB::table('news')->where('title', 'Berita Draf Rahasia')->first();
        $this->get('/berita')->assertOk()->assertDontSee('Berita Draf Rahasia');
        $this->get('/berita/'.$draft->slug)->assertNotFound();

        // Setelah diterbitkan Pastor — tampil di /berita dan /berita/{slug}
        $this->actingAs($pastor)->post("/dashboard/operasional/berita/{$draft->id}/terbitkan")->assertRedirect();
        $this->get('/berita')->assertOk()->assertSee('Berita Draf Rahasia');
        $this->get('/berita/'.$draft->slug)->assertOk()->assertSee('Belum terbit.');

        // Jadwal Misa published tampil publik, draft tidak
        $admin = $this->makeUser('admin6@example.test', 'super_admin', 'system');
        $loc = ChurchLocation::where('code', 'LOC-GU-01')->firstOrFail();
        $typeId = DB::table('mass_types')->where('code', 'mingguan')->value('id');

        $this->actingAs($admin)->post('/dashboard/operasional/jadwal-misa', [
            'church_location_id' => $loc->id,
            'mass_type_id' => $typeId,
            'schedule_date' => '2027-04-04',
            'day_name' => 'Minggu',
            'start_time' => '09:00',
            'end_time' => '10:30',
            'language' => 'id',
        ])->assertRedirect();

        $schedule = DB::table('mass_schedules')->first();
        $this->get('/jadwal-misa')->assertOk()->assertDontSee('09:00–10:30');

        $this->actingAs($pastor)->post("/dashboard/operasional/jadwal-misa/{$schedule->id}/terbitkan")->assertRedirect();
        $this->get('/jadwal-misa')->assertOk()->assertSee('09:00–10:30');

        // Warta PDF published tampil publik
        $sekre = $this->makeUser('sekre6@example.test', 'sekretariat', 'parish');
        $pdf = UploadedFile::fake()->create('warta-6.pdf', 150, 'application/pdf');
        $this->actingAs($sekre)->post('/dashboard/operasional/warta', [
            'issue_number' => 'ED-2027-06',
            'title' => 'Warta Edisi Integrasi',
            'publish_date' => '2027-04-04',
            'file' => $pdf,
        ])->assertRedirect();

        $warta = DB::table('warta_editions')->first();
        $this->get('/warta-paroki')->assertOk()->assertDontSee('Warta Edisi Integrasi');

        $this->actingAs($sekre)->post("/dashboard/operasional/warta/{$warta->id}/terbitkan")->assertRedirect();
        $this->get('/warta-paroki')->assertOk()->assertSee('Warta Edisi Integrasi');
    }

    public function test_document_storage_service_maps_extension_from_validated_mime(): void
    {
        $service = app(DocumentStorageService::class);
        $spoofed = UploadedFile::fake()->create('evil.php', 50, 'application/pdf');

        $stored = $service->storePrivate($spoofed, 'sacraments/test');
        $this->assertStringEndsWith('.pdf', $stored['storage_path']);
        $this->assertStringNotContainsString('.php', $stored['storage_path']);
    }

    public function test_suspended_user_cannot_login(): void
    {
        $user = User::create([
            'name' => 'Akun Suspend',
            'email' => 'suspend@example.test',
            'password' => 'Password123',
            'status' => User::STATUS_SUSPENDED,
            'is_verified' => true,
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'Password123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_master_data_counts_remain_exact_after_stage_6(): void
    {
        $this->assertSame(6, DB::table('stasi')->count());
        $this->assertSame(22, DB::table('wilayah')->count());
        $this->assertSame(86, DB::table('lingkungan')->count());
        $this->assertSame(540, DB::table('appointments')->count());
        $this->assertSame(range(1, 86), Lingkungan::orderBy('number')->pluck('number')->all());
    }

    private function makeUser(string $email, string $roleCode, string $scopeType): User
    {
        $user = User::create([
            'name' => 'User '.$roleCode,
            'email' => $email,
            'password' => 'Password123',
            'status' => User::STATUS_ACTIVE,
            'is_verified' => true,
            'verified_at' => now(),
        ]);

        $role = Role::where('code', $roleCode)->firstOrFail();
        $user->roleAssignments()->create([
            'role_id' => $role->id,
            'scope_type' => $scopeType,
            'is_active' => true,
        ]);

        return $user;
    }
}

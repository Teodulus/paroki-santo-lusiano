<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\AppointmentTerm;
use App\Models\Family;
use App\Models\Lingkungan;
use App\Models\Person;
use App\Models\Position;
use App\Models\Role;
use App\Models\Stasi;
use App\Models\User;
use App\Models\Wilayah;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_super_admin_can_access_all_dashboard_modules(): void
    {
        $admin = $this->makeUser('admin@example.test', 'super_admin', 'system');

        $urls = [
            '/dashboard',
            '/dashboard/wilayah-paroki/hierarki',
            '/dashboard/wilayah-paroki/stasi',
            '/dashboard/wilayah-paroki/wilayah',
            '/dashboard/wilayah-paroki/lingkungan',
            '/dashboard/pengurus',
            '/dashboard/pengurus/duplikat',
            '/dashboard/umat',
            '/dashboard/keluarga',
            '/dashboard/pengguna',
            '/dashboard/audit-log',
            '/dashboard/laporan',
            '/dashboard/pengaturan',
        ];

        foreach ($urls as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_umat_cannot_access_internal_admin_modules(): void
    {
        $umat = $this->makeUser('umat@example.test', 'umat', 'self');

        $this->actingAs($umat)->get('/dashboard')->assertOk();
        $this->actingAs($umat)->get('/dashboard/umat')->assertForbidden();
        $this->actingAs($umat)->get('/dashboard/pengguna')->assertForbidden();
        $this->actingAs($umat)->get('/dashboard/audit-log')->assertForbidden();
        $this->actingAs($umat)->get('/dashboard/wilayah-paroki/stasi')->assertForbidden();
    }

    public function test_dkp_dashboard_shows_honest_notice_without_fake_numbers(): void
    {
        $dkp = $this->makeUser('dkp@example.test', 'bendahara_dkp', 'finance');

        $this->actingAs($dkp)->get('/dashboard')
            ->assertOk()
            ->assertSee('MODUL KEUANGAN DKP (TAHAP 5)');
    }

    public function test_cross_wilayah_and_cross_stasi_and_cross_lingkungan_are_blocked(): void
    {
        $stasi1 = Stasi::where('code', 'STASI-01')->firstOrFail();
        $stasi2 = Stasi::where('code', 'STASI-02')->firstOrFail();
        $wil1 = Wilayah::where('code', 'WIL-01')->firstOrFail();
        $wil2 = Wilayah::where('code', 'WIL-02')->firstOrFail();
        $ling1 = Lingkungan::where('number', 1)->firstOrFail(); // in WIL-01
        $ling6 = Lingkungan::where('number', 6)->firstOrFail(); // in WIL-02

        $koordStasi = $this->makeUser('stasi1@example.test', 'koordinator_stasi', 'stasi', $stasi1->id);
        $this->actingAs($koordStasi)->get(route('admin.territory.stasi.show', $stasi1))->assertOk();
        $this->actingAs($koordStasi)->get(route('admin.territory.stasi.show', $stasi2))->assertForbidden();

        $ketuaWil = $this->makeUser('wil1@example.test', 'ketua_wilayah', 'wilayah', $wil1->id);
        $this->actingAs($ketuaWil)->get(route('admin.territory.wilayah.show', $wil1))->assertOk();
        $this->actingAs($ketuaWil)->get(route('admin.territory.wilayah.show', $wil2))->assertForbidden();
        // Hierarki otomatis mengizinkan lingkungan di bawah wilayah sendiri
        $this->actingAs($ketuaWil)->get(route('admin.territory.lingkungan.show', $ling1))->assertOk();
        $this->actingAs($ketuaWil)->get(route('admin.territory.lingkungan.show', $ling6))->assertForbidden();

        $ketuaLing = $this->makeUser('ling1@example.test', 'ketua_lingkungan', 'lingkungan', $ling1->id);
        $this->actingAs($ketuaLing)->get(route('admin.territory.lingkungan.show', $ling1))->assertOk();
        $this->actingAs($ketuaLing)->get(route('admin.territory.lingkungan.show', $ling6))->assertForbidden();
    }

    public function test_sekretariat_can_crud_people_and_families_and_log_audit(): void
    {
        $sekre = $this->makeUser('sekre@example.test', 'sekretariat', 'parish');
        $ling1 = Lingkungan::where('number', 1)->firstOrFail();
        $ling2 = Lingkungan::where('number', 2)->firstOrFail();

        // Create person
        $this->actingAs($sekre)->post('/dashboard/umat', [
            'full_name' => 'Test Umat Baru',
            'gender' => 'L',
            'birth_place' => 'Jakarta',
            'lingkungan_id' => $ling1->id,
        ])->assertRedirect();

        $person = Person::where('full_name', 'Test Umat Baru')->firstOrFail();
        $this->assertDatabaseHas('audit_logs', ['action' => 'person.created', 'entity_id' => $person->id]);

        // Update person
        $this->actingAs($sekre)->put("/dashboard/umat/{$person->id}", [
            'full_name' => 'Test Umat Diperbarui',
            'membership_status' => 'active',
        ])->assertRedirect();
        $this->assertSame('Test Umat Diperbarui', $person->fresh()->full_name);

        // Create family, add member, move lingkungan
        $this->actingAs($sekre)->post('/dashboard/keluarga', [
            'lingkungan_id' => $ling1->id,
            'current_address' => 'Jl. Contoh No. 1',
        ])->assertRedirect();

        $family = Family::latest('created_at')->firstOrFail();
        $this->actingAs($sekre)->post("/dashboard/keluarga/{$family->id}/anggota", [
            'person_id' => $person->id,
            'relation_type' => 'head',
        ])->assertRedirect();
        $this->assertCount(1, $family->fresh()->members);

        $this->actingAs($sekre)->post("/dashboard/keluarga/{$family->id}/pindah", [
            'lingkungan_id' => $ling2->id,
            'current_address' => 'Jl. Baru No. 2',
        ])->assertRedirect();
        $this->assertSame($ling2->id, $family->fresh()->lingkungan_id);

        // Deactivate person (history preserved)
        $this->actingAs($sekre)->post("/dashboard/umat/{$person->id}/nonaktifkan")->assertRedirect();
        $this->assertFalse($person->fresh()->is_active);
    }

    public function test_super_admin_can_verify_user_and_assign_role_and_end_appointment(): void
    {
        $admin = $this->makeUser('super@example.test', 'super_admin', 'system');
        $pending = User::create([
            'name' => 'Calon Umat',
            'email' => 'calon@example.test',
            'password' => 'Password123',
            'status' => User::STATUS_PENDING,
            'is_verified' => false,
        ]);

        $this->actingAs($admin)->post("/dashboard/pengguna/{$pending->id}/status", [
            'status' => 'active',
            'is_verified' => true,
            'reason' => 'Verifikasi dokumen selesai.',
        ])->assertRedirect();

        $this->assertTrue($pending->fresh()->isActiveAndVerified());

        $umatRole = Role::where('code', 'umat')->firstOrFail();
        $this->actingAs($admin)->post("/dashboard/pengguna/{$pending->id}/role", [
            'role_id' => $umatRole->id,
            'scope_type' => 'self',
        ])->assertRedirect();
        $this->assertTrue($pending->fresh()->hasRole('umat'));

        // End appointment without deleting history
        $appointment = Appointment::where('status', 'active')->firstOrFail();
        $this->actingAs($admin)->post("/dashboard/pengurus/{$appointment->id}/akhiri")->assertRedirect();
        $this->assertSame('ended', $appointment->fresh()->status);
        $this->assertDatabaseHas('audit_logs', ['action' => 'appointment.ended', 'entity_id' => $appointment->id]);
    }

    private function makeUser(string $email, string $roleCode, string $scopeType, ?string $scopeId = null): User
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
            'scope_id' => $scopeId,
            'is_active' => true,
        ]);

        return $user;
    }
}

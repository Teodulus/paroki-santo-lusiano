<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Permission;
use App\Models\PermissionSet;
use App\Models\Role;
use App\Models\User;
use App\Services\PostgresRlsContextService;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use LogicException;
use Tests\TestCase;

class AuthAndRbacFoundationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RbacSeeder::class);
    }

    public function test_public_home_displays_baseline_and_unverified_placeholder(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Paroki Santo Lusiano');
        $response->assertSee('DATA MENUNGGU KONFIRMASI');
        $response->assertSee('Direktori Wilayah Paroki');
        $response->assertSee('Jadwal Misa');
    }

    public function test_guest_cannot_access_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_registration_creates_unverified_pending_user_and_logs_audit(): void
    {
        $response = $this->post('/register', [
            'name' => 'Umat Baru Test',
            'email' => 'umatbaru@example.test',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ]);

        $response->assertRedirect('/login');

        $user = User::where('email', 'umatbaru@example.test')->firstOrFail();
        $this->assertSame(User::STATUS_PENDING, $user->status);
        $this->assertFalse($user->is_verified);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'auth.register.pending',
            'actor_id' => $user->id,
            'result' => 'success',
        ]);

        // Akun belum terverifikasi ditolak saat login
        $loginResponse = $this->post('/login', [
            'email' => 'umatbaru@example.test',
            'password' => 'Password123',
        ]);
        $loginResponse->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_verified_user_can_login_access_dashboard_and_logout(): void
    {
        $user = $this->createVerifiedUserWithRole('umat@example.test', 'umat', 'self');

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'Password123',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);
        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Dashboard Paroki Santo Lusiano')
            ->assertSee('Umat');

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'auth.login.succeeded',
            'actor_id' => $user->id,
        ]);

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'auth.logout',
            'actor_id' => $user->id,
        ]);
    }

    public function test_failed_login_is_audited_without_leaking_password(): void
    {
        $this->createVerifiedUserWithRole('user@example.test', 'umat', 'self');

        $this->post('/login', [
            'email' => 'user@example.test',
            'password' => 'SalahTotal99',
        ])->assertSessionHasErrors('email');

        $log = AuditLog::where('action', 'auth.login.failed')->latest('created_at')->first();
        $this->assertNotNull($log);
        $this->assertSame('failed', $log->result);
        $this->assertArrayNotHasKey('password', $log->metadata ?? []);
    }

    public function test_ten_core_roles_and_two_permission_sets_are_seeded(): void
    {
        $this->assertSame(10, Role::count());
        $this->assertSame(2, PermissionSet::count());
        $this->assertDatabaseHas('permission_sets', ['code' => 'komsos_editor']);
        $this->assertDatabaseHas('permission_sets', ['code' => 'liturgy_coordinator']);
    }

    public function test_komsos_editor_permission_set_enforces_separation_of_duties(): void
    {
        $user = $this->createVerifiedUserWithRole('editor@example.test', 'umat', 'self');
        $komsosSet = PermissionSet::where('code', 'komsos_editor')->firstOrFail();

        $user->permissionSetAssignments()->create([
            'permission_set_id' => $komsosSet->id,
            'scope_type' => 'parish',
            'is_active' => true,
        ]);

        $this->assertTrue($user->hasPermission('content.create'));
        $this->assertTrue($user->hasPermission('content.submit_review'));
        $this->assertFalse($user->hasPermission('content.approve'));
        $this->assertFalse($user->hasPermission('content.publish'));
        $this->assertFalse($user->hasPermission('finance.view'));
    }

    public function test_liturgy_coordinator_and_lingkungan_scope_are_isolated(): void
    {
        $ketua = $this->createVerifiedUserWithRole('ketua@example.test', 'ketua_lingkungan', 'lingkungan', 'LING-01');
        $liturgySet = PermissionSet::where('code', 'liturgy_coordinator')->firstOrFail();

        $ketua->permissionSetAssignments()->create([
            'permission_set_id' => $liturgySet->id,
            'scope_type' => 'stasi',
            'scope_id' => 'STASI-01',
            'is_active' => true,
        ]);

        // Boleh di lingkup sendiri
        $this->assertTrue($ketua->hasPermission('parishioners.view', 'lingkungan', 'LING-01'));
        $this->assertFalse($ketua->hasPermission('parishioners.view', 'lingkungan', 'LING-02'));

        // Permission set liturgi hanya di stasi yang ditugaskan
        $this->assertTrue($ketua->hasPermission('mass_schedule.manage', 'stasi', 'STASI-01'));
        $this->assertFalse($ketua->hasPermission('mass_schedule.manage', 'stasi', 'STASI-02'));
    }

    public function test_explicit_deny_override_always_wins(): void
    {
        $user = $this->createVerifiedUserWithRole('sekre@example.test', 'sekretariat', 'parish');
        $perm = Permission::where('code', 'sacrament.archive.view')->firstOrFail();

        $this->assertTrue($user->hasPermission('sacrament.archive.view'));

        $user->permissionOverrides()->create([
            'permission_id' => $perm->id,
            'effect' => 'deny',
            'is_active' => true,
            'reason' => 'Uji penolakan eksplisit.',
        ]);

        $this->assertFalse($user->hasPermission('sacrament.archive.view'));
    }

    public function test_audit_log_is_immutable_append_only(): void
    {
        $log = AuditLog::create([
            'action' => 'test.immutable',
            'result' => 'success',
            'created_at' => now(),
        ]);

        $this->expectException(LogicException::class);
        $log->update(['result' => 'tampered']);
    }

    public function test_rls_context_service_executes_callback_safely(): void
    {
        $service = app(PostgresRlsContextService::class);
        $result = $service->withPublicContext(fn () => 'ok');
        $this->assertSame('ok', $result);
    }

    private function createVerifiedUserWithRole(string $email, string $roleCode, string $scopeType, ?string $scopeId = null): User
    {
        $user = User::create([
            'name' => 'Pengguna '.$roleCode,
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

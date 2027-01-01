<?php

namespace Tests\Feature;

use App\Models\ChurchLocation;
use App\Models\PermissionSet;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OperationalModulesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        Storage::fake('local');
        Storage::fake('public');
    }

    public function test_sacrament_workflow_private_document_and_idor_protection(): void
    {
        $umat1 = $this->makeUser('umat1@example.test', 'umat', 'self');
        $umat2 = $this->makeUser('umat2@example.test', 'umat', 'self');
        $pastor = $this->makeUser('pastor@example.test', 'pastor_paroki', 'parish');
        $typeId = DB::table('sacrament_types')->where('code', 'baptis')->value('id');

        // Umat 1 mengajukan sakramen
        $this->actingAs($umat1)->post('/dashboard/operasional/sakramen', [
            'sacrament_type_id' => $typeId,
            'applicant_name' => 'Keluarga Pemohon 1',
        ])->assertRedirect();

        $app = DB::table('sacrament_applications')->first();
        $this->assertNotNull($app);
        $this->assertSame('submitted', $app->status);

        // Upload dokumen privat
        $file = UploadedFile::fake()->create('syarat.pdf', 100, 'application/pdf');
        $this->actingAs($umat1)->post("/dashboard/operasional/sakramen/{$app->id}/dokumen", [
            'document_type' => 'requirement',
            'file' => $file,
        ])->assertRedirect();

        $doc = DB::table('sacrament_documents')->first();
        $this->assertNotNull($doc);

        // Umat 2 ditolak (IDOR)
        $this->actingAs($umat2)->get("/dashboard/operasional/sakramen/{$app->id}")->assertForbidden();
        $this->actingAs($umat2)->get("/dashboard/operasional/sakramen/dokumen/{$doc->id}/unduh")->assertForbidden();

        // Umat 1 & Pastor diizinkan
        $this->actingAs($umat1)->get("/dashboard/operasional/sakramen/dokumen/{$doc->id}/unduh")->assertOk();
        $this->actingAs($pastor)->post("/dashboard/operasional/sakramen/{$app->id}/status", [
            'status' => 'approved',
            'notes' => 'Disetujui pastoral.',
        ])->assertRedirect();

        $this->assertSame('approved', DB::table('sacrament_applications')->where('id', $app->id)->value('status'));
        $this->assertSame(2, DB::table('sacrament_application_status_history')->where('sacrament_application_id', $app->id)->count());
    }

    public function test_mass_schedule_conflict_detection_blocks_location_and_priest_overlap(): void
    {
        $admin = $this->makeUser('admin@example.test', 'super_admin', 'system');
        $loc1 = ChurchLocation::where('code', 'LOC-GU-01')->firstOrFail();
        $loc2 = ChurchLocation::where('code', 'LOC-ST-01')->firstOrFail();
        $typeId = DB::table('mass_types')->where('code', 'mingguan')->value('id');

        $this->actingAs($admin)->post('/dashboard/operasional/jadwal-misa', [
            'church_location_id' => $loc1->id,
            'mass_type_id' => $typeId,
            'schedule_date' => '2027-02-07',
            'day_name' => 'Minggu',
            'start_time' => '08:00',
            'end_time' => '09:30',
            'language' => 'id',
            'celebrant_name' => 'Rm. Test A',
        ])->assertRedirect();

        // Bentrok lokasi + waktu
        $this->actingAs($admin)->post('/dashboard/operasional/jadwal-misa', [
            'church_location_id' => $loc1->id,
            'mass_type_id' => $typeId,
            'schedule_date' => '2027-02-07',
            'day_name' => 'Minggu',
            'start_time' => '08:30',
            'end_time' => '10:00',
            'language' => 'id',
        ])->assertSessionHasErrors('start_time');

        // Bentrok imam di lokasi berbeda pada jam yang sama
        $this->actingAs($admin)->post('/dashboard/operasional/jadwal-misa', [
            'church_location_id' => $loc2->id,
            'mass_type_id' => $typeId,
            'schedule_date' => '2027-02-07',
            'day_name' => 'Minggu',
            'start_time' => '08:30',
            'end_time' => '10:00',
            'language' => 'id',
            'celebrant_name' => 'Rm. Test A',
        ])->assertSessionHasErrors('celebrant_name');
    }

    public function test_activity_registration_quota_duplicate_and_checkin(): void
    {
        $sekre = $this->makeUser('sekre@example.test', 'sekretariat', 'parish');
        $catId = DB::table('activity_categories')->where('code', 'omk')->value('id');

        $this->actingAs($sekre)->post('/dashboard/operasional/kegiatan', [
            'activity_category_id' => $catId,
            'title' => 'Retret OMK',
            'starts_at' => '2027-03-01 09:00:00',
            'quota' => 1,
        ])->assertRedirect();

        $activity = DB::table('activities')->first();

        $this->actingAs($sekre)->post("/dashboard/operasional/kegiatan/{$activity->id}/daftar", [
            'participant_name' => 'Peserta 1',
            'contact_email' => 'p1@example.test',
        ])->assertRedirect();

        // Kuota penuh
        $this->actingAs($sekre)->post("/dashboard/operasional/kegiatan/{$activity->id}/daftar", [
            'participant_name' => 'Peserta 2',
            'contact_email' => 'p2@example.test',
        ])->assertSessionHasErrors('participant_name');

        $reg = DB::table('activity_registrations')->first();
        $this->actingAs($sekre)->post("/dashboard/operasional/kegiatan/presensi/{$reg->id}")->assertRedirect();
        $this->assertDatabaseHas('activity_attendances', ['activity_registration_id' => $reg->id, 'attendance_status' => 'present']);
    }

    public function test_organization_member_addition(): void
    {
        $admin = $this->makeUser('adminorg@example.test', 'super_admin', 'system');
        $orgId = DB::table('organizations')->where('code', 'omk')->value('id');

        $this->actingAs($admin)->post("/dashboard/operasional/organisasi/{$orgId}/anggota", [
            'member_name' => 'Anggota OMK Test',
        ])->assertRedirect();

        $this->assertDatabaseHas('organization_members', ['organization_id' => $orgId, 'member_name' => 'Anggota OMK Test']);
    }

    public function test_finance_transaction_approval_reversal_and_non_dkp_block(): void
    {
        $dkp = $this->makeUser('dkp@example.test', 'bendahara_dkp', 'finance');
        $pastor = $this->makeUser('pastorfin@example.test', 'pastor_paroki', 'parish');
        $umat = $this->makeUser('umatfin@example.test', 'umat', 'self');

        // Non-DKP diblokir
        $this->actingAs($umat)->get('/dashboard/operasional/keuangan')->assertForbidden();

        // DKP membuat akun, kategori, dan transaksi
        $this->actingAs($dkp)->post('/dashboard/operasional/keuangan/akun', ['code' => 'KAS-01', 'name' => 'Kas Utama', 'account_type' => 'cash'])->assertRedirect();
        $this->actingAs($dkp)->post('/dashboard/operasional/keuangan/kategori', ['code' => 'INC-01', 'name' => 'Kolekte Uji', 'flow_type' => 'income'])->assertRedirect();

        $accId = DB::table('financial_accounts')->value('id');
        $catId = DB::table('transaction_categories')->value('id');

        $this->actingAs($dkp)->post('/dashboard/operasional/keuangan/transaksi', [
            'financial_account_id' => $accId,
            'transaction_category_id' => $catId,
            'flow_type' => 'income',
            'amount' => 500000,
            'transaction_date' => '2027-01-10',
            'description' => 'Uji transaksi (bukan data resmi).',
        ])->assertRedirect();

        $tx = DB::table('financial_transactions')->first();
        $this->assertSame('submitted', $tx->status);

        // Pastor menyetujui & memposting
        $this->actingAs($pastor)->post("/dashboard/operasional/keuangan/transaksi/{$tx->id}/setujui")->assertRedirect();
        $this->assertSame('posted', DB::table('financial_transactions')->where('id', $tx->id)->value('status'));

        // Reversal menciptakan entri pembalik baru (histori lama tidak dihapus)
        $this->actingAs($pastor)->post("/dashboard/operasional/keuangan/transaksi/{$tx->id}/reversal", [
            'reversal_reason' => 'Koreksi input nominal.',
        ])->assertRedirect();

        $this->assertSame('reversed', DB::table('financial_transactions')->where('id', $tx->id)->value('status'));
        $this->assertSame(2, DB::table('financial_transactions')->count());
        $this->assertDatabaseHas('financial_transactions', ['reversed_transaction_id' => $tx->id, 'flow_type' => 'expense', 'amount' => 500000]);
    }

    public function test_komsos_sod_news_publish_and_warta_pdf_and_notifications(): void
    {
        $editor = $this->makeUser('editor@example.test', 'umat', 'self');
        $komsosSet = PermissionSet::where('code', 'komsos_editor')->firstOrFail();
        $editor->permissionSetAssignments()->create(['permission_set_id' => $komsosSet->id, 'scope_type' => 'parish', 'is_active' => true]);

        $pastor = $this->makeUser('pastorcms@example.test', 'pastor_paroki', 'parish');
        $catId = DB::table('news_categories')->where('code', 'pengumuman')->value('id');

        $this->actingAs($editor)->post('/dashboard/operasional/berita', [
            'news_category_id' => $catId,
            'title' => 'Pengumuman Uji',
            'body' => 'Isi pengumuman uji.',
        ])->assertRedirect();

        $news = DB::table('news')->first();

        // Komsos TIDAK boleh menerbitkan sendiri (SoD BR-017)
        $this->actingAs($editor)->post("/dashboard/operasional/berita/{$news->id}/terbitkan")->assertForbidden();

        // Pastor menerbitkan
        $this->actingAs($pastor)->post("/dashboard/operasional/berita/{$news->id}/terbitkan")->assertRedirect();
        $this->assertSame('published', DB::table('news')->where('id', $news->id)->value('status'));

        // Warta PDF upload & publish
        $sekre = $this->makeUser('sekrewarta@example.test', 'sekretariat', 'parish');
        $pdf = UploadedFile::fake()->create('warta-01.pdf', 200, 'application/pdf');
        $this->actingAs($sekre)->post('/dashboard/operasional/warta', [
            'issue_number' => 'ED-2027-01',
            'title' => 'Warta Edisi Uji',
            'publish_date' => '2027-01-10',
            'file' => $pdf,
        ])->assertRedirect();

        $warta = DB::table('warta_editions')->first();
        $this->actingAs($sekre)->post("/dashboard/operasional/warta/{$warta->id}/terbitkan")->assertRedirect();
        $this->assertSame('published', DB::table('warta_editions')->where('id', $warta->id)->value('status'));

        // Notifikasi & Laporan Operasional
        $this->actingAs($pastor)->get('/dashboard/operasional/notifikasi')->assertOk();
        $this->actingAs($pastor)->post('/dashboard/operasional/notifikasi/baca-semua')->assertRedirect();
        $this->actingAs($pastor)->get('/dashboard/operasional/laporan')->assertOk();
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

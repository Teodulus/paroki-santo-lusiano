<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\PermissionSet;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Seeder referensi non-fiktif untuk Tahap 5.
 * TIDAK mengarang jadwal Misa, nama imam, syarat sakramen, berita, atau transaksi keuangan.
 */
class OperationalReferenceSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            // 1. Permission tambahan Tahap 5
            $newPerms = [
                ['code' => 'sacrament.view', 'name' => 'Lihat Pengajuan Sakramen', 'module' => 'sacrament', 'is_sensitive' => true],
                ['code' => 'sacrament.create', 'name' => 'Ajukan Sakramen', 'module' => 'sacrament', 'is_sensitive' => true],
                ['code' => 'sacrament.review', 'name' => 'Verifikasi Sakramen', 'module' => 'sacrament', 'is_sensitive' => true],
                ['code' => 'sacrament.manage_documents', 'name' => 'Kelola Dokumen Sakramen', 'module' => 'sacrament', 'is_sensitive' => true],
                ['code' => 'mass_schedule.verify', 'name' => 'Sahkan Jadwal Misa', 'module' => 'liturgy', 'is_sensitive' => true],
                ['code' => 'activity.publish', 'name' => 'Publikasikan Kegiatan', 'module' => 'activities', 'is_sensitive' => false],
                ['code' => 'organization.members.view', 'name' => 'Lihat Anggota Organisasi', 'module' => 'activities', 'is_sensitive' => true],
                ['code' => 'finance.create', 'name' => 'Catat Transaksi Keuangan', 'module' => 'finance', 'is_sensitive' => true],
                ['code' => 'finance.approve', 'name' => 'Setujui & Reversal Transaksi', 'module' => 'finance', 'is_sensitive' => true],
                ['code' => 'finance.export', 'name' => 'Ekspor Laporan Keuangan', 'module' => 'finance', 'is_sensitive' => true],
                ['code' => 'news.create', 'name' => 'Buat Draf Berita', 'module' => 'cms', 'is_sensitive' => false],
                ['code' => 'news.review', 'name' => 'Ajukan Review Berita', 'module' => 'cms', 'is_sensitive' => false],
                ['code' => 'news.publish', 'name' => 'Setujui & Terbitkan Berita', 'module' => 'cms', 'is_sensitive' => true],
                ['code' => 'notification.manage', 'name' => 'Kelola Notifikasi Internal', 'module' => 'notifications', 'is_sensitive' => false],
                ['code' => 'report.view', 'name' => 'Lihat Laporan Operasional', 'module' => 'reports', 'is_sensitive' => false],
            ];

            $permIds = [];
            foreach ($newPerms as $p) {
                $permIds[$p['code']] = Permission::updateOrCreate(['code' => $p['code']], $p)->id;
            }

            // Kaitkan ke role inti (Separation of Duties tetap terjaga)
            $roleMap = [
                'super_admin' => array_keys($permIds),
                'pastor_paroki' => ['sacrament.view', 'sacrament.review', 'mass_schedule.verify', 'activity.publish', 'finance.view', 'finance.approve', 'news.publish', 'report.view'],
                'sekretariat' => ['sacrament.view', 'sacrament.create', 'sacrament.review', 'sacrament.manage_documents', 'activity.manage', 'activity.publish', 'organization.members.view', 'notification.manage', 'report.view'],
                'bendahara_dkp' => ['finance.create', 'finance.export', 'report.view'],
                'pengurus_kategorial' => ['organization.members.view', 'report.view'],
                'umat' => ['sacrament.create'],
            ];

            foreach ($roleMap as $roleCode => $codes) {
                $role = Role::where('code', $roleCode)->first();
                if (! $role) {
                    continue;
                }
                $ids = [];
                foreach ($codes as $code) {
                    $pId = $permIds[$code] ?? Permission::where('code', $code)->value('id');
                    if ($pId) {
                        $ids[] = $pId;
                    }
                }
                $role->permissions()->syncWithoutDetaching($ids);
            }

            // Komsos/Editor: hanya news.create & news.review (TANPA news.publish!)
            $komsos = PermissionSet::where('code', 'komsos_editor')->first();
            if ($komsos) {
                $komsos->permissions()->syncWithoutDetaching([
                    $permIds['news.create'],
                    $permIds['news.review'],
                ]);
            }

            // 2. Jenis Sakramen (7)
            $sacraments = [
                ['baptis', 'Baptis'],
                ['komuni-pertama', 'Komuni Pertama'],
                ['krisma', 'Krisma'],
                ['katekumen', 'Katekumen'],
                ['perkawinan', 'Perkawinan'],
                ['pengurapan-orang-sakit', 'Pengurapan Orang Sakit'],
                ['umat-pindahan', 'Pelayanan Umat Pindahan'],
            ];
            foreach ($sacraments as [$code, $name]) {
                DB::table('sacrament_types')->updateOrInsert(
                    ['code' => $code],
                    ['id' => DB::table('sacrament_types')->where('code', $code)->value('id') ?? (string) Str::uuid(), 'name' => $name, 'description' => 'DATA MENUNGGU KONFIRMASI untuk persyaratan resmi.', 'verification_status' => 'pending_confirmation', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]
                );
            }

            // 3. Jenis Misa
            foreach ([['harian', 'Misa Harian'], ['mingguan', 'Misa Mingguan'], ['hari-raya', 'Misa Hari Raya'], ['english-mass', 'English Mass'], ['khusus', 'Misa Khusus']] as [$code, $name]) {
                DB::table('mass_types')->updateOrInsert(
                    ['code' => $code],
                    ['id' => DB::table('mass_types')->where('code', $code)->value('id') ?? (string) Str::uuid(), 'name' => $name, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]
                );
            }

            // 4. Kategori Kegiatan
            foreach ([['liturgi', 'Liturgi'], ['pastoral', 'Pastoral'], ['sosial-pse', 'Sosial / PSE'], ['pendidikan-iman', 'Pendidikan Iman'], ['omk', 'OMK'], ['bia-bir', 'BIA / BIR'], ['kategorial', 'Kategorial'], ['hari-raya', 'Hari Raya'], ['khusus', 'Kegiatan Khusus']] as [$code, $name]) {
                DB::table('activity_categories')->updateOrInsert(
                    ['code' => $code],
                    ['id' => DB::table('activity_categories')->where('code', $code)->value('id') ?? (string) Str::uuid(), 'name' => $name, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]
                );
            }

            // 5. Organisasi Kategorial (8)
            foreach ([['omk', 'OMK', 'Orang Muda Katolik'], ['bia-bir', 'BIA/BIR', 'Bina Iman Anak & Remaja'], ['wkri', 'WKRI', 'Wanita Katolik Republik Indonesia'], ['legio-maria', 'Legio Maria', 'Legio Maria'], ['pdkk', 'PDKK', 'Persekutuan Doa Karismatik Katolik'], ['kks', 'KKS', 'Kerasulan Kitab Suci'], ['adiyuswa', 'Paguyuban Adiyuswa', 'Komunitas Lanjut Usia Paroki'], ['lainnya', 'Kelompok Lainnya', 'Lektor, Pemazmur, Koor, Misdinar, Prodiakon, PSE & HAAK']] as [$code, $name, $full]) {
                DB::table('organizations')->updateOrInsert(
                    ['code' => $code],
                    ['id' => DB::table('organizations')->where('code', $code)->value('id') ?? (string) Str::uuid(), 'name' => $name, 'full_name' => $full, 'verification_status' => 'pending_confirmation', 'is_public' => true, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]
                );
            }

            // 6. Kategori Berita
            foreach ([['berita-paroki', 'Berita Paroki'], ['pengumuman', 'Pengumuman'], ['pastoral', 'Pastoral'], ['sosial', 'Sosial & HAAK']] as [$code, $name]) {
                DB::table('news_categories')->updateOrInsert(
                    ['code' => $code],
                    ['id' => DB::table('news_categories')->where('code', $code)->value('id') ?? (string) Str::uuid(), 'name' => $name, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]
                );
            }
        });
    }
}

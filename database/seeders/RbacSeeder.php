<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\PermissionSet;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RbacSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Daftar permission fondasi (sesuai SRS v1.0 & prinsip least privilege)
        $permissions = [
            // Sistem & Akun
            ['code' => 'system.settings.manage', 'name' => 'Kelola Pengaturan Sistem', 'module' => 'system', 'is_sensitive' => true],
            ['code' => 'users.manage', 'name' => 'Kelola Akun & Verifikasi Pengguna', 'module' => 'auth', 'is_sensitive' => true],
            ['code' => 'roles.assign', 'name' => 'Tetapkan Role & Permission Set', 'module' => 'auth', 'is_sensitive' => true],
            ['code' => 'audit.view', 'name' => 'Lihat Audit Log', 'module' => 'audit', 'is_sensitive' => true],

            // Dashboard & Profil
            ['code' => 'dashboard.access', 'name' => 'Akses Dashboard Internal', 'module' => 'dashboard', 'is_sensitive' => false],
            ['code' => 'profile.self.manage', 'name' => 'Kelola Profil Pribadi', 'module' => 'profile', 'is_sensitive' => false],

            // Teritorial & Umat
            ['code' => 'territorial.view', 'name' => 'Lihat Data Stasi/Wilayah/Lingkungan', 'module' => 'territorial', 'is_sensitive' => false],
            ['code' => 'territorial.manage', 'name' => 'Kelola Data Stasi/Wilayah/Lingkungan', 'module' => 'territorial', 'is_sensitive' => true],
            ['code' => 'parishioners.view', 'name' => 'Lihat Data Umat & Keluarga', 'module' => 'parishioners', 'is_sensitive' => true],
            ['code' => 'parishioners.manage', 'name' => 'Kelola Data Umat & Keluarga', 'module' => 'parishioners', 'is_sensitive' => true],

            // Konten & Komsos (Separation of Duties: create/submit terpisah dari approve/publish)
            ['code' => 'content.view_draft', 'name' => 'Lihat Draf Konten & Warta', 'module' => 'cms', 'is_sensitive' => false],
            ['code' => 'content.create', 'name' => 'Buat Draf Konten & Pengumuman', 'module' => 'cms', 'is_sensitive' => false],
            ['code' => 'content.edit', 'name' => 'Ubah Draf Konten & Pengumuman', 'module' => 'cms', 'is_sensitive' => false],
            ['code' => 'content.submit_review', 'name' => 'Ajukan Konten untuk Persetujuan', 'module' => 'cms', 'is_sensitive' => false],
            ['code' => 'content.approve', 'name' => 'Setujui Konten Publik', 'module' => 'cms', 'is_sensitive' => true],
            ['code' => 'content.publish', 'name' => 'Terbitkan Konten Publik', 'module' => 'cms', 'is_sensitive' => true],
            ['code' => 'warta.manage', 'name' => 'Kelola Edisi Warta Paroki', 'module' => 'cms', 'is_sensitive' => false],
            ['code' => 'media.upload', 'name' => 'Unggah Galeri & Media', 'module' => 'cms', 'is_sensitive' => false],
            ['code' => 'banner.manage', 'name' => 'Kelola Banner Dinamis', 'module' => 'cms', 'is_sensitive' => false],

            // Liturgi & Jadwal Misa
            ['code' => 'mass_schedule.manage', 'name' => 'Kelola Jadwal Misa', 'module' => 'liturgy', 'is_sensitive' => false],
            ['code' => 'mass_schedule.cancel_with_reason', 'name' => 'Ubah/Batalkan Jadwal Misa Beralasan', 'module' => 'liturgy', 'is_sensitive' => true],
            ['code' => 'priest_rotation.manage', 'name' => 'Kelola Rotasi Imam', 'module' => 'liturgy', 'is_sensitive' => false],
            ['code' => 'liturgy_officer.manage', 'name' => 'Kelola Jadwal Petugas Liturgi', 'module' => 'liturgy', 'is_sensitive' => false],
            ['code' => 'liturgy_cycle.configure', 'name' => 'Atur Siklus Rotasi 5/6 Pekan', 'module' => 'liturgy', 'is_sensitive' => false],

            // Sakramen & Pastoral
            ['code' => 'sacrament.apply_self', 'name' => 'Ajukan Sakramen Pribadi/Keluarga', 'module' => 'sacrament', 'is_sensitive' => true],
            ['code' => 'sacrament.verify', 'name' => 'Verifikasi Permohonan Sakramen', 'module' => 'sacrament', 'is_sensitive' => true],
            ['code' => 'sacrament.approve', 'name' => 'Setujui Permohonan Sakramen', 'module' => 'sacrament', 'is_sensitive' => true],
            ['code' => 'sacrament.archive.view', 'name' => 'Akses Arsip Sakramen', 'module' => 'sacrament', 'is_sensitive' => true],
            ['code' => 'documents.private.view', 'name' => 'Akses Dokumen Privat (Signed URL)', 'module' => 'documents', 'is_sensitive' => true],

            // Organisasi & Kegiatan
            ['code' => 'organization.manage', 'name' => 'Kelola Organisasi Kategorial', 'module' => 'activities', 'is_sensitive' => false],
            ['code' => 'activity.manage', 'name' => 'Kelola Kegiatan & Kehadiran', 'module' => 'activities', 'is_sensitive' => false],

            // Keuangan DKP
            ['code' => 'finance.view', 'name' => 'Lihat Data Keuangan Internal', 'module' => 'finance', 'is_sensitive' => true],
            ['code' => 'finance.manage', 'name' => 'Kelola Transaksi & Anggaran', 'module' => 'finance', 'is_sensitive' => true],
            ['code' => 'finance.publish', 'name' => 'Setujui Publikasi Laporan/QRIS', 'module' => 'finance', 'is_sensitive' => true],

            // Publik
            ['code' => 'public.view', 'name' => 'Lihat Website Publik', 'module' => 'public', 'is_sensitive' => false],
        ];

        $permModels = [];
        foreach ($permissions as $perm) {
            $permModels[$perm['code']] = Permission::updateOrCreate(
                ['code' => $perm['code']],
                $perm
            );
        }

        // 2. Sepuluh (10) Role Inti
        $roles = [
            'super_admin' => [
                'name' => 'Super Admin',
                'default_scope_type' => 'system',
                'description' => 'Administrasi teknis tertinggi; seluruh tindakan tercatat di audit log.',
                'permissions' => array_keys($permModels),
            ],
            'pastor_paroki' => [
                'name' => 'Pastor Paroki',
                'default_scope_type' => 'parish',
                'description' => 'Pimpinan pastoral dengan hak persetujuan strategis, sakramen, dan konten.',
                'permissions' => [
                    'public.view', 'dashboard.access', 'profile.self.manage',
                    'territorial.view', 'parishioners.view',
                    'content.view_draft', 'content.approve', 'content.publish',
                    'sacrament.verify', 'sacrament.approve', 'sacrament.archive.view', 'documents.private.view',
                    'finance.view', 'finance.publish', 'audit.view',
                ],
            ],
            'sekretariat' => [
                'name' => 'Sekretariat',
                'default_scope_type' => 'parish',
                'description' => 'Pengelola administrasi umat, keluarga, sakramen, dokumen, arsip, dan surat.',
                'permissions' => [
                    'public.view', 'dashboard.access', 'profile.self.manage',
                    'territorial.view', 'territorial.manage',
                    'parishioners.view', 'parishioners.manage',
                    'sacrament.verify', 'sacrament.archive.view', 'documents.private.view',
                    'content.view_draft', 'warta.manage',
                ],
            ],
            'bendahara_dkp' => [
                'name' => 'Bendahara / DKP',
                'default_scope_type' => 'finance',
                'description' => 'Pengelola keuangan, anggaran, transaksi internal, dan pengajuan laporan publik.',
                'permissions' => [
                    'public.view', 'dashboard.access', 'profile.self.manage',
                    'finance.view', 'finance.manage',
                ],
            ],
            'koordinator_stasi' => [
                'name' => 'Koordinator Stasi',
                'default_scope_type' => 'stasi',
                'description' => 'Pengelola data dan koordinasi terbatas pada stasi yang ditugaskan.',
                'permissions' => [
                    'public.view', 'dashboard.access', 'profile.self.manage',
                    'territorial.view', 'parishioners.view', 'activity.manage',
                ],
            ],
            'ketua_wilayah' => [
                'name' => 'Ketua Wilayah',
                'default_scope_type' => 'wilayah',
                'description' => 'Pengelola data terbatas pada wilayah dan lingkungan di bawahnya.',
                'permissions' => [
                    'public.view', 'dashboard.access', 'profile.self.manage',
                    'territorial.view', 'parishioners.view', 'activity.manage',
                ],
            ],
            'ketua_lingkungan' => [
                'name' => 'Ketua Lingkungan',
                'default_scope_type' => 'lingkungan',
                'description' => 'Pengelola data terbatas pada lingkungan yang ditugaskan.',
                'permissions' => [
                    'public.view', 'dashboard.access', 'profile.self.manage',
                    'territorial.view', 'parishioners.view', 'activity.manage',
                ],
            ],
            'pengurus_kategorial' => [
                'name' => 'Pengurus Kategorial',
                'default_scope_type' => 'organization',
                'description' => 'Pengelola kegiatan dan keanggotaan organisasi kategorial yang ditugaskan.',
                'permissions' => [
                    'public.view', 'dashboard.access', 'profile.self.manage',
                    'organization.manage', 'activity.manage',
                ],
            ],
            'umat' => [
                'name' => 'Umat',
                'default_scope_type' => 'self',
                'description' => 'Umat terverifikasi yang dapat mengelola profil pribadi/keluarga dan mengajukan sakramen.',
                'permissions' => [
                    'public.view', 'dashboard.access', 'profile.self.manage',
                    'sacrament.apply_self',
                ],
            ],
            'pengunjung_publik' => [
                'name' => 'Pengunjung Publik',
                'default_scope_type' => 'public',
                'description' => 'Akses baca untuk konten publik yang telah diverifikasi dan dipublikasikan.',
                'permissions' => [
                    'public.view',
                ],
            ],
        ];

        foreach ($roles as $code => $data) {
            $role = Role::updateOrCreate(
                ['code' => $code],
                [
                    'name' => $data['name'],
                    'default_scope_type' => $data['default_scope_type'],
                    'description' => $data['description'],
                    'is_system' => true,
                ]
            );

            $ids = collect($data['permissions'])
                ->map(fn (string $p) => $permModels[$p]->id)
                ->all();

            $role->permissions()->sync($ids);
        }

        // 3. Dua (2) Permission Set Tambahan (bukan role baru)
        $permissionSets = [
            'komsos_editor' => [
                'name' => 'Komsos / Editor',
                'description' => 'Permission set pengelolaan konten publik, Warta, galeri, dan banner. Tidak mencakup hak approve/publish strategis (BR-017).',
                'permissions' => [
                    'dashboard.access',
                    'content.view_draft',
                    'content.create',
                    'content.edit',
                    'content.submit_review',
                    'warta.manage',
                    'media.upload',
                    'banner.manage',
                ],
            ],
            'liturgy_coordinator' => [
                'name' => 'Koordinator Liturgi',
                'description' => 'Permission set pengelolaan jadwal Misa, rotasi imam, petugas liturgi, dan siklus rotasi sesuai cakupan lokasi.',
                'permissions' => [
                    'dashboard.access',
                    'mass_schedule.manage',
                    'mass_schedule.cancel_with_reason',
                    'priest_rotation.manage',
                    'liturgy_officer.manage',
                    'liturgy_cycle.configure',
                ],
            ],
        ];

        foreach ($permissionSets as $code => $data) {
            $set = PermissionSet::updateOrCreate(
                ['code' => $code],
                [
                    'name' => $data['name'],
                    'description' => $data['description'],
                    'is_active' => true,
                ]
            );

            $ids = collect($data['permissions'])
                ->map(fn (string $p) => $permModels[$p]->id)
                ->all();

            $set->permissions()->sync($ids);
        }
    }
}

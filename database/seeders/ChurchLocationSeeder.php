<?php

namespace Database\Seeders;

use App\Models\ChurchLocation;
use App\Models\LocationType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChurchLocationSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $types = [
                'main_church' => ['name' => 'Gereja Utama', 'description' => 'Pusat paroki Santo Lusiano.'],
                'stasi' => ['name' => 'Stasi', 'description' => 'Lokasi pelayanan stasi resmi paroki.'],
                'chapel' => ['name' => 'Kapel', 'description' => 'Lokasi pelayanan kapel terpisah (data rinci menunggu konfirmasi).'],
            ];

            $typeModels = [];
            foreach ($types as $code => $meta) {
                $typeModels[$code] = LocationType::updateOrCreate(
                    ['code' => $code],
                    ['name' => $meta['name'], 'description' => $meta['description'], 'is_active' => true]
                );
            }

            // 1 Gereja Utama
            ChurchLocation::updateOrCreate(
                ['code' => 'LOC-GU-01'],
                [
                    'location_type_id' => $typeModels['main_church']->id,
                    'name' => 'Gereja Utama Santo Lusiano',
                    'address' => null,
                    'description' => 'DATA MENUNGGU KONFIRMASI untuk alamat lengkap, koordinat, dan kontak resmi.',
                    'verification_status' => 'pending_confirmation',
                    'is_active' => true,
                ]
            );

            // 6 Lokasi Stasi
            $stasiLocations = [
                'LOC-ST-01' => 'Stasi St. Margaretha',
                'LOC-ST-02' => 'Stasi St. Joseph',
                'LOC-ST-03' => 'Stasi St. Anastasia',
                'LOC-ST-04' => 'Stasi Hanna Simeon',
                'LOC-ST-05' => 'Stasi St. Petersburg',
                'LOC-ST-06' => 'Stasi St. Paskalis',
            ];

            foreach ($stasiLocations as $code => $name) {
                ChurchLocation::updateOrCreate(
                    ['code' => $code],
                    [
                        'location_type_id' => $typeModels['stasi']->id,
                        'name' => $name,
                        'address' => null,
                        'description' => 'DATA MENUNGGU KONFIRMASI untuk alamat lengkap, koordinat, jadwal, dan kontak.',
                        'verification_status' => 'pending_confirmation',
                        'is_active' => true,
                    ]
                );
            }

            // 4 Kapel (berdasarkan peta — alamat/koordinat/jadwal/kontak belum diverifikasi)
            $chapels = [
                'LOC-KP-01' => 'Kapel Universitas Adimoro',
                'LOC-KP-02' => 'Kapel CBD Lusiano',
                'LOC-KP-03' => 'Kapel Sekolah St. Lusiano 1',
                'LOC-KP-04' => 'Kapel Lanud',
            ];

            foreach ($chapels as $code => $name) {
                ChurchLocation::updateOrCreate(
                    ['code' => $code],
                    [
                        'location_type_id' => $typeModels['chapel']->id,
                        'name' => $name,
                        'address' => null,
                        'description' => 'DATA MENUNGGU KONFIRMASI untuk nama resmi, alamat, koordinat, jadwal, kontak, dan relasi wilayah.',
                        'verification_status' => 'pending_confirmation',
                        'is_active' => true,
                    ]
                );
            }
        });
    }
}

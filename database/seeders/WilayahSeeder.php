<?php

namespace Database\Seeders;

use App\Models\ChurchLocation;
use App\Models\Stasi;
use App\Models\Wilayah;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WilayahSeeder extends Seeder
{
    public function run(): void
    {
        $json = json_decode(file_get_contents(database_path('data/master_territorial_2027_2030.json')), true, 512, JSON_THROW_ON_ERROR);
        $mainChurch = ChurchLocation::where('code', 'LOC-GU-01')->firstOrFail();
        $stasiMap = Stasi::pluck('id', 'name');

        DB::transaction(function () use ($json, $mainChurch, $stasiMap) {
            foreach ($json['wilayah'] as $row) {
                $stasiId = null;
                $locationId = $mainChurch->id;

                if ($row['wilayah_type'] === 'stasi') {
                    $stasiId = $stasiMap[$row['stasi']] ?? null;
                    if (! $stasiId) {
                        throw new \RuntimeException("Stasi tidak ditemukan untuk wilayah: {$row['name']}");
                    }
                    $locationId = Stasi::findOrFail($stasiId)->church_location_id;
                }

                Wilayah::updateOrCreate(
                    ['code' => $row['code']],
                    [
                        'church_location_id' => $locationId,
                        'stasi_id' => $stasiId,
                        'name' => $row['name'],
                        'wilayah_type' => $row['wilayah_type'],
                        'sort_order' => $row['order'],
                        'verification_status' => 'verified',
                        'is_active' => true,
                    ]
                );
            }
        });
    }
}

<?php

namespace Database\Seeders;

use App\Models\Lingkungan;
use App\Models\Wilayah;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LingkunganSeeder extends Seeder
{
    public function run(): void
    {
        $json = json_decode(file_get_contents(database_path('data/master_territorial_2027_2030.json')), true, 512, JSON_THROW_ON_ERROR);
        $wilayahMap = Wilayah::pluck('id', 'name');

        DB::transaction(function () use ($json, $wilayahMap) {
            foreach ($json['lingkungan'] as $row) {
                $wilayahId = $wilayahMap[$row['wilayah_name']] ?? null;
                if (! $wilayahId) {
                    throw new \RuntimeException("Wilayah tidak ditemukan untuk lingkungan: {$row['name']}");
                }

                Lingkungan::updateOrCreate(
                    ['code' => $row['code']],
                    [
                        'wilayah_id' => $wilayahId,
                        'number' => $row['number'],
                        'name' => $row['name'],
                        'verification_status' => 'verified',
                        'is_active' => true,
                    ]
                );
            }
        });
    }
}

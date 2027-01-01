<?php

namespace Database\Seeders;

use App\Models\ChurchLocation;
use App\Models\Stasi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StasiSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['code' => 'STASI-01', 'loc_code' => 'LOC-ST-01', 'name' => 'Stasi St. Margaretha', 'sort_order' => 1],
            ['code' => 'STASI-02', 'loc_code' => 'LOC-ST-02', 'name' => 'Stasi St. Joseph', 'sort_order' => 2],
            ['code' => 'STASI-03', 'loc_code' => 'LOC-ST-03', 'name' => 'Stasi St. Anastasia', 'sort_order' => 3],
            ['code' => 'STASI-04', 'loc_code' => 'LOC-ST-04', 'name' => 'Stasi Hanna Simeon', 'sort_order' => 4],
            ['code' => 'STASI-05', 'loc_code' => 'LOC-ST-05', 'name' => 'Stasi St. Petersburg', 'sort_order' => 5],
            ['code' => 'STASI-06', 'loc_code' => 'LOC-ST-06', 'name' => 'Stasi St. Paskalis', 'sort_order' => 6],
        ];

        DB::transaction(function () use ($items) {
            foreach ($items as $item) {
                $location = ChurchLocation::where('code', $item['loc_code'])->firstOrFail();

                Stasi::updateOrCreate(
                    ['code' => $item['code']],
                    [
                        'church_location_id' => $location->id,
                        'name' => $item['name'],
                        'sort_order' => $item['sort_order'],
                        'verification_status' => 'verified',
                        'is_active' => true,
                    ]
                );
            }
        });
    }
}

<?php

namespace Database\Seeders;

use App\Models\AppointmentTerm;
use App\Models\Position;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PositionSeeder extends Seeder
{
    public function run(): void
    {
        $positions = [
            // 5 jabatan Wilayah
            ['code' => 'WIL_KETUA', 'name' => 'Ketua Wilayah / Korwil', 'unit_level' => 'wilayah', 'sort_order' => 1],
            ['code' => 'WIL_WAKIL', 'name' => 'Wakil Ketua', 'unit_level' => 'wilayah', 'sort_order' => 2],
            ['code' => 'WIL_SEKRETARIS', 'name' => 'Sekretaris', 'unit_level' => 'wilayah', 'sort_order' => 3],
            ['code' => 'WIL_BENDAHARA', 'name' => 'Bendahara', 'unit_level' => 'wilayah', 'sort_order' => 4],
            ['code' => 'WIL_LITURGI_PSE', 'name' => 'Koordinator Liturgi & PSE', 'unit_level' => 'wilayah', 'sort_order' => 5],

            // 5 jabatan Lingkungan
            ['code' => 'LING_KETUA', 'name' => 'Ketua Lingkungan', 'unit_level' => 'lingkungan', 'sort_order' => 1],
            ['code' => 'LING_SEKRETARIS', 'name' => 'Sekretaris', 'unit_level' => 'lingkungan', 'sort_order' => 2],
            ['code' => 'LING_BENDAHARA', 'name' => 'Bendahara', 'unit_level' => 'lingkungan', 'sort_order' => 3],
            ['code' => 'LING_LITURGI', 'name' => 'Seksi Liturgi', 'unit_level' => 'lingkungan', 'sort_order' => 4],
            ['code' => 'LING_SOSIAL_PSE', 'name' => 'Seksi Sosial/PSE', 'unit_level' => 'lingkungan', 'sort_order' => 5],
        ];

        DB::transaction(function () use ($positions) {
            foreach ($positions as $pos) {
                Position::updateOrCreate(
                    ['code' => $pos['code']],
                    [
                        'name' => $pos['name'],
                        'unit_level' => $pos['unit_level'],
                        'sort_order' => $pos['sort_order'],
                        'is_active' => true,
                    ]
                );
            }

            AppointmentTerm::updateOrCreate(
                ['code' => '2027-2030'],
                [
                    'name' => 'Masa Bakti 2027–2030',
                    'start_date' => '2027-01-01',
                    'end_date' => '2030-12-31',
                    'is_current' => true,
                ]
            );
        });
    }
}

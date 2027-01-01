<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\AppointmentTerm;
use App\Models\Person;
use App\Models\Position;
use App\Models\Wilayah;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WilayahAppointmentSeeder extends Seeder
{
    public function run(): void
    {
        $json = json_decode(file_get_contents(database_path('data/master_territorial_2027_2030.json')), true, 512, JSON_THROW_ON_ERROR);
        $term = AppointmentTerm::where('code', '2027-2030')->firstOrFail();
        $positionCodes = ['WIL_KETUA', 'WIL_WAKIL', 'WIL_SEKRETARIS', 'WIL_BENDAHARA', 'WIL_LITURGI_PSE'];
        $positions = Position::whereIn('code', $positionCodes)->pluck('id', 'code');
        $wilayahMap = Wilayah::pluck('id', 'code');

        DB::transaction(function () use ($json, $term, $positionCodes, $positions, $wilayahMap) {
            foreach ($json['wilayah'] as $w) {
                $wilayahId = $wilayahMap[$w['code']];

                foreach ($w['officers'] as $idx => $fullName) {
                    $personCode = sprintf('PER-WIL-%02d-%d', $w['order'], $idx + 1);
                    $person = Person::where('code', $personCode)->firstOrFail();
                    $positionId = $positions[$positionCodes[$idx]];

                    Appointment::updateOrCreate(
                        [
                            'person_id' => $person->id,
                            'position_id' => $positionId,
                            'term_id' => $term->id,
                            'wilayah_id' => $wilayahId,
                            'lingkungan_id' => null,
                        ],
                        [
                            'term_start' => $term->start_date,
                            'term_end' => $term->end_date,
                            'status' => 'active',
                            'verification_status' => 'verified',
                            'notes' => "Pengurus {$w['name']} masa bakti 2027–2030.",
                        ]
                    );
                }
            }
        });
    }
}

<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\AppointmentTerm;
use App\Models\Lingkungan;
use App\Models\Person;
use App\Models\Position;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LingkunganAppointmentSeeder extends Seeder
{
    public function run(): void
    {
        $json = json_decode(file_get_contents(database_path('data/master_territorial_2027_2030.json')), true, 512, JSON_THROW_ON_ERROR);
        $term = AppointmentTerm::where('code', '2027-2030')->firstOrFail();
        $positionCodes = ['LING_KETUA', 'LING_SEKRETARIS', 'LING_BENDAHARA', 'LING_LITURGI', 'LING_SOSIAL_PSE'];
        $positions = Position::whereIn('code', $positionCodes)->pluck('id', 'code');
        $lingkunganMap = Lingkungan::pluck('id', 'code');

        DB::transaction(function () use ($json, $term, $positionCodes, $positions, $lingkunganMap) {
            foreach ($json['lingkungan'] as $l) {
                $lingkunganId = $lingkunganMap[$l['code']];

                foreach ($l['officers'] as $idx => $fullName) {
                    $personCode = sprintf('PER-LING-%03d-%d', $l['number'], $idx + 1);
                    $person = Person::where('code', $personCode)->firstOrFail();
                    $positionId = $positions[$positionCodes[$idx]];

                    Appointment::updateOrCreate(
                        [
                            'person_id' => $person->id,
                            'position_id' => $positionId,
                            'term_id' => $term->id,
                            'wilayah_id' => null,
                            'lingkungan_id' => $lingkunganId,
                        ],
                        [
                            'term_start' => $term->start_date,
                            'term_end' => $term->end_date,
                            'status' => 'active',
                            'verification_status' => 'verified',
                            'notes' => "Pengurus Lingkungan {$l['number']}. {$l['name']} masa bakti 2027–2030.",
                        ]
                    );
                }
            }
        });
    }
}

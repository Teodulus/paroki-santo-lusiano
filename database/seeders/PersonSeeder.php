<?php

namespace Database\Seeders;

use App\Models\Person;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PersonSeeder extends Seeder
{
    public function run(): void
    {
        $json = json_decode(file_get_contents(database_path('data/master_territorial_2027_2030.json')), true, 512, JSON_THROW_ON_ERROR);
        $dupCounts = $json['duplicate_counts'];

        DB::transaction(function () use ($json, $dupCounts) {
            // 110 Pengurus Wilayah (record terpisah per penugasan — tidak menggabung otomatis)
            foreach ($json['wilayah'] as $w) {
                foreach ($w['officers'] as $idx => $fullName) {
                    $normalized = mb_strtolower(trim($fullName));
                    $code = sprintf('PER-WIL-%02d-%d', $w['order'], $idx + 1);
                    $isDup = isset($dupCounts[$normalized]);

                    Person::updateOrCreate(
                        ['code' => $code],
                        [
                            'full_name' => $fullName,
                            'normalized_name' => $normalized,
                            'possible_duplicate' => $isDup,
                            'duplicate_group_key' => $isDup ? 'DUP-'.Str::slug($normalized) : null,
                            'review_notes' => $isDup
                                ? 'DATA MENUNGGU KONFIRMASI — nama muncul berulang pada daftar pengurus ('.$dupCounts[$normalized].'x); tidak digabung otomatis.'
                                : null,
                            'verification_status' => 'pending_confirmation',
                            'is_active' => true,
                        ]
                    );
                }
            }

            // 430 Pengurus Lingkungan (record terpisah per penugasan — tidak menggabung otomatis)
            foreach ($json['lingkungan'] as $l) {
                foreach ($l['officers'] as $idx => $fullName) {
                    $normalized = mb_strtolower(trim($fullName));
                    $code = sprintf('PER-LING-%03d-%d', $l['number'], $idx + 1);
                    $isDup = isset($dupCounts[$normalized]);

                    Person::updateOrCreate(
                        ['code' => $code],
                        [
                            'full_name' => $fullName,
                            'normalized_name' => $normalized,
                            'possible_duplicate' => $isDup,
                            'duplicate_group_key' => $isDup ? 'DUP-'.Str::slug($normalized) : null,
                            'review_notes' => $isDup
                                ? 'DATA MENUNGGU KONFIRMASI — nama muncul berulang pada daftar pengurus ('.$dupCounts[$normalized].'x); tidak digabung otomatis.'
                                : null,
                            'verification_status' => 'pending_confirmation',
                            'is_active' => true,
                        ]
                    );
                }
            }
        });
    }
}

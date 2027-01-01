<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RbacSeeder::class,
            ChurchLocationSeeder::class,
            StasiSeeder::class,
            WilayahSeeder::class,
            LingkunganSeeder::class,
            PositionSeeder::class,
            PersonSeeder::class,
            WilayahAppointmentSeeder::class,
            LingkunganAppointmentSeeder::class,
            OperationalReferenceSeeder::class,
        ]);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ProdiSeeder::class,
            KelasSeeder::class,
            MataKuliahSeeder::class,
            UserSeeder::class,
            JadwalSeeder::class,
            KalenderAkademikSeeder::class,
            PengumumanSeeder::class,
            DummyDataSeeder::class,
        ]);
    }
}

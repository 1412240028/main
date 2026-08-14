<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\Prodi;
use Illuminate\Database\Seeder;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        $prodis = Prodi::all()->keyBy('kode_prodi');

        $kelases = [
            // Teknik Informatika
            ['nama_kelas' => 'TIF23A', 'angkatan' => 2023, 'kapasitas' => 40, 'prodi_code' => 'TIF'],
            ['nama_kelas' => 'TIF23B', 'angkatan' => 2023, 'kapasitas' => 38, 'prodi_code' => 'TIF'],
            ['nama_kelas' => 'TIF24A', 'angkatan' => 2024, 'kapasitas' => 40, 'prodi_code' => 'TIF'],
            ['nama_kelas' => 'TIF24B', 'angkatan' => 2024, 'kapasitas' => 40, 'prodi_code' => 'TIF'],
            ['nama_kelas' => 'TIF25A', 'angkatan' => 2025, 'kapasitas' => 35, 'prodi_code' => 'TIF'],

            // Sistem Informasi
            ['nama_kelas' => 'SI23A', 'angkatan' => 2023, 'kapasitas' => 35, 'prodi_code' => 'SI'],
            ['nama_kelas' => 'SI24A', 'angkatan' => 2024, 'kapasitas' => 35, 'prodi_code' => 'SI'],
            ['nama_kelas' => 'SI24B', 'angkatan' => 2024, 'kapasitas' => 35, 'prodi_code' => 'SI'],
            ['nama_kelas' => 'SI25A', 'angkatan' => 2025, 'kapasitas' => 30, 'prodi_code' => 'SI'],

            // Teknik Mesin
            ['nama_kelas' => 'TM24A', 'angkatan' => 2024, 'kapasitas' => 30, 'prodi_code' => 'TM'],
            ['nama_kelas' => 'TM24B', 'angkatan' => 2024, 'kapasitas' => 30, 'prodi_code' => 'TM'],

            // Teknik Elektro
            ['nama_kelas' => 'TE24A', 'angkatan' => 2024, 'kapasitas' => 30, 'prodi_code' => 'TE'],

            // PGSD
            ['nama_kelas' => 'PGSD24A', 'angkatan' => 2024, 'kapasitas' => 45, 'prodi_code' => 'PGSD'],
            ['nama_kelas' => 'PGSD24B', 'angkatan' => 2024, 'kapasitas' => 42, 'prodi_code' => 'PGSD'],

            // Hukum
            ['nama_kelas' => 'HKM24A', 'angkatan' => 2024, 'kapasitas' => 40, 'prodi_code' => 'HKM'],

            // Manajemen
            ['nama_kelas' => 'MNJ24A', 'angkatan' => 2024, 'kapasitas' => 40, 'prodi_code' => 'MNJ'],
            ['nama_kelas' => 'MNJ24B', 'angkatan' => 2024, 'kapasitas' => 38, 'prodi_code' => 'MNJ'],

            // Akuntansi
            ['nama_kelas' => 'AKT24A', 'angkatan' => 2024, 'kapasitas' => 35, 'prodi_code' => 'AKT'],
        ];

        foreach ($kelases as $item) {
            $prodi = $prodis->get($item['prodi_code']);
            Kelas::updateOrCreate(
                ['nama_kelas' => $item['nama_kelas']],
                [
                    'angkatan' => $item['angkatan'],
                    'kapasitas' => $item['kapasitas'],
                    'status' => true,
                    'prodi_id' => $prodi?->id,
                ]
            );
        }
    }
}

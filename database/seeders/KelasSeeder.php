<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\Prodi;
use Illuminate\Database\Seeder;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        $tif = Prodi::where('kode_prodi', 'TIF')->first();
        $si = Prodi::where('kode_prodi', 'SI')->first();

        Kelas::create(['nama_kelas' => 'TIF24A', 'angkatan' => 2024, 'kapasitas' => 40, 'status' => true, 'prodi_id' => $tif?->id]);
        Kelas::create(['nama_kelas' => 'TIF24B', 'angkatan' => 2024, 'kapasitas' => 40, 'status' => true, 'prodi_id' => $tif?->id]);
        Kelas::create(['nama_kelas' => 'SI24A', 'angkatan' => 2024, 'kapasitas' => 35, 'status' => true, 'prodi_id' => $si?->id]);
    }
}

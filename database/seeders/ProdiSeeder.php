<?php

namespace Database\Seeders;

use App\Models\Prodi;
use Illuminate\Database\Seeder;

class ProdiSeeder extends Seeder
{
    public function run(): void
    {
        $prodiList = [
            ['kode_prodi' => 'TIF', 'nama_prodi' => 'Teknik Informatika', 'jenjang' => 'S1'],
            ['kode_prodi' => 'SI', 'nama_prodi' => 'Sistem Informasi', 'jenjang' => 'S1'],
            ['kode_prodi' => 'TM', 'nama_prodi' => 'Teknik Mesin', 'jenjang' => 'S1'],
            ['kode_prodi' => 'TE', 'nama_prodi' => 'Teknik Elektro', 'jenjang' => 'S1'],
            ['kode_prodi' => 'PGSD', 'nama_prodi' => 'Pendidikan Guru Sekolah Dasar', 'jenjang' => 'S1'],
            ['kode_prodi' => 'HKM', 'nama_prodi' => 'Ilmu Hukum', 'jenjang' => 'S1'],
            ['kode_prodi' => 'MNJ', 'nama_prodi' => 'Manajemen', 'jenjang' => 'S1'],
            ['kode_prodi' => 'AKT', 'nama_prodi' => 'Akuntansi', 'jenjang' => 'S1'],
        ];

        foreach ($prodiList as $prodi) {
            Prodi::updateOrCreate(
                ['kode_prodi' => $prodi['kode_prodi']],
                $prodi
            );
        }
    }
}

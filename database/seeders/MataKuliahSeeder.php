<?php

namespace Database\Seeders;

use App\Models\MataKuliah;
use Illuminate\Database\Seeder;

class MataKuliahSeeder extends Seeder
{
    public function run(): void
    {
        $mataKuliah = [
            ['kode' => 'IF101', 'nama' => 'Algoritma & Pemrograman', 'sks' => 3],
            ['kode' => 'IF201', 'nama' => 'Pemrograman Web', 'sks' => 3],
            ['kode' => 'IF202', 'nama' => 'Basis Data', 'sks' => 3],
            ['kode' => 'IF203', 'nama' => 'Struktur Data', 'sks' => 3],
            ['kode' => 'IF204', 'nama' => 'Pemrograman Berorientasi Objek', 'sks' => 3],
            ['kode' => 'IF301', 'nama' => 'Jaringan Komputer', 'sks' => 3],
            ['kode' => 'IF302', 'nama' => 'Rekayasa Perangkat Lunak', 'sks' => 3],
            ['kode' => 'IF401', 'nama' => 'Kecerdasan Buatan', 'sks' => 3],
            ['kode' => 'SI101', 'nama' => 'Pengantar Sistem Informasi', 'sks' => 2],
            ['kode' => 'SI201', 'nama' => 'Sistem Informasi Manajemen', 'sks' => 3],
            ['kode' => 'SI202', 'nama' => 'Analisis & Perancangan Sistem', 'sks' => 3],
            ['kode' => 'MAT101', 'nama' => 'Kalkulus & Aljabar Linear', 'sks' => 3],
            ['kode' => 'UNI101', 'nama' => 'Pendidikan Pancasila & Kewarganegaraan', 'sks' => 2],
            ['kode' => 'UNI102', 'nama' => 'Etika Profesi & Hukum Cyber', 'sks' => 2],
        ];

        foreach ($mataKuliah as $mk) {
            MataKuliah::updateOrCreate(
                ['kode' => $mk['kode']],
                [
                    'nama' => $mk['nama'],
                    'sks' => $mk['sks'],
                    'status' => true,
                ]
            );
        }
    }
}

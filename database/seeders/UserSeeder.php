<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\Kelas;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ============================================================
        // AKUN DEMO — mudah diketik untuk login cepat
        // Email pendek, password: "password"
        // ============================================================

        // Demo Admin
        User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Demo Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Demo Dosen
        $demoDosen = User::firstOrCreate(
            ['email' => 'dosen@dosen.com'],
            [
                'name' => 'Demo Dosen',
                'password' => Hash::make('password'),
                'role' => 'dosen',
            ]
        );

        Dosen::firstOrCreate(
            ['nidn' => '0000000000'],
            [
                'user_id' => $demoDosen->id,
                'nama' => 'Demo Dosen',
                'jenis_kelamin' => 'L',
                'no_hp' => '080000000000',
                'alamat' => 'Tuban, Jawa Timur',
            ]
        );

        // Demo Mahasiswa
        $demoMhs = User::firstOrCreate(
            ['email' => 'mhs@mhs.com'],
            [
                'name' => 'Demo Mahasiswa',
                'password' => Hash::make('password'),
                'role' => 'mahasiswa',
            ]
        );

        $kelasDemo = Kelas::first();

        Mahasiswa::firstOrCreate(
            ['nim' => '0000000000'],
            [
                'user_id' => $demoMhs->id,
                'kelas_id' => $kelasDemo?->id,
                'nama' => 'Demo Mahasiswa',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '2004-01-01',
                'no_hp' => '080000000001',
                'alamat' => 'Tuban, Jawa Timur',
                'angkatan' => 2024,
            ]
        );

        // ============================================================
        // DATA SEEDER UTAMA
        // ============================================================

        // === ADMIN ===
        User::firstOrCreate(
            ['email' => 'admin@unirow.ac.id'],
            [
                'name' => 'Administrator UNIROW',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // === DOSEN ===
        $dosenData = [
            [
                'name' => 'Ahmad Fauzi, M.Kom',
                'email' => 'ahmad.fauzi@unirow.ac.id',
                'nidn' => '0712058701',
                'jenis_kelamin' => 'L',
                'no_hp' => '081234567801',
                'alamat' => 'Jl. Manunggal No. 12, Tuban',
            ],
            [
                'name' => 'Siti Rahmawati, M.Kom',
                'email' => 'siti.rahmawati@unirow.ac.id',
                'nidn' => '0725068802',
                'jenis_kelamin' => 'P',
                'no_hp' => '081234567802',
                'alamat' => 'Jl. Basuki Rahmat No. 5, Tuban',
            ],
        ];

        foreach ($dosenData as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password'),
                    'role' => 'dosen',
                ]
            );

            Dosen::firstOrCreate(
                ['nidn' => $data['nidn']],
                [
                    'user_id' => $user->id,
                    'nama' => $data['name'],
                    'jenis_kelamin' => $data['jenis_kelamin'],
                    'no_hp' => $data['no_hp'],
                    'alamat' => $data['alamat'],
                ]
            );
        }

        // === MAHASISWA ===
        $kelasA = Kelas::where('nama_kelas', 'TIF24A')->first();
        $kelasB = Kelas::where('nama_kelas', 'TIF24B')->first();

        if ($kelasA && $kelasB) {
            $mahasiswaKelasA = [
                ['nama' => 'Budi Santoso', 'jk' => 'L'],
                ['nama' => 'Dewi Lestari', 'jk' => 'P'],
                ['nama' => 'Rizky Pratama', 'jk' => 'L'],
                ['nama' => 'Putri Wulandari', 'jk' => 'P'],
                ['nama' => 'Fajar Setiawan', 'jk' => 'L'],
            ];

            $mahasiswaKelasB = [
                ['nama' => 'Andi Saputra', 'jk' => 'L'],
                ['nama' => 'Nur Aini', 'jk' => 'P'],
                ['nama' => 'Bagas Wijaya', 'jk' => 'L'],
                ['nama' => 'Sri Handayani', 'jk' => 'P'],
                ['nama' => 'Ayu Kusuma', 'jk' => 'P'],
            ];

            $nim = 1;

            foreach ([$kelasA->id => $mahasiswaKelasA, $kelasB->id => $mahasiswaKelasB] as $kelasId => $list) {
                foreach ($list as $mhs) {
                    $emailSlug = strtolower(str_replace(' ', '.', $mhs['nama']));
                    $nimGenerated = '2024'.str_pad($nim, 4, '0', STR_PAD_LEFT);

                    $user = User::firstOrCreate(
                        ['email' => $emailSlug.'@student.unirow.ac.id'],
                        [
                            'name' => $mhs['nama'],
                            'password' => Hash::make('password'),
                            'role' => 'mahasiswa',
                        ]
                    );

                    Mahasiswa::firstOrCreate(
                        ['nim' => $nimGenerated],
                        [
                            'user_id' => $user->id,
                            'kelas_id' => $kelasId,
                            'nama' => $mhs['nama'],
                            'jenis_kelamin' => $mhs['jk'],
                            'tanggal_lahir' => '2006-0'.rand(1, 9).'-1'.rand(0, 9),
                            'no_hp' => '0812'.rand(10000000, 99999999),
                            'alamat' => 'Tuban, Jawa Timur',
                            'angkatan' => 2024,
                        ]
                    );

                    $nim++;
                }
            }
        }
    }
}

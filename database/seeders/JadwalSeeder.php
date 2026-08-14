<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\MataKuliah;
use Illuminate\Database\Seeder;

class JadwalSeeder extends Seeder
{
    public function run(): void
    {
        $dosens = Dosen::all();
        $kelases = Kelas::all();
        $matkuls = MataKuliah::all();

        if ($dosens->isEmpty() || $kelases->isEmpty() || $matkuls->isEmpty()) {
            return;
        }

        $dosenDemo = $dosens->where('nidn', '0000000000')->first() ?? $dosens->first();
        $dosenFauzi = $dosens->where('nidn', '0712058701')->first() ?? $dosens->skip(1)->first() ?? $dosenDemo;
        $dosenRahma = $dosens->where('nidn', '0725068802')->first() ?? $dosens->last();

        $tif24a = $kelases->where('nama_kelas', 'TIF24A')->first() ?? $kelases->first();
        $tif24b = $kelases->where('nama_kelas', 'TIF24B')->first() ?? $kelases->skip(1)->first() ?? $tif24a;
        $tif23a = $kelases->where('nama_kelas', 'TIF23A')->first() ?? $tif24a;
        $si24a  = $kelases->where('nama_kelas', 'SI24A')->first()  ?? $kelases->first();
        $si23a  = $kelases->where('nama_kelas', 'SI23A')->first()  ?? $si24a;
        $pgsd24a = $kelases->where('nama_kelas', 'PGSD24A')->first() ?? $kelases->first();
        $tm24a   = $kelases->where('nama_kelas', 'TM24A')->first()   ?? $kelases->first();

        $mkWeb     = $matkuls->where('kode', 'IF201')->first() ?? $matkuls->first();
        $mkBasdat  = $matkuls->where('kode', 'IF202')->first() ?? $matkuls->skip(1)->first() ?? $mkWeb;
        $mkStrukdat= $matkuls->where('kode', 'IF203')->first() ?? $matkuls->last();
        $mkPbo     = $matkuls->where('kode', 'IF204')->first() ?? $mkWeb;
        $mkJarkom  = $matkuls->where('kode', 'IF301')->first() ?? $mkBasdat;
        $mkRpl     = $matkuls->where('kode', 'IF302')->first() ?? $mkStrukdat;
        $mkSim     = $matkuls->where('kode', 'SI201')->first() ?? $mkWeb;
        $mkEtika   = $matkuls->where('kode', 'UNI102')->first() ?? $mkWeb;
        $mkAlgo    = $matkuls->where('kode', 'IF101')->first() ?? $mkWeb;

        $jadwalList = [
            // SENIN
            [
                'dosen_id' => $dosenDemo->id,
                'kelas_id' => $tif24a->id,
                'mata_kuliah_id' => $mkWeb->id,
                'semester' => 'Ganjil',
                'tahun_ajaran' => '2026/2027',
                'hari' => 'Senin',
                'jam_mulai' => '08:00:00',
                'jam_selesai' => '10:00:00',
                'ruangan' => 'Lab Komputer 1',
                'status' => true,
            ],
            [
                'dosen_id' => $dosenFauzi->id,
                'kelas_id' => $tif24b->id,
                'mata_kuliah_id' => $mkBasdat->id,
                'semester' => 'Ganjil',
                'tahun_ajaran' => '2026/2027',
                'hari' => 'Senin',
                'jam_mulai' => '10:15:00',
                'jam_selesai' => '12:15:00',
                'ruangan' => 'Lab Komputer 2',
                'status' => true,
            ],
            [
                'dosen_id' => $dosenRahma->id,
                'kelas_id' => $si24a->id,
                'mata_kuliah_id' => $mkSim->id,
                'semester' => 'Ganjil',
                'tahun_ajaran' => '2026/2027',
                'hari' => 'Senin',
                'jam_mulai' => '13:00:00',
                'jam_selesai' => '15:00:00',
                'ruangan' => 'Ruang 101',
                'status' => true,
            ],

            // SELASA
            [
                'dosen_id' => $dosenFauzi->id,
                'kelas_id' => $tif24a->id,
                'mata_kuliah_id' => $mkStrukdat->id,
                'semester' => 'Ganjil',
                'tahun_ajaran' => '2026/2027',
                'hari' => 'Selasa',
                'jam_mulai' => '08:00:00',
                'jam_selesai' => '10:00:00',
                'ruangan' => 'Lab Komputer 3',
                'status' => true,
            ],
            [
                'dosen_id' => $dosenDemo->id,
                'kelas_id' => $tif23a->id,
                'mata_kuliah_id' => $mkRpl->id,
                'semester' => 'Ganjil',
                'tahun_ajaran' => '2026/2027',
                'hari' => 'Selasa',
                'jam_mulai' => '10:15:00',
                'jam_selesai' => '12:15:00',
                'ruangan' => 'Gedung B.203',
                'status' => true,
            ],
            [
                'dosen_id' => $dosenRahma->id,
                'kelas_id' => $si23a->id,
                'mata_kuliah_id' => $mkBasdat->id,
                'semester' => 'Ganjil',
                'tahun_ajaran' => '2026/2027',
                'hari' => 'Selasa',
                'jam_mulai' => '13:00:00',
                'jam_selesai' => '15:00:00',
                'ruangan' => 'Lab Komputer 2',
                'status' => true,
            ],

            // RABU
            [
                'dosen_id' => $dosenDemo->id,
                'kelas_id' => $tif24b->id,
                'mata_kuliah_id' => $mkPbo->id,
                'semester' => 'Ganjil',
                'tahun_ajaran' => '2026/2027',
                'hari' => 'Rabu',
                'jam_mulai' => '08:00:00',
                'jam_selesai' => '10:00:00',
                'ruangan' => 'Lab Komputer 1',
                'status' => true,
            ],
            [
                'dosen_id' => $dosenRahma->id,
                'kelas_id' => $tif23a->id,
                'mata_kuliah_id' => $mkJarkom->id,
                'semester' => 'Ganjil',
                'tahun_ajaran' => '2026/2027',
                'hari' => 'Rabu',
                'jam_mulai' => '10:15:00',
                'jam_selesai' => '12:15:00',
                'ruangan' => 'Lab Jaringan',
                'status' => true,
            ],
            [
                'dosen_id' => $dosenFauzi->id,
                'kelas_id' => $tm24a->id,
                'mata_kuliah_id' => $mkAlgo->id,
                'semester' => 'Ganjil',
                'tahun_ajaran' => '2026/2027',
                'hari' => 'Rabu',
                'jam_mulai' => '13:00:00',
                'jam_selesai' => '15:00:00',
                'ruangan' => 'Ruang 103',
                'status' => true,
            ],

            // KAMIS
            [
                'dosen_id' => $dosenFauzi->id,
                'kelas_id' => $si24a->id,
                'mata_kuliah_id' => $mkEtika->id,
                'semester' => 'Ganjil',
                'tahun_ajaran' => '2026/2027',
                'hari' => 'Kamis',
                'jam_mulai' => '08:00:00',
                'jam_selesai' => '10:00:00',
                'ruangan' => 'Ruang 102',
                'status' => true,
            ],
            [
                'dosen_id' => $dosenDemo->id,
                'kelas_id' => $pgsd24a->id,
                'mata_kuliah_id' => $mkEtika->id,
                'semester' => 'Ganjil',
                'tahun_ajaran' => '2026/2027',
                'hari' => 'Kamis',
                'jam_mulai' => '13:00:00',
                'jam_selesai' => '15:00:00',
                'ruangan' => 'Auditorium R.301',
                'status' => true,
            ],

            // JUMAT
            [
                'dosen_id' => $dosenRahma->id,
                'kelas_id' => $tif24a->id,
                'mata_kuliah_id' => $mkRpl->id,
                'semester' => 'Ganjil',
                'tahun_ajaran' => '2026/2027',
                'hari' => 'Jumat',
                'jam_mulai' => '08:00:00',
                'jam_selesai' => '10:00:00',
                'ruangan' => 'Ruang 201',
                'status' => true,
            ],
            [
                'dosen_id' => $dosenFauzi->id,
                'kelas_id' => $si23a->id,
                'mata_kuliah_id' => $mkSim->id,
                'semester' => 'Ganjil',
                'tahun_ajaran' => '2026/2027',
                'hari' => 'Jumat',
                'jam_mulai' => '13:30:00',
                'jam_selesai' => '15:30:00',
                'ruangan' => 'Ruang 101',
                'status' => true,
            ],
        ];

        foreach ($jadwalList as $j) {
            Jadwal::updateOrCreate(
                [
                    'dosen_id' => $j['dosen_id'],
                    'kelas_id' => $j['kelas_id'],
                    'mata_kuliah_id' => $j['mata_kuliah_id'],
                    'hari' => $j['hari'],
                    'jam_mulai' => $j['jam_mulai'],
                ],
                $j
            );
        }
    }
}

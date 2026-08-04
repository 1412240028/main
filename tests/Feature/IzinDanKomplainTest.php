<?php

namespace Tests\Feature;

use App\Models\Dosen;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\KomplainPresensi;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\PengajuanIzin;
use App\Models\SesiPresensi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IzinDanKomplainTest extends TestCase
{
    use RefreshDatabase;

    protected User $mahasiswaUser;
    protected Mahasiswa $mahasiswa;
    protected User $dosenUser;
    protected User $adminUser;
    protected Dosen $dosen;
    protected Kelas $kelas;
    protected MataKuliah $mataKuliah;
    protected Jadwal $jadwal;
    protected SesiPresensi $sesi;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminUser = User::create([
            'name' => 'Admin Utama',
            'email' => 'admin_test@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $this->kelas = Kelas::create([
            'kode_kelas' => 'TI-1A',
            'nama_kelas' => 'Teknik Informatika 1A',
            'angkatan' => 2024,
            'status' => true,
        ]);

        $this->mataKuliah = MataKuliah::create([
            'kode' => 'MK-102',
            'nama' => 'Algoritma Pemrograman',
            'sks' => 3,
        ]);

        $this->dosenUser = User::create([
            'name' => 'Dosen Pengampu',
            'email' => 'dosen_pengampu@test.com',
            'password' => bcrypt('password'),
            'role' => 'dosen',
        ]);

        $this->dosen = Dosen::create([
            'user_id' => $this->dosenUser->id,
            'nidn' => '0002028002',
            'nama' => 'Dosen Pengampu',
            'jenis_kelamin' => 'L',
        ]);

        $this->mahasiswaUser = User::create([
            'name' => 'Mahasiswa Test',
            'email' => 'mhs_test@test.com',
            'password' => bcrypt('password'),
            'role' => 'mahasiswa',
        ]);

        $this->mahasiswa = Mahasiswa::create([
            'user_id' => $this->mahasiswaUser->id,
            'kelas_id' => $this->kelas->id,
            'nim' => '20240099',
            'nama' => 'Mahasiswa Test',
            'jenis_kelamin' => 'L',
            'angkatan' => 2024,
        ]);

        $this->jadwal = Jadwal::create([
            'mata_kuliah_id' => $this->mataKuliah->id,
            'kelas_id' => $this->kelas->id,
            'dosen_id' => $this->dosen->id,
            'semester' => 'Ganjil',
            'tahun_ajaran' => '2024/2025',
            'hari' => 'Senin',
            'jam_mulai' => '08:00',
            'jam_selesai' => '10:30',
            'ruangan' => 'Lab 1',
            'status' => true,
        ]);

        $this->sesi = SesiPresensi::create([
            'jadwal_id' => $this->jadwal->id,
            'pertemuan_ke' => 1,
            'tanggal' => now()->toDateString(),
            'opened_at' => now()->subMinutes(30),
            'expired_at' => now()->addMinutes(30),
            'token' => 'TESTTOKEN123',
            'status' => 'OPEN',
        ]);
    }

    public function test_mahasiswa_can_submit_pengajuan_izin(): void
    {
        $response = $this->actingAs($this->mahasiswaUser)
            ->post(route('izin.store'), [
                'tanggal' => now()->toDateString(),
                'jenis' => 'SAKIT',
                'keterangan' => 'Demam tinggi dan butuh istirahat',
                'jadwal_id' => $this->jadwal->id,
            ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('pengajuan_izins', [
            'user_id' => $this->mahasiswaUser->id,
            'jenis' => 'SAKIT',
            'status' => 'PENDING',
        ]);
    }

    public function test_admin_can_approve_pengajuan_izin(): void
    {
        $izin = PengajuanIzin::create([
            'user_id' => $this->mahasiswaUser->id,
            'jadwal_id' => $this->jadwal->id,
            'tanggal' => now()->toDateString(),
            'jenis' => 'SAKIT',
            'keterangan' => 'Sakit demam',
            'status' => 'PENDING',
        ]);

        $response = $this->actingAs($this->adminUser)
            ->post(route('izin.approve', $izin));

        $response->assertRedirect();
        $this->assertDatabaseHas('pengajuan_izins', [
            'id' => $izin->id,
            'status' => 'APPROVED',
        ]);

        // Auto create presensi record should also work
        $this->assertDatabaseHas('presensi', [
            'sesi_presensi_id' => $this->sesi->id,
            'mahasiswa_id' => $this->mahasiswa->id,
            'status' => 'SAKIT',
        ]);
    }

    public function test_mahasiswa_can_submit_komplain_presensi(): void
    {
        $response = $this->actingAs($this->mahasiswaUser)
            ->post(route('komplain.store'), [
                'sesi_presensi_id' => $this->sesi->id,
                'alasan' => 'Hadir di kelas tapi lupa melakukan scan QR',
            ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('komplain_presensis', [
            'mahasiswa_id' => $this->mahasiswa->id,
            'sesi_presensi_id' => $this->sesi->id,
            'status' => 'PENDING',
        ]);
    }
}

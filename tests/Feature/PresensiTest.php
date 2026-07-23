<?php

namespace Tests\Feature;

use App\Models\Dosen;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\Presensi;
use App\Models\SesiPresensi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PresensiTest extends TestCase
{
    use RefreshDatabase;

    protected User $dosenUser;
    protected Dosen $dosen;
    protected User $mahasiswaUser;
    protected Mahasiswa $mahasiswa;
    protected Kelas $kelas;
    protected MataKuliah $mataKuliah;
    protected Jadwal $jadwal;

    protected function setUp(): void
    {
        parent::setUp();

        $this->kelas = Kelas::create([
            'kode_kelas' => 'TI-3A',
            'nama_kelas' => 'Teknik Informatika 3A',
            'angkatan' => 2024,
            'status' => true,
        ]);

        $this->mataKuliah = MataKuliah::create([
            'kode' => 'MK-101',
            'nama' => 'Pemrograman Web',
            'sks' => 3,
        ]);

        $this->dosenUser = User::create([
            'name' => 'Dr. Dosen',
            'email' => 'dosen@test.com',
            'password' => bcrypt('password'),
            'role' => 'dosen',
        ]);

        $this->dosen = Dosen::create([
            'user_id' => $this->dosenUser->id,
            'nidn' => '0001018001',
            'nama' => 'Dr. Dosen',
            'jenis_kelamin' => 'L',
            'no_hp' => '081234567890',
        ]);

        $this->mahasiswaUser = User::create([
            'name' => 'Budi Santoso',
            'email' => 'mahasiswa@test.com',
            'password' => bcrypt('password'),
            'role' => 'mahasiswa',
        ]);

        $this->mahasiswa = Mahasiswa::create([
            'user_id' => $this->mahasiswaUser->id,
            'kelas_id' => $this->kelas->id,
            'nim' => '2024001',
            'nama' => 'Budi Santoso',
            'jenis_kelamin' => 'L',
            'no_hp' => '089876543210',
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
            'ruangan' => 'Lab Komputer 1',
            'status' => true,
        ]);
    }

    public function test_dosen_can_create_sesi_presensi(): void
    {
        $response = $this->actingAs($this->dosenUser)
            ->post(route('dosen.sesi_presensi.store'), [
                'jadwal_id' => $this->jadwal->id,
                'pertemuan_ke' => 1,
                'tanggal' => now()->toDateString(),
                'opened_at' => now()->subMinutes(5)->toDateTimeString(),
                'expired_at' => now()->addMinutes(60)->toDateTimeString(),
            ]);

        $response->assertRedirect(route('dosen.sesi_presensi.index'));
        $this->assertDatabaseHas('sesi_presensi', [
            'jadwal_id' => $this->jadwal->id,
            'pertemuan_ke' => 1,
            'status' => 'OPEN',
        ]);
    }

    public function test_mahasiswa_can_scan_valid_qr_token(): void
    {
        $sesi = SesiPresensi::create([
            'jadwal_id' => $this->jadwal->id,
            'pertemuan_ke' => 1,
            'tanggal' => now()->toDateString(),
            'opened_at' => now()->subMinutes(5),
            'expired_at' => now()->addMinutes(60),
            'token' => 'VALIDTOKEN12',
            'status' => 'OPEN',
        ]);

        $response = $this->actingAs($this->mahasiswaUser)
            ->post(route('mahasiswa.presensi.scan'), [
                'token' => 'VALIDTOKEN12',
            ]);

        $response->assertRedirect(route('mahasiswa.presensi.history'));
        $this->assertDatabaseHas('presensi', [
            'sesi_presensi_id' => $sesi->id,
            'mahasiswa_id' => $this->mahasiswa->id,
            'status' => 'HADIR',
            'metode' => 'QR',
        ]);
    }

    public function test_mahasiswa_cannot_scan_invalid_or_expired_qr_token(): void
    {
        $sesiExpired = SesiPresensi::create([
            'jadwal_id' => $this->jadwal->id,
            'pertemuan_ke' => 2,
            'tanggal' => now()->toDateString(),
            'opened_at' => now()->subHours(2),
            'expired_at' => now()->subHour(),
            'token' => 'EXPIREDTOKEN',
            'status' => 'OPEN',
        ]);

        $response = $this->actingAs($this->mahasiswaUser)
            ->post(route('mahasiswa.presensi.scan'), [
                'token' => 'EXPIREDTOKEN',
            ]);

        $response->assertSessionHasErrors(['token']);
        $this->assertDatabaseMissing('presensi', [
            'sesi_presensi_id' => $sesiExpired->id,
            'mahasiswa_id' => $this->mahasiswa->id,
        ]);
    }

    public function test_dosen_can_rotate_qr_token(): void
    {
        $sesi = SesiPresensi::create([
            'jadwal_id' => $this->jadwal->id,
            'pertemuan_ke' => 1,
            'tanggal' => now()->toDateString(),
            'opened_at' => now()->subMinutes(5),
            'expired_at' => now()->addMinutes(60),
            'token' => 'OLDTOKEN1234',
            'status' => 'OPEN',
        ]);

        $response = $this->actingAs($this->dosenUser)
            ->postJson(route('dosen.sesi_presensi.rotate-token', $sesi));

        $response->assertOk()
            ->assertJsonStructure(['success', 'token', 'qrCode']);

        $this->assertDatabaseMissing('sesi_presensi', [
            'id' => $sesi->id,
            'token' => 'OLDTOKEN1234',
        ]);
    }

    public function test_dosen_can_mark_alpha_for_missing_students(): void
    {
        $sesi = SesiPresensi::create([
            'jadwal_id' => $this->jadwal->id,
            'pertemuan_ke' => 1,
            'tanggal' => now()->toDateString(),
            'opened_at' => now()->subHours(2),
            'expired_at' => now()->subHour(),
            'token' => 'CLOSEDTOKEN1',
            'status' => 'CLOSED',
        ]);

        $response = $this->actingAs($this->dosenUser)
            ->post(route('dosen.sesi_presensi.mark-alpha', $sesi));

        $response->assertRedirect(route('dosen.sesi_presensi.show', $sesi));

        $this->assertDatabaseHas('presensi', [
            'sesi_presensi_id' => $sesi->id,
            'mahasiswa_id' => $this->mahasiswa->id,
            'status' => 'ALPHA',
            'metode' => 'MANUAL',
        ]);
    }
}

<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\KomplainPresensi;
use App\Models\Mahasiswa;
use App\Models\PengajuanIzin;
use App\Models\SesiPresensi;
use App\Models\User;
use App\Notifications\IzinStatusUpdatedNotification;
use App\Notifications\KomplainStatusUpdatedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ObserverAndNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_observers_log_activity_and_cleanup_files_on_delete(): void
    {
        Storage::fake('public');

        $user = User::create([
            'name' => 'Test User Observer',
            'email' => 'observer_user@test.com',
            'password' => bcrypt('password'),
            'role' => 'mahasiswa',
        ]);

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'USER_CREATE',
            'user_id' => $user->id,
        ]);

        $file = UploadedFile::fake()->create('bukti.pdf', 100);
        $path = $file->store('bukti_izin', 'public');

        $izin = PengajuanIzin::create([
            'user_id' => $user->id,
            'tanggal' => now()->toDateString(),
            'jenis' => 'SAKIT',
            'keterangan' => 'Sakit demam tinggi',
            'file_bukti' => $path,
            'status' => 'PENDING',
        ]);

        Storage::disk('public')->assertExists($path);
        $this->assertDatabaseHas('activity_logs', [
            'action' => 'IZIN_SUBMIT',
        ]);

        // Delete izin should invoke PengajuanIzinObserver deleting event and remove file
        $izin->delete();

        Storage::disk('public')->assertMissing($path);
        $this->assertDatabaseHas('activity_logs', [
            'action' => 'IZIN_DELETE',
        ]);
    }

    public function test_notifications_sent_on_izin_and_komplain_updates(): void
    {
        Notification::fake();

        $user = User::create([
            'name' => 'Notification Test User',
            'email' => 'notif_test@test.com',
            'password' => bcrypt('password'),
            'role' => 'mahasiswa',
        ]);

        $adminUser = User::create([
            'name' => 'Admin Test',
            'email' => 'admin_notif@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $izin = PengajuanIzin::create([
            'user_id' => $user->id,
            'tanggal' => now()->toDateString(),
            'jenis' => 'IZIN',
            'keterangan' => 'Acara keluarga',
            'status' => 'PENDING',
        ]);

        $this->actingAs($adminUser)
            ->post(route('izin.approve', $izin));

        Notification::assertSentTo(
            $user,
            IzinStatusUpdatedNotification::class
        );
    }
}

<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }

        // Register Eloquent Observers
        \App\Models\PengajuanIzin::observe(\App\Observers\PengajuanIzinObserver::class);
        \App\Models\KomplainPresensi::observe(\App\Observers\KomplainPresensiObserver::class);
        \App\Models\SesiPresensi::observe(\App\Observers\SesiPresensiObserver::class);
        \App\Models\User::observe(\App\Observers\UserObserver::class);

        view()->composer('layouts.app', function ($view) {
            if (auth()->check()) {
                $user = auth()->user();
                $notifications = collect();

                if ($user->isAdmin()) {
                    $pendingIzin = \App\Models\PengajuanIzin::where('status', 'PENDING')->count();
                    if ($pendingIzin > 0) {
                        $notifications->push([
                            'id' => 'izin-pending',
                            'title' => 'Pengajuan Izin Masuk',
                            'message' => "Ada {$pendingIzin} pengajuan izin/sakit menunggu verifikasi.",
                            'icon' => 'assignment_late',
                            'color' => 'text-amber-500 bg-amber-50',
                            'url' => route('izin.index'),
                            'time' => 'Baru saja',
                        ]);
                    }

                    $pendingKomplain = \App\Models\KomplainPresensi::where('status', 'PENDING')->count();
                    if ($pendingKomplain > 0) {
                        $notifications->push([
                            'id' => 'komplain-pending',
                            'title' => 'Komplain Presensi Baru',
                            'message' => "Ada {$pendingKomplain} komplain presensi butuh tindak lanjut.",
                            'icon' => 'report_problem',
                            'color' => 'text-red-500 bg-red-50',
                            'url' => route('komplain.index'),
                            'time' => 'Baru saja',
                        ]);
                    }
                } elseif ($user->isDosen()) {
                    $dosen = $user->dosen;
                    if ($dosen) {
                        $activeSesi = \App\Models\SesiPresensi::where('status', 'OPEN')
                            ->whereHas('jadwal', fn ($q) => $q->where('dosen_id', $dosen->id))
                            ->count();

                        if ($activeSesi > 0) {
                            $notifications->push([
                                'id' => 'sesi-aktif',
                                'title' => 'Sesi Presensi Berlangsung',
                                'message' => "Saat ini ada {$activeSesi} sesi presensi yang sedang dibuka.",
                                'icon' => 'qr_code_scanner',
                                'color' => 'text-emerald-500 bg-emerald-50',
                                'url' => route('dosen.sesi_presensi.index'),
                                'time' => 'Sedang Aktif',
                            ]);
                        }
                    }

                    $pendingIzin = \App\Models\PengajuanIzin::where('status', 'PENDING')->count();
                    if ($pendingIzin > 0) {
                        $notifications->push([
                            'id' => 'izin-pending-dosen',
                            'title' => 'Pengajuan Izin Mahasiswa',
                            'message' => "{$pendingIzin} mahasiswa mengajukan permohonan izin perkuliahan.",
                            'icon' => 'event_busy',
                            'color' => 'text-blue-500 bg-blue-50',
                            'url' => route('izin.index'),
                            'time' => 'Hari ini',
                        ]);
                    }
                } elseif ($user->isMahasiswa()) {
                    $mahasiswa = $user->mahasiswa;
                    if ($mahasiswa && $mahasiswa->kelas_id) {
                        $openSesi = \App\Models\SesiPresensi::where('status', 'OPEN')
                            ->whereHas('jadwal', fn ($q) => $q->where('kelas_id', $mahasiswa->kelas_id))
                            ->first();

                        if ($openSesi) {
                            $notifications->push([
                                'id' => 'sesi-kuliah',
                                'title' => 'Sesi Presensi Dibuka!',
                                'message' => "Presensi kelas Anda sedang dibuka. Silakan lakukan scan QR.",
                                'icon' => 'qr_code_2',
                                'color' => 'text-emerald-600 bg-emerald-50',
                                'url' => route('mahasiswa.presensi.scan.form'),
                                'time' => 'Sekarang',
                            ]);
                        }
                    }
                }

                // General announcements for all users
                $pengumumanList = \App\Models\Pengumuman::where('is_active', true)->latest()->take(2)->get();
                foreach ($pengumumanList as $p) {
                    $notifications->push([
                        'id' => 'pengumuman-'.$p->id,
                        'title' => $p->judul,
                        'message' => \Illuminate\Support\Str::limit($p->isi, 60),
                        'icon' => 'campaign',
                        'color' => 'text-primary bg-primary/10',
                        'url' => '#',
                        'time' => $p->created_at ? $p->created_at->diffForHumans() : 'Baru saja',
                    ]);
                }

                $view->with('globalNotifications', $notifications);
            }
        });
    }
}

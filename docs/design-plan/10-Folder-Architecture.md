# SIABSEN Codebase Folder Architecture

```
siabsen/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   ├── DosenController.php
│   │   │   ├── JadwalController.php
│   │   │   ├── KalenderAkademikController.php
│   │   │   ├── KelasController.php
│   │   │   ├── KomplainPresensiController.php
│   │   │   ├── MahasiswaController.php
│   │   │   ├── MataKuliahController.php
│   │   │   ├── PengajuanIzinController.php
│   │   │   ├── PengumumanController.php
│   │   │   ├── PresensiController.php
│   │   │   ├── ProdiController.php
│   │   │   ├── ProfileController.php
│   │   │   ├── SesiPresensiController.php
│   │   │   └── UserController.php
│   │   └── Requests/
│   │       └── ProfileUpdateRequest.php
│   └── Models/
│       ├── ActivityLog.php
│       ├── Dosen.php
│       ├── Jadwal.php
│       ├── KalenderAkademik.php
│       ├── Kelas.php
│       ├── KomplainPresensi.php
│       ├── Mahasiswa.php
│       ├── MataKuliah.php
│       ├── PengajuanIzin.php
│       ├── Pengumuman.php
│       ├── Presensi.php
│       ├── Prodi.php
│       ├── SesiPresensi.php
│       └── User.php
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 2026_07_01_070225_create_kelas_table.php
│   │   ├── 2026_07_01_070225_create_mata_kuliah_table.php
│   │   ├── 2026_07_01_070226_create_dosen_table.php
│   │   ├── 2026_07_01_070226_create_mahasiswa_table.php
│   │   ├── 2026_07_01_070227_create_jadwal_table.php
│   │   ├── 2026_07_01_070227_create_sesi_presensi_table.php
│   │   ├── 2026_07_01_070228_create_presensi_table.php
│   │   ├── 2026_07_01_140333_create_pengumumen_table.php
│   │   ├── 2026_07_01_140334_create_komplain_presensis_table.php
│   │   ├── 2026_07_01_140334_create_pengajuan_izins_table.php
│   │   ├── 2026_07_01_140335_create_kalender_akademiks_table.php
│   │   ├── 2026_07_23_000000_create_activity_logs_table.php
│   │   ├── 2026_07_23_000001_create_prodi_table.php
│   │   └── 2026_07_23_000002_add_prodi_id_to_kelas_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── DummyDataSeeder.php
│       ├── KalenderAkademikSeeder.php
│       ├── KelasSeeder.php
│       ├── MataKuliahSeeder.php
│       ├── PengumumanSeeder.php
│       ├── ProdiSeeder.php
│       └── UserSeeder.php
├── public/
│   ├── favicon.ico
│   ├── favicon.png
│   ├── images/
│   │   ├── avatars/
│   │   │   ├── admin.jpg
│   │   │   ├── dosen.jpg
│   │   │   └── mahasiswa.jpg
│   │   └── logo.jpg
│   └── storage -> ../storage/app/public
├── resources/
│   └── views/
│       ├── components/
│       ├── layouts/
│       │   ├── app.blade.php
│       │   └── guest.blade.php
│       ├── modules/
│       │   └── Academic/
│       │       ├── dashboards/
│       │       ├── dosen/
│       │       ├── izin/
│       │       ├── jadwal/
│       │       ├── kalender/
│       │       ├── kelas/
│       │       ├── komplain/
│       │       ├── mahasiswa/
│       │       ├── mata_kuliah/
│       │       ├── pengumuman/
│       │       ├── presensi/
│       │       ├── prodi/
│       │       ├── sesi_presensi/
│       │       └── users/
│       ├── profile/
│       │   ├── edit.blade.php
│       │   └── partials/
│       │       ├── delete-user-form.blade.php
│       │       ├── update-password-form.blade.php
│       │       └── update-profile-information-form.blade.php
│       └── welcome.blade.php
└── routes/
    ├── auth.php
    └── web.php
```

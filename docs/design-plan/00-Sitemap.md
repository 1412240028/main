# SIABSEN Sitemap & Navigation Architecture

> **Project:** SIABSEN (Sistem Informasi Presensi Mahasiswa - UNIROW)
> **Version:** 2.0 (Material 3 + Prodi & User Avatar Integrated)
> **Last Updated:** 23 Juli 2026

---

## 🧭 Public Pages
- `/` - **Welcome / Landing Page** (Hero section, live roster animation, 6 fitur utama, footer)
- `/login` - **Auth Login Page** (Split screen M3 layout, login form)

---

## 👤 Authenticated Common Routes
- `/dashboard` - **Role Redirector** (Arahkan otomatis ke `/admin/dashboard`, `/dosen/dashboard`, atau `/mahasiswa/dashboard`)
- `/profile` - **Profile & Security Settings** (Tabbed navigation: Info Profil & Avatar 48px, Keamanan & Password, Hapus Akun)

---

## 🛡️ Admin Module (`/admin/*` or Role Admin)
- `/admin/dashboard` - **Dashboard Utama Admin** (4 Stat Cards, Activity Log, Widget Perizinan & Komplain)
- `/prodi` - **Manajemen Program Studi** (Index, Create, Edit, Show detail kelas)
- `/kelas` - **Manajemen Kelas** (Index dengan filter Prodi, Create, Edit, Show detail)
- `/mata_kuliah` - **Manajemen Mata Kuliah** (Grid Card view, Create, Edit, SKS badge)
- `/dosen` - **Manajemen Dosen** (Index dengan search & avatar, Create, Edit, Show detail, Delete modal)
- `/mahasiswa` - **Manajemen Mahasiswa** (Index dengan filter Kelas/Prodi, Create, Edit, Show detail, Delete modal)
- `/admin/users` - **Manajemen Pengguna** (Index dengan filter Role, Create + Avatar upload, Edit + Avatar upload, Delete)
- `/admin/jadwal` - **Manajemen Jadwal Kuliah** (Weekly Timetable Grid & List view, Create, Edit, Show)
- `/admin/presensi/rekap` - **Rekap & Ekspor Presensi** (Filter status/periode, Stat counters, Unduh PDF & Excel)
- `/admin/pengumuman` - **Manajemen Pengumuman** (CRUD Pengumuman Pinned/Active)
- `/admin/kalender` - **Manajemen Kalender Akademik** (CRUD Agenda & Kegiatan Kampus)

---

## 👨‍🏫 Dosen Module (`/dosen/*`)
- `/dosen/dashboard` - **Dashboard Dosen** (Widget Jadwal Hari Ini, Buka Sesi 1-Klik, Sesi Aktif, Tracker Izin)
- `/dosen/sesi_presensi` - **Manajemen Sesi Presensi** (Index, Create Sesi Pertemuan)
- `/dosen/sesi_presensi/{id}` - **Proyektor Layar QR Code** (QR Code besar, rotasi token 15s AJAX, live attendee count, Mark Alpha)

---

## 🎓 Mahasiswa Module (`/mahasiswa/*`)
- `/mahasiswa/dashboard` - **Dashboard Mahasiswa** (Counter status presensi, Gauge persentase hadir, Timeline presensi, Pengumuman)
- `/mahasiswa/presensi/scan` - **Scanner QR Presensi** (Kamera pemindai HTML5, Geofencing radius 500m, Input Token Manual)
- `/mahasiswa/presensi/history` - **Riwayat Presensi** (Daftar histori kehadiran per sesi & mata kuliah)

---

## ✉️ Services & Support Routes (All Roles)
- `/izin` - **Pengajuan Surat Izin / Sakit** (Index list status, Form upload dropzone berkas dokter)
- `/komplain` - **Komplain Presensi** (Index tiket aduan, Form buat tiket komplain rujukan sesi)

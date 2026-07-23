# SIABSEN - Project Overview

> **Aplikasi Presensi Mahasiswa Berbasis QR Code Dinamis & Geofencing**
> **Kampus:** Universitas PGRI Ronggolawe (UNIROW) Tuban
> **Stack Utama:** Laravel, Blade, Tailwind CSS, Alpine.js, MySQL
> **Design Standard:** Material 3 (M3) Design System

---

## 📌 Ringkasan Eksekutif
SIABSEN adalah platform manajemen presensi akademik terpadu yang dirancang khusus untuk lingkungan perguruan tinggi UNIROW Tuban. Platform ini menggantikan sistem absensi manual kertas dengan teknologi **Pemindai QR Code Dinamis** (rotasi token setiap 15 detik), **Geofencing GPS**, serta dashboard analitik statistik kehadiran real-time bagi Admin, Dosen, dan Mahasiswa.

---

## ✨ Fitur Utama Terimplementasi (Production-Ready)
1. **Multirole Authentication & Control**:
   - Hak akses terpisah untuk Admin, Dosen, dan Mahasiswa.
   - Akun demo instant login (`admin@admin.com`, `dosen@dosen.com`, `mhs@mhs.com`).
2. **Management Master Data Akademik**:
   - **Program Studi (Prodi)**: Manajemen data prodi (TIF, SI, TM, TE, PGSD, HKM, MNJ, AKT).
   - **Kelas & Format TIF**: Manajemen kelas terikat Prodi dengan format standar `TIF24A`, `TIF24B`.
   - **Mata Kuliah & Jadwal Grid**: Tampilan *Weekly Timetable Grid* (Senin-Sabtu) + List View.
   - **Dosen & Mahasiswa**: Manajemen profil, NIM/NIDN, avatar foto, dan modal hapus aman.
   - **Users & Avatar Upload**: Upload foto avatar custom (`48px x 48px`) dengan preview instan.
3. **Core Engine Sesi Presensi & QR Code**:
   - **Full Screen Projector QR**: Layar proyektor QR Code dinamis dengan rotasi token 15s AJAX & counter kehadiran live.
   - **Kamera Scanner & Geofencing**: Pemindai QR kamera HTML5 + radar status radius lokasi GPS 500m + pengetikan token manual fallback.
4. **Perizinan & Komplain Tiket**:
   - **Surat Izin / Sakit**: Form dropzone unggah foto/PDF bukti dokter + tracker status.
   - **Komplain Presensi**: Sistem tiket aduan rujukan sesi presensi.
5. **Rekapitulasi & Ekspor Laporan**:
   - Filter data presensi per periode/kelas/status.
   - Ekspor laporan bersertifikat sekali klik dalam format PDF (`dompdf`) dan Excel.

# SIABSEN - Feature Implementation & Future Roadmap

> **Status:** Production Release v2.0
> **Last Updated:** 23 Juli 2026

---

## ✅ Completed Features (v2.0 Status: Production Ready)

| Feature | Scope | Status | Notes |
| :--- | :--- | :---: | :--- |
| **Material 3 Design System** | Modern UI/UX, tokens, fonts, responsive cards | ✅ Completed | Palet `#005e57`, Figtree + JetBrains Mono |
| **Program Studi (Prodi)** | Master data prodi, kode, jenjang, relasi kelas | ✅ Completed | 8 Prodi utama UNIROW (TIF, SI, TM, TE, HKM, dll) |
| **User Avatar Photo Upload** | Upload foto profil, preview live, hapus foto, ringkasan 48px | ✅ Completed | Dukungan format JPG, PNG, WEBP max 2MB |
| **Format Kelas TIF** | Penamaan kelas akademik standar | ✅ Completed | Menggunakan format `TIF24A`, `TIF24B`, `SI24A` |
| **Proyektor Layar QR Code** | QR Code dinamis rotasi token 15s AJAX | ✅ Completed | Mode Full Screen untuk Dosen dengan live attendee count |
| **Scanner QR & Geofencing** | Kamera pemindai HTML5 + Radar GPS 500m radius | ✅ Completed | Dilengkapi tab pengetikan token 12-char manual |
| **Timetable Grid View** | Grid jadwal kuliah mingguan (Senin-Sabtu) | ✅ Completed | Switcher antara Grid View dan List View |
| **Layanan Perizinan** | Upload surat dokter dropzone + tracker status | ✅ Completed | Pengajuan Izin/Sakit Mahasiswa & approval Admin |
| **Komplain Presensi** | Sistem tiket aduan presensi | ✅ Completed | Resolusi tiket aduan presensi mahasiswa |
| **Rekap & Ekspor Laporan** | Statistik presensi, ekspor PDF & Excel | ✅ Completed | Unduh PDF (`dompdf`) dan Excel sekali klik |
| **Activity Logging** | Audit trail & log aktivitas user | ✅ Completed | Pencatatan aksi pengguna sistem & IP address |

---

## 🔮 Future Enhancements (Planned v3.0)

1. **Integrasi Single Sign-On (SSO Kampus)**:
   - Integrasi autentikasi akun Google Workspace Student (`@student.unirow.ac.id`) & Dosen.
2. **Push Notifications & Reminders (PWA / FCM)**:
   - Pengiriman notifikasi pengingat perkuliahan & pembukaan sesi presensi via Firebase Cloud Messaging.
3. **PWA (Progressive Web App)**:
   - Dukungan offline caching dan installable web app pada perangkat smartphone mahasiswa & dosen.
4. **Machine Learning Attendance Analytics**:
   - Analisis otomatis risiko ketidakhadiran mahasiswa berdasarkan tren presensi bulanan.

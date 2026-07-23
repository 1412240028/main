# Future Enhancement & System Optimization Roadmap

> **Project Name:** SIABSEN (Sistem Informasi Absensi Mahasiswa)
>
> **Document Version:** 1.0
>
> **Status:** Approved / Specification
>
> **Last Updated:** 23 Juli 2026

---

## 📌 1. Pendahuluan & Tujuan Document

Dokumen ini disusun sebagai acuan teknis dan panduan pengembangan lanjutan (*Roadmap*) untuk meningkatkan kualitas sistem **SIABSEN** dari versi MVP menuju sistem skala enterprise (*Enterprise-Grade System*). 

Fokus pembaruan mencakup empat pilar utama:
1. **Keamanan & Validasi Presensi (Security & Anti-Fraud)**
2. **Pengalaman Pengguna & Antarmuka (UI/UX & Real-time Frontend)**
3. **Arsitektur Backend & Kualitas Kode (Clean Architecture & Performance)**
4. **Logika Bisnis Akademik (Academic Rules Engine)**

---

## 🗺️ 2. Matrix Prioritas Pengembangan

| Fase | Fitur / Pembaruan | Komponen | Tingkat Kesulitan | Prioritas |
| :--- | :--- | :--- | :--- | :--- |
| **Fase 1** | In-App HTML5 Camera QR Scanner | Frontend / JS | Sedang | 🔥 High |
| **Fase 1** | Dynamic QR & Live Polling Dashboard | Backend + Frontend | Rendah | 🔥 High |
| **Fase 2** | Validasi Geolocation (GPS Geofencing) | Backend + Frontend | Sedang | ⚡ Medium |
| **Fase 2** | Peringatan Ambang Batas Kehadiran (<75%) | Backend Engine | Rendah | ⚡ Medium |
| **Fase 3** | Refactoring Service Layer & Form Requests | Backend Codebase | Sedang | 🟢 Normal |
| **Fase 3** | Audit Log & History Perubahan Status | Backend DB | Sedang | 🟢 Normal |
| **Fase 4** | Visual Analytics & Dashboard Charts | Frontend Blade/JS | Rendah | 🟢 Normal |

---

## 🎯 3. Spesifikasi Rinci Pembaruan (Detailed Specifications)

### 3.1 In-App HTML5 Camera QR Scanner
- **Deskripsi**: Memungkinkan mahasiswa memindai QR Code langsung menggunakan kamera perangkat (HP/Laptop) via browser tanpa mengunduh aplikasi pihak ketiga atau mengetik token secara manual.
- **Teknologi**: Pustaka JavaScript [`html5-qrcode`](https://github.com/mebjas/html5-qrcode).
- **Spesifikasi Teknis**:
  - Halaman `mahasiswa/presensi/scan` dilengkapi viewport kamera interaktif.
  - Memiliki fitur pemindah kamera (Depan / Belakang).
  - Mengirimkan hasil scan token secara langsung melalui AJAX request.
  - Memberikan umpan balik visual (*haptic feedback* / suara beeper / alert modal) saat scan berhasil.

---

### 3.2 Dynamic QR & Live Polling Dashboard Dosen
- **Deskripsi**: Menjadikan tampilan QR Code dosen selalu segar dan interaktif.
- **Spesifikasi Teknis**:
  - **Rotasi Token**: Token QR dapat diperbarui otomatis tiap interval tertentu (misal: 15-30 detik) atau via tombol rotasi manual.
  - **Live Table Update**: Menggunakan AJAX Polling / Fetch API untuk memperbarui daftar mahasiswa yang baru saja presensi tanpa perlu me-reload halaman dosen.

---

### 3.3 Validasi Geolocation (GPS Geofencing)
- **Deskripsi**: Mencegah kecurangan presensi dari luar area kelas/kampus.
- **Spesifikasi Teknis**:
  - Menggunakan HTML5 Geolocation API (`navigator.geolocation`).
  - Mengirimkan koordinat `latitude` dan `longitude` bersamaan dengan token presensi.
  - Backend menghitung jarak menggunakan rumus **Haversine Formula**:
    $$d = 2r \arcsin\left(\sqrt{\sin^2\left(\frac{\Delta \phi}{2}\right) + \cos(\phi_1)\cos(\phi_2)\sin^2\left(\frac{\Delta \lambda}{2}\right)}\right)$$
  - Jika jarak > radius maksimal (misal: 50 meter dari titik gedung kelas), presensi akan ditolak dengan pesan error *"Anda berada di luar lokasi kelas"*.

---

### 3.4 Peringatan Ambang Batas Kehadiran (<75%)
- **Deskripsi**: Menegakkan aturan akademik perkuliahan terkait kelayakan mengikuti Ujian Akhir Semester (UAS).
- **Spesifikasi Teknis**:
  - Penambahan rumus persentase kehadiran:
    $$\text{Persentase} = \left( \frac{\text{Total Hadir} + \text{Terlambat}}{\text{Total Sesi Berjalan}} \right) \times 100\%$$
  - Mahasiswa dengan persentase $< 75\%$ diberi indikator peringatan berwarna merah (*"Cemas / Berpotensi Tidak Boleh Ikut UAS"*).
  - Admin & Dosen mendapatkan filter khusus untuk melihat daftar mahasiswa berisiko tinggi.

---

### 3.5 Refactoring Service Layer & Form Requests
- **Deskripsi**: Meningkatkan kerapian dan keterawatan kode backend sesuai standar SOLID & Clean Architecture.
- **Perubahan Structure**:
  - Form Requests: `App\Http\Requests\StoreSesiPresensiRequest`, `App\Http\Requests\ScanPresensiRequest`, `App\Http\Requests\StorePengajuanIzinRequest`.
  - Services: `App\Services\PresensiService`, `App\Services\QrCodeService`, `App\Services\ReportService`.

---

### 3.6 Audit Log & History Perubahan Data
- **Deskripsi**: Mencatat jejak digital atas setiap perubahan data penting.
- **Skema Database Baru (`activity_logs`)**:
  - `id` (PK)
  - `user_id` (FK to users)
  - `action` (string: CREATE, UPDATE, DELETE, OVERRIDE_PRESENSI)
  - `description` (text)
  - `ip_address` (string)
  - `user_agent` (string)
  - `created_at` (timestamp)

---

## 🚀 4. Langkah Pelaksanaan Next Steps

1. **Rilis Fase 1**: Implementasi In-App HTML5 Camera Scanner pada Mahasiswa.
2. **Rilis Fase 2**: Penerapan Geolocation GPS Check & Rule Kehadiran <75%.
3. **Rilis Fase 3**: Refactoring Backend Code & Penguatan Audit Log.

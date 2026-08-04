# 🎓 SIABSEN - Sistem Presensi Mahasiswa Berbasis QR Code Dinamis & Geofencing

> **Universitas PGRI Ronggolawe (UNIROW) Tuban**  
> *Platform Presensi Akademik Terpadu dengan Pemindai QR Dynamic 15 Detik, Validasi Lokasi Geofencing GPS, dan Dashboard Analitik Real-Time.*

---

## 📌 Ringkasan Proyek

**SIABSEN** adalah aplikasi manajemen presensi perkuliahan modern yang dibangun menggunakan framework **Laravel**. Sistem ini dirancang untuk menggantikan presensi manual berbasis kertas di lingkungan kampus UNIROW Tuban dengan teknologi modern:

1. **Pemindai QR Code Dinamis**: Rotasi token otomatis setiap 15 detik untuk mencegah kecurangan titip absen.
2. **Geofencing GPS**: Validasi lokasi mahasiswa saat melakukan pemindaian (radius maksimal 500 meter dari ruang kelas/kampus).
3. **Multi-Role Authentication**: Akses khusus berjenjang untuk **Admin**, **Dosen**, dan **Mahasiswa**.
4. **Manajemen Perizinan & Rekap Laporan**: Fitur pengajuan surat sakit/izin dengan bukti dokumen dan cetak rekapitulasi nilai presensi berbasis PDF / Excel.

---

## 📚 Dokumentasi Proyek

Dokumentasi lengkap mengenai arsitektur, basis data, panduan desain UI/UX, dan alur sistem dapat diakses melalui **[SIABSEN Documentation Hub](docs/README.md)**:

- 📋 **[Persyaratan Produk (Requirements)](docs/01-requirements/)**: PRD, SRS, Business Rules, User Persona, dan Roadmap.
- 🏛️ **[Arsitektur & Desain Sistem](docs/02-architecture-and-design/)**: Project Overview, User Flow, Use Case, Sequence & Activity Diagram.
- 🗄️ **[Basis Data (Database)](docs/03-database/)**: ERD, Data Dictionary, dan File Management Structure (FMS).
- 🎨 **[UI / UX Design System](docs/04-ui-ux/)**: Sitemap, Low-Fidelity Wireframes, Material 3 Design System, dan Styling Progress.
- 💡 **[Feature Plans](docs/05-feature-plans/)**: Rencana implementasi fitur kustom (seperti User Avatar).

---

## 🛠️ Stack Teknologi

- **Framework**: [Laravel 11.x](https://laravel.com)
- **Language**: PHP 8.2+
- **Front-End & Templating**: Blade Template Engine, Alpine.js
- **Styling**: Tailwind CSS (Material 3 Custom System)
- **Database**: MySQL / MariaDB
- **Export Engine**: `dompdf` (PDF) & `maatwebsite/excel` (Excel)

---

## ⚡ Panduan Instalasi Lokal

### 1. Prasyarat
- PHP >= 8.2
- Composer
- Node.js & NPM
- Database MySQL / MariaDB (mis. Laragon / XAMPP)

### 2. Langkah Instalasi

```bash
# 1. Clone repositori
git clone https://github.com/username/siabsen.git
cd siabsen

# 2. Install dependensi PHP & JavaScript
composer install
npm install

# 3. Salin file konfigurasi .env
cp .env.example .env

# 4. Generate Application Key
php artisan key:generate

# 5. Konfigurasi database di file .env
# DB_DATABASE=siabsen
# DB_USERNAME=root
# DB_PASSWORD=

# 6. Jalankan Migrasi & Seeder Data Awal
php artisan migrate --seed

# 7. Jalankan Server Lokal & Asset Bundler
npm run dev
php artisan serve
```

---

## 🔑 Akun Demo Instant Login

| Peran (Role) | Email | Password |
| :--- | :--- | :--- |
| 🛡️ **Admin** | `admin@admin.com` | `password` |
| 👨‍🏫 **Dosen** | `dosen@dosen.com` | `password` |
| 🎓 **Mahasiswa** | `mhs@mhs.com` | `password` |

---

## 📄 Lisensi

Proyek ini dikembangkan untuk lingkungan akademik UNIROW Tuban di bawah lisensi [MIT License](LICENSE).

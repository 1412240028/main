# 📚 SIABSEN Documentation Hub

Selamat datang di **Pusat Dokumentasi Resmi SIABSEN** (Sistem Informasi Presensi Mahasiswa Berbasis QR Code Dinamis & Geofencing) — Universitas PGRI Ronggolawe (UNIROW) Tuban.

Seluruh dokumentasi teknis, spesifikasi kebutuhan, arsitektur sistem, basis data, hingga panduan UI/UX dikelompokkan ke dalam kategori terstruktur di bawah ini.

---

## 🗺️ Indeks & Navigasi Dokumentasi

### 📋 1. Requirements & Product Planning (`01-requirements/`)
Dokumen yang mendefinisikan visi, tujuan, spesifikasi kebutuhan produk, serta aturan bisnis sistem SIABSEN.

| Dokumen | Deskripsi |
| :--- | :--- |
| 📄 [01-Product-Vision.md](./01-requirements/01-Product-Vision.md) | Visi produk, tujuan strategis, dan keunggulan utama SIABSEN. |
| 📄 [02-PRD.md](./01-requirements/02-PRD.md) | *Product Requirements Document*: Kebutuhan produk dan batasan fitur. |
| 📄 [03-SRS.md](./01-requirements/03-SRS.md) | *Software Requirements Specification*: Kebutuhan fungsional dan non-fungsional. |
| 📄 [04-Business-Rules.md](./01-requirements/04-Business-Rules.md) | Aturan bisnis presensi, geofencing (radius 500m), dan rotasi QR (15 detik). |
| 📄 [05-User-Persona.md](./01-requirements/05-User-Persona.md) | Profil dan kebutuhan pengguna (Admin, Dosen, Mahasiswa). |
| 📄 [06-Future-Enhancement-Roadmap.md](./01-requirements/06-Future-Enhancement-Roadmap.md) | Peta jalan pengembangan fitur SIABSEN di masa mendatang. |

---

### 🏛️ 2. System Architecture & Design (`02-architecture-and-design/`)
Dokumen arsitektur perangkat lunak, perancangan struktur folder, dan pemodelan alur kerja sistem.

| Dokumen | Deskripsi |
| :--- | :--- |
| 📄 [01-Project-Overview.md](./02-architecture-and-design/01-Project-Overview.md) | Ringkasan proyek, tech stack utama (Laravel, Tailwind, Alpine.js), dan fitur utama. |
| 📄 [02-Information-Architecture.md](./02-architecture-and-design/02-Information-Architecture.md) | Struktur hirarki informasi dan navigasi antarmuka. |
| 📄 [03-Folder-Architecture.md](./02-architecture-and-design/03-Folder-Architecture.md) | Standar arsitektur folder dan modularisasi kode Laravel pada SIABSEN. |
| 📄 [04-User-Flow.md](./02-architecture-and-design/04-User-Flow.md) | Alur langkah pengguna untuk presensi, perizinan, dan pembuatan sesi QR. |
| 📄 [05-Use-Case-Specification.md](./02-architecture-and-design/05-Use-Case-Specification.md) | Spesifikasi skenario use case sistem secara detail. |
| 📄 [06-Activity-Diagram.md](./02-architecture-and-design/06-Activity-Diagram.md) | Diagram aktivitas proses bisnis utama sistem presensi. |
| 📄 [07-Sequence-Diagram.md](./02-architecture-and-design/07-Sequence-Diagram.md) | Diagram urutan interaksi antar-objek dan komponen sistem. |

---

### 🗄️ 3. Database & Data Model (`03-database/`)
Dokumen perancangan skema basis data, pemetaan relasi entitas, dan kamus data.

| Dokumen | Deskripsi |
| :--- | :--- |
| 📄 [01-ERD.md](./03-database/01-ERD.md) | *Entity Relationship Diagram*: Struktur tabel dan relasi data SIABSEN. |
| 📄 [02-FMS.md](./03-database/02-FMS.md) | *File Management Structure*: Skema penyimpanan file fisik (avatar, bukti izin). |
| 📄 [03-Data-Dictionary.md](./03-database/03-Data-Dictionary.md) | Kamus data rinci (tipe data, nullability, constraint tabel). |

---

### 🎨 4. UI / UX & Design System (`04-ui-ux/`)
Panduan desain antarmuka, sitemap aplikasi, wireframe, dan peta status perwajahan.

| Dokumen | Deskripsi |
| :--- | :--- |
| 📄 [01-Sitemap.md](./04-ui-ux/01-Sitemap.md) | Struktur sitemap seluruh halaman per peran (Admin, Dosen, Mahasiswa). |
| 📄 [02-Wireframe-Low-Fidelity.md](./04-ui-ux/02-Wireframe-Low-Fidelity.md) | Tata letak awal dan konsep visual antarmuka aplikasi. |
| 📄 [03-Design-System.md](./04-ui-ux/03-Design-System.md) | Standar desain visual (Material 3, token warna, tipografi, komponen Tailwind). |
| 📄 [04-Page-Styling-Map.md](./04-ui-ux/04-Page-Styling-Map.md) | Peta status migrasi styling halaman ke Design System kustom. |

---

### 💡 5. Feature Plans (`05-feature-plans/`)
Dokumen rencana implementasi dan spesifikasi rinci fitur-fitur spesifik.

| Dokumen | Deskripsi |
| :--- | :--- |
| 📄 [01-User-Avatar-Profile-Feature-Plan.md](./05-feature-plans/01-User-Avatar-Profile-Feature-Plan.md) | Spesifikasi teknis & rencana implementasi fitur upload & kelola foto profil/avatar. |

---

### 🎨 6. Assets & Diagrams (`assets/`)
File mentah diagram untuk pengeditan visual lebih lanjut.

| Berkas | Deskripsi |
| :--- | :--- |
| 📐 [SIABSEN-ERD.drawio](./assets/SIABSEN-ERD.drawio) | File mentah diagram ERD format Draw.io. |

---

## 🛠️ Stack Teknologi Proyek
- **Framework Back-End**: Laravel 11.x (PHP 8.2+)
- **Front-End & UI**: Blade Template, Tailwind CSS, Alpine.js
- **Design System**: Custom Material 3 (M3) System
- **Database**: MySQL / MariaDB
- **Ekspor Laporan**: Dompdf & Maatwebsite Excel

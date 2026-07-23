# Data Dictionary - SIABSEN Database Schema

> **Database:** `siabsen` (MySQL 8.0)
> **Engine:** InnoDB | **Charset:** utf8mb4_unicode_ci
> **Last Updated:** 23 Juli 2026

---

## 1. Table: `users`
| Column | Type | Nullable | Default | Description |
| :--- | :--- | :---: | :--- | :--- |
| `id` | BIGINT PK AUTO_INCREMENT | No | - | ID Unik User |
| `name` | VARCHAR(255) | No | - | Nama Lengkap User |
| `email` | VARCHAR(255) UNIQUE | No | - | Alamat Email Login |
| `email_verified_at`| TIMESTAMP | Yes | NULL | Timestamp Verifikasi Email |
| `password` | VARCHAR(255) | No | - | Password Hash Bcrypt |
| `role` | ENUM('admin','dosen','mahasiswa') | No | - | Peranan Pengguna |
| `avatar` | VARCHAR(255) | Yes | NULL | Relative Path Foto Profil Avatar |
| `remember_token` | VARCHAR(100) | Yes | NULL | Token Remember Me |
| `created_at` | TIMESTAMP | Yes | NULL | Waktu Dibuat |
| `updated_at` | TIMESTAMP | Yes | NULL | Waktu Diperbarui |

---

## 2. Table: `prodi`
| Column | Type | Nullable | Default | Description |
| :--- | :--- | :---: | :--- | :--- |
| `id` | BIGINT PK AUTO_INCREMENT | No | - | ID Unik Program Studi |
| `kode_prodi` | VARCHAR(10) UNIQUE | No | - | Kode Singkat Prodi (e.g. TIF, SI, HKM) |
| `nama_prodi` | VARCHAR(100) | No | - | Nama Lengkap Program Studi |
| `jenjang` | VARCHAR(5) | No | 'S1' | Jenjang Pendidikan (S1, S2, D3, D4) |
| `status` | BOOLEAN | No | true | Status Keaktifan Prodi |
| `created_at` | TIMESTAMP | Yes | NULL | Waktu Dibuat |
| `updated_at` | TIMESTAMP | Yes | NULL | Waktu Diperbarui |
| `deleted_at` | TIMESTAMP | Yes | NULL | Soft Delete Timestamp |

---

## 3. Table: `kelas`
| Column | Type | Nullable | Default | Description |
| :--- | :--- | :---: | :--- | :--- |
| `id` | BIGINT PK AUTO_INCREMENT | No | - | ID Unik Kelas |
| `prodi_id` | BIGINT FK | Yes | NULL | Foreign Key ke `prodi.id` |
| `nama_kelas` | VARCHAR(50) | No | - | Nama Kelas (e.g. TIF24A, TIF24B) |
| `angkatan` | YEAR | No | - | Tahun Angkatan Kelas |
| `kapasitas` | INT | No | 40 | Kapasitas Maksimal Mahasiswa |
| `status` | BOOLEAN | No | true | Status Keaktifan Kelas |
| `created_at` | TIMESTAMP | Yes | NULL | Waktu Dibuat |
| `updated_at` | TIMESTAMP | Yes | NULL | Waktu Diperbarui |
| `deleted_at` | TIMESTAMP | Yes | NULL | Soft Delete Timestamp |

---

## 4. Table: `mahasiswa`
| Column | Type | Nullable | Default | Description |
| :--- | :--- | :---: | :--- | :--- |
| `id` | BIGINT PK AUTO_INCREMENT | No | - | ID Unik Mahasiswa |
| `user_id` | BIGINT FK UNIQUE | No | - | Foreign Key ke `users.id` |
| `kelas_id` | BIGINT FK | Yes | NULL | Foreign Key ke `kelas.id` |
| `nim` | VARCHAR(20) UNIQUE | No | - | Nomor Induk Mahasiswa |
| `nama` | VARCHAR(255) | No | - | Nama Lengkap Mahasiswa |
| `jenis_kelamin` | ENUM('L','P') | No | - | Jenis Kelamin (Laki-laki/Perempuan) |
| `tanggal_lahir` | DATE | Yes | NULL | Tanggal Lahir |
| `no_hp` | VARCHAR(20) | Yes | NULL | Nomor Telepon / WhatsApp |
| `alamat` | TEXT | Yes | NULL | Alamat Domisili |
| `angkatan` | YEAR | No | - | Tahun Masuk Kuliah |
| `created_at` | TIMESTAMP | Yes | NULL | Waktu Dibuat |
| `updated_at` | TIMESTAMP | Yes | NULL | Waktu Diperbarui |
| `deleted_at` | TIMESTAMP | Yes | NULL | Soft Delete Timestamp |

---

## 5. Table: `dosen`
| Column | Type | Nullable | Default | Description |
| :--- | :--- | :---: | :--- | :--- |
| `id` | BIGINT PK AUTO_INCREMENT | No | - | ID Unik Dosen |
| `user_id` | BIGINT FK UNIQUE | No | - | Foreign Key ke `users.id` |
| `nidn` | VARCHAR(20) UNIQUE | No | - | Nomor Induk Dosen Nasional |
| `nama` | VARCHAR(255) | No | - | Nama Lengkap & Gelar |
| `jenis_kelamin` | ENUM('L','P') | No | - | Jenis Kelamin |
| `no_hp` | VARCHAR(20) | Yes | NULL | Nomor Telepon |
| `alamat` | TEXT | Yes | NULL | Alamat Domisili |
| `created_at` | TIMESTAMP | Yes | NULL | Waktu Dibuat |
| `updated_at` | TIMESTAMP | Yes | NULL | Waktu Diperbarui |
| `deleted_at` | TIMESTAMP | Yes | NULL | Soft Delete Timestamp |

---

## 6. Table: `mata_kuliah`
| Column | Type | Nullable | Default | Description |
| :--- | :--- | :---: | :--- | :--- |
| `id` | BIGINT PK AUTO_INCREMENT | No | - | ID Unik Mata Kuliah |
| `kode` | VARCHAR(20) UNIQUE | No | - | Kode Mata Kuliah |
| `nama` | VARCHAR(255) | No | - | Nama Mata Kuliah |
| `sks` | INT | No | 3 | Jumlah Bobot SKS |
| `status` | BOOLEAN | No | true | Status Keaktifan |
| `created_at` | TIMESTAMP | Yes | NULL | Waktu Dibuat |
| `updated_at` | TIMESTAMP | Yes | NULL | Waktu Diperbarui |
| `deleted_at` | TIMESTAMP | Yes | NULL | Soft Delete Timestamp |

---

## 7. Table: `jadwal`
| Column | Type | Nullable | Default | Description |
| :--- | :--- | :---: | :--- | :--- |
| `id` | BIGINT PK AUTO_INCREMENT | No | - | ID Unik Jadwal |
| `dosen_id` | BIGINT FK | No | - | Foreign Key ke `dosen.id` |
| `kelas_id` | BIGINT FK | No | - | Foreign Key ke `kelas.id` |
| `mata_kuliah_id` | BIGINT FK | No | - | Foreign Key ke `mata_kuliah.id` |
| `semester` | ENUM('GANJIL','GENAP')| No | 'GANJIL'| Semester Perkuliahan |
| `tahun_ajaran` | VARCHAR(10) | No | - | Tahun Ajaran (e.g. 2024/2025) |
| `hari` | VARCHAR(10) | No | - | Hari Kuliah (Senin - Sabtu) |
| `jam_mulai` | TIME | No | - | Waktu Mulai Perkuliahan |
| `jam_selesai` | TIME | No | - | Waktu Selesai Perkuliahan |
| `ruangan` | VARCHAR(50) | No | - | Kode/Nama Ruangan |
| `status` | BOOLEAN | No | true | Status Keaktifan Jadwal |
| `created_at` | TIMESTAMP | Yes | NULL | Waktu Dibuat |
| `updated_at` | TIMESTAMP | Yes | NULL | Waktu Diperbarui |
| `deleted_at` | TIMESTAMP | Yes | NULL | Soft Delete Timestamp |

---

## 8. Table: `sesi_presensi`
| Column | Type | Nullable | Default | Description |
| :--- | :--- | :---: | :--- | :--- |
| `id` | BIGINT PK AUTO_INCREMENT | No | - | ID Unik Sesi Presensi |
| `jadwal_id` | BIGINT FK | No | - | Foreign Key ke `jadwal.id` |
| `pertemuan_ke` | INT | No | - | Pertemuan Ke (1 - 16) |
| `tanggal` | DATE | No | - | Tanggal Sesi Presensi |
| `token` | VARCHAR(12) | No | - | Token QR Dinamis (Rotasi 15s) |
| `opened_at` | DATETIME | Yes | NULL | Waktu Sesi Dibuka |
| `expired_at` | DATETIME | Yes | NULL | Waktu Expired Token QR |
| `closed_at` | DATETIME | Yes | NULL | Waktu Sesi Ditutup |
| `status` | ENUM('OPEN','CLOSED')| No | 'OPEN' | Status Sesi Presensi |
| `created_at` | TIMESTAMP | Yes | NULL | Waktu Dibuat |
| `updated_at` | TIMESTAMP | Yes | NULL | Waktu Diperbarui |

---

## 9. Table: `presensi`
| Column | Type | Nullable | Default | Description |
| :--- | :--- | :---: | :--- | :--- |
| `id` | BIGINT PK AUTO_INCREMENT | No | - | ID Unik Presensi |
| `sesi_presensi_id` | BIGINT FK | No | - | Foreign Key ke `sesi_presensi.id` |
| `mahasiswa_id` | BIGINT FK | No | - | Foreign Key ke `mahasiswa.id` |
| `status` | ENUM | No | 'HADIR' | Status (HADIR, TERLAMBAT, IZIN, SAKIT, ALPHA) |
| `metode` | ENUM('QR','MANUAL')| No | 'QR' | Metode Presensi |
| `waktu_presensi` | DATETIME | No | - | Timestamp Presensi |
| `catatan` | TEXT | Yes | NULL | Catatan Tambahan |
| `created_at` | TIMESTAMP | Yes | NULL | Waktu Dibuat |
| `updated_at` | TIMESTAMP | Yes | NULL | Waktu Diperbarui |

---

## 10. Table: `pengajuan_izins`
| Column | Type | Nullable | Default | Description |
| :--- | :--- | :---: | :--- | :--- |
| `id` | BIGINT PK AUTO_INCREMENT | No | - | ID Unik Pengajuan Izin |
| `user_id` | BIGINT FK | No | - | Foreign Key ke `users.id` |
| `jenis` | ENUM('IZIN','SAKIT') | No | 'IZIN' | Jenis Perizinan |
| `tanggal_mulai` | DATE | No | - | Tanggal Mulai Izin |
| `tanggal_selesai` | DATE | No | - | Tanggal Selesai Izin |
| `alasan` | TEXT | No | - | Alasan Pengajuan |
| `file_bukti` | VARCHAR(255) | Yes | NULL | Path Berkas Surat Dokter/Bukti |
| `status` | ENUM | No | 'PENDING' | Status (PENDING, APPROVED, REJECTED) |
| `created_at` | TIMESTAMP | Yes | NULL | Waktu Dibuat |
| `updated_at` | TIMESTAMP | Yes | NULL | Waktu Diperbarui |

---

## 11. Table: `komplain_presensis`
| Column | Type | Nullable | Default | Description |
| :--- | :--- | :---: | :--- | :--- |
| `id` | BIGINT PK AUTO_INCREMENT | No | - | ID Unik Komplain Presensi |
| `presensi_id` | BIGINT FK | Yes | NULL | Foreign Key ke `presensi.id` |
| `user_id` | BIGINT FK | No | - | Foreign Key ke `users.id` |
| `subjek` | VARCHAR(255) | No | - | Judul/Subjek Aduan Komplain |
| `pesan` | TEXT | No | - | Rincian Isu Presensi |
| `status` | ENUM | No | 'PENDING' | Status (PENDING, RESOLVED, REJECTED) |
| `balasan` | TEXT | Yes | NULL | Jawaban Solusi dari Admin/Dosen |
| `created_at` | TIMESTAMP | Yes | NULL | Waktu Dibuat |
| `updated_at` | TIMESTAMP | Yes | NULL | Waktu Diperbarui |

---

## 12. Table: `pengumumen`
| Column | Type | Nullable | Default | Description |
| :--- | :--- | :---: | :--- | :--- |
| `id` | BIGINT PK AUTO_INCREMENT | No | - | ID Unik Pengumuman |
| `judul` | VARCHAR(255) | No | - | Judul Pengumuman |
| `konten` | TEXT | No | - | Isi Pesan Pengumuman |
| `is_active` | BOOLEAN | No | true | Status Pin/Aktif Pengumuman |
| `created_at` | TIMESTAMP | Yes | NULL | Waktu Dibuat |
| `updated_at` | TIMESTAMP | Yes | NULL | Waktu Diperbarui |

---

## 13. Table: `kalender_akademiks`
| Column | Type | Nullable | Default | Description |
| :--- | :--- | :---: | :--- | :--- |
| `id` | BIGINT PK AUTO_INCREMENT | No | - | ID Unik Agenda Kalender |
| `judul` | VARCHAR(255) | No | - | Nama Agenda Akademik |
| `tanggal_mulai` | DATE | No | - | Tanggal Mulai Kegiatan |
| `tanggal_selesai` | DATE | No | - | Tanggal Selesai Kegiatan |
| `kategori` | ENUM | No | 'AKADEMIK' | Kategori (LIBUR, UJIAN, KEGIATAN, AKADEMIK) |
| `keterangan` | TEXT | Yes | NULL | Catatan Detail Kegiatan |
| `created_at` | TIMESTAMP | Yes | NULL | Waktu Dibuat |
| `updated_at` | TIMESTAMP | Yes | NULL | Waktu Diperbarui |

---

## 14. Table: `activity_logs`
| Column | Type | Nullable | Default | Description |
| :--- | :--- | :---: | :--- | :--- |
| `id` | BIGINT PK AUTO_INCREMENT | No | - | ID Unik Log Aktivitas |
| `user_id` | BIGINT FK | Yes | NULL | Foreign Key ke `users.id` |
| `action` | VARCHAR(100) | No | - | Jenis Aksi (LOGIN, QR_SCAN, UPDATE_PROFILE) |
| `description` | TEXT | Yes | NULL | Deskripsi Rincian Aktivitas |
| `ip_address` | VARCHAR(45) | Yes | NULL | Alamat IP Perangkat |
| `created_at` | TIMESTAMP | Yes | NULL | Waktu Log Dicatat |
| `updated_at` | TIMESTAMP | Yes | NULL | Waktu Diperbarui |

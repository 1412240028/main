# Entity Relationship Diagram (ERD)

> **Project Name:** SIABSEN (Sistem Informasi Presensi Mahasiswa)
>
> **Version:** 2.0 (Updated with Prodi, Izin, Komplain, Pengumuman, Kalender, Activity Logs)
>
> **Status:** Active Production Model
>
> **Last Updated:** 23 Juli 2026

---

# 1. Overview

Dokumen Entity Relationship Diagram (ERD) ini mendefinisikan struktur basis data SIABSEN beserta seluruh hubungan antar entitas yang aktif digunakan dalam sistem aplikasi web SIABSEN Universitas PGRI Ronggolawe (UNIROW) Tuban.

ERD ini menjadi dasar utama dalam:
- Arsitektur Database MySQL
- Laravel Database Migrations & Seeders
- Eloquent ORM Models & Relationships
- Query Performance & Optimization

---

# 2. Scope & Entitas Sistem

Basis data SIABSEN mencakup 14 entitas utama:

1. **USERS**: Autentikasi dan identitas pengguna (Admin, Dosen, Mahasiswa).
2. **PRODI**: Master Program Studi (Kode, Nama, Jenjang).
3. **KELAS**: Kelompok kelas perkuliahan (Terikat ke Prodi).
4. **MAHASISWA**: Data profil & identitas mahasiswa.
5. **DOSEN**: Data profil & identitas dosen pengajar.
6. **MATA_KULIAH**: Master kurikulum mata kuliah & SKS.
7. **JADWAL**: Alokasi jadwal perkuliahan (Dosen, Kelas, MK, Hari, Jam, Ruangan).
8. **SESI_PRESENSI**: Sesi perkuliahan dengan Token QR dinamis & timer.
9. **PRESENSI**: Catatan kehadiran mahasiswa (Hadir, Terlambat, Izin, Sakit, Alpha).
10. **PENGAJUAN_IZIN**: Permohonan perizinan/sakit mahasiswa beserta bukti berkas.
11. **KOMPLAIN_PRESENSI**: Layanan tiket aduan & penyelesaian komplain presensi.
12. **PENGUMUMAN**: Informasi & pengumuman resmi kampus.
13. **KALENDER_AKADEMIK**: Agenda & jadwal kegiatan akademik.
14. **ACTIVITY_LOGS**: Catatan jejak aktivitas pengguna sistem.

---

# 3. Entity Relationship Diagram (Mermaid)

```mermaid
erDiagram

    USERS {
        BIGINT id PK
        VARCHAR name
        VARCHAR email
        TIMESTAMP email_verified_at
        VARCHAR password
        ENUM role
        VARCHAR avatar
        VARCHAR remember_token
        TIMESTAMP created_at
        TIMESTAMP updated_at
    }

    PRODI {
        BIGINT id PK
        VARCHAR kode_prodi UK
        VARCHAR nama_prodi
        VARCHAR jenjang
        BOOLEAN status
        TIMESTAMP created_at
        TIMESTAMP updated_at
        TIMESTAMP deleted_at
    }

    KELAS {
        BIGINT id PK
        BIGINT prodi_id FK
        VARCHAR nama_kelas
        YEAR angkatan
        INTEGER kapasitas
        BOOLEAN status
        TIMESTAMP created_at
        TIMESTAMP updated_at
        TIMESTAMP deleted_at
    }

    MAHASISWA {
        BIGINT id PK
        BIGINT user_id FK
        BIGINT kelas_id FK
        VARCHAR nim
        VARCHAR nama
        VARCHAR jenis_kelamin
        DATE tanggal_lahir
        VARCHAR no_hp
        TEXT alamat
        YEAR angkatan
        TIMESTAMP created_at
        TIMESTAMP updated_at
        TIMESTAMP deleted_at
    }

    DOSEN {
        BIGINT id PK
        BIGINT user_id FK
        VARCHAR nidn
        VARCHAR nama
        VARCHAR jenis_kelamin
        VARCHAR no_hp
        TEXT alamat
        TIMESTAMP created_at
        TIMESTAMP updated_at
        TIMESTAMP deleted_at
    }

    MATA_KULIAH {
        BIGINT id PK
        VARCHAR kode
        VARCHAR nama
        INTEGER sks
        BOOLEAN status
        TIMESTAMP created_at
        TIMESTAMP updated_at
        TIMESTAMP deleted_at
    }

    JADWAL {
        BIGINT id PK
        BIGINT dosen_id FK
        BIGINT kelas_id FK
        BIGINT mata_kuliah_id FK
        ENUM semester
        VARCHAR tahun_ajaran
        ENUM hari
        TIME jam_mulai
        TIME jam_selesai
        VARCHAR ruangan
        BOOLEAN status
        TIMESTAMP created_at
        TIMESTAMP updated_at
        TIMESTAMP deleted_at
    }

    SESI_PRESENSI {
        BIGINT id PK
        BIGINT jadwal_id FK
        INTEGER pertemuan_ke
        DATE tanggal
        VARCHAR token
        DATETIME opened_at
        DATETIME expired_at
        DATETIME closed_at
        ENUM status
        TIMESTAMP created_at
        TIMESTAMP updated_at
    }

    PRESENSI {
        BIGINT id PK
        BIGINT sesi_presensi_id FK
        BIGINT mahasiswa_id FK
        ENUM status
        ENUM metode
        DATETIME waktu_presensi
        TEXT catatan
        TIMESTAMP created_at
        TIMESTAMP updated_at
    }

    PENGAJUAN_IZIN {
        BIGINT id PK
        BIGINT user_id FK
        ENUM jenis
        DATE tanggal_mulai
        DATE tanggal_selesai
        TEXT alasan
        VARCHAR file_bukti
        ENUM status
        TIMESTAMP created_at
        TIMESTAMP updated_at
    }

    KOMPLAIN_PRESENSI {
        BIGINT id PK
        BIGINT presensi_id FK
        BIGINT user_id FK
        VARCHAR subjek
        TEXT pesan
        ENUM status
        TEXT balasan
        TIMESTAMP created_at
        TIMESTAMP updated_at
    }

    PENGUMUMAN {
        BIGINT id PK
        VARCHAR judul
        TEXT konten
        BOOLEAN is_active
        TIMESTAMP created_at
        TIMESTAMP updated_at
    }

    KALENDER_AKADEMIK {
        BIGINT id PK
        VARCHAR judul
        DATE tanggal_mulai
        DATE tanggal_selesai
        ENUM kategori
        TEXT keterangan
        TIMESTAMP created_at
        TIMESTAMP updated_at
    }

    ACTIVITY_LOGS {
        BIGINT id PK
        BIGINT user_id FK
        VARCHAR action
        TEXT description
        VARCHAR ip_address
        TIMESTAMP created_at
        TIMESTAMP updated_at
    }

    PRODI ||--o{ KELAS : memuat
    USERS ||--|| MAHASISWA : memiliki
    USERS ||--|| DOSEN : memiliki
    KELAS ||--o{ MAHASISWA : berisi

    DOSEN ||--o{ JADWAL : mengajar
    KELAS ||--o{ JADWAL : memiliki
    MATA_KULIAH ||--o{ JADWAL : dijadwalkan

    JADWAL ||--o{ SESI_PRESENSI : memiliki
    SESI_PRESENSI ||--o{ PRESENSI : mencatat
    MAHASISWA ||--o{ PRESENSI : melakukan

    USERS ||--o{ PENGAJUAN_IZIN : mengajukan
    USERS ||--o{ KOMPLAIN_PRESENSI : melaporkan
    PRESENSI ||--o{ KOMPLAIN_PRESENSI : dirujuk
    USERS ||--o{ ACTIVITY_LOGS : mencatat
```

---

# 4. Kardinalitas & Deskripsi Relasi

| Parent Entity | Child Entity | Cardinality | Deskripsi Relasi |
| :--- | :--- | :---: | :--- |
| **Users** | **Mahasiswa** | 1 : 1 | Satu user memegang satu profil mahasiswa |
| **Users** | **Dosen** | 1 : 1 | Satu user memegang satu profil dosen |
| **Prodi** | **Kelas** | 1 : N | Satu Prodi menampung banyak kelas |
| **Kelas** | **Mahasiswa** | 1 : N | Satu kelas berisi banyak mahasiswa |
| **Dosen** | **Jadwal** | 1 : N | Satu dosen mengajar banyak jadwal |
| **Mata Kuliah** | **Jadwal** | 1 : N | Satu mata kuliah dijadwalkan di banyak kelas |
| **Kelas** | **Jadwal** | 1 : N | Satu kelas memiliki banyak jadwal kuliah |
| **Jadwal** | **Sesi Presensi** | 1 : N | Satu jadwal menghasilkan banyak sesi pertemuan |
| **Sesi Presensi** | **Presensi** | 1 : N | Satu sesi presensi mencatat kehadiran banyak mahasiswa |
| **Mahasiswa** | **Presensi** | 1 : N | Satu mahasiswa memiliki banyak riwayat presensi |
| **Users** | **Pengajuan Izin**| 1 : N | User mengajukan banyak surat perizinan |
| **Users** | **Komplain Presensi**| 1 : N | User melaporkan tiket aduan presensi |
| **Presensi** | **Komplain Presensi**| 1 : N | Tiket komplain merujuk ke data presensi terkait |
| **Users** | **Activity Logs**| 1 : N | Sistem mencatat log aktivitas setiap user |

---

# 5. Primary Keys & Foreign Keys

| Tabel | Primary Key | Foreign Keys | References |
| :--- | :--- | :--- | :--- |
| `users` | `id` | - | - |
| `prodi` | `id` | - | - |
| `kelas` | `id` | `prodi_id` | `prodi.id` |
| `mahasiswa` | `id` | `user_id`, `kelas_id` | `users.id`, `kelas.id` |
| `dosen` | `id` | `user_id` | `users.id` |
| `mata_kuliah` | `id` | - | - |
| `jadwal` | `id` | `dosen_id`, `kelas_id`, `mata_kuliah_id` | `dosen.id`, `kelas.id`, `mata_kuliah.id` |
| `sesi_presensi`| `id` | `jadwal_id` | `jadwal.id` |
| `presensi` | `id` | `sesi_presensi_id`, `mahasiswa_id` | `sesi_presensi.id`, `mahasiswa.id` |
| `pengajuan_izins`| `id` | `user_id` | `users.id` |
| `komplain_presensis`| `id` | `presensi_id`, `user_id` | `presensi.id`, `users.id` |
| `pengumumen` | `id` | - | - |
| `kalender_akademiks`| `id` | - | - |
| `activity_logs`| `id` | `user_id` | `users.id` |

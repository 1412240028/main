# 📌 Dokumen Rencana Pengembangan Fitur Foto Profil Pengguna (User Avatar System)

Dokumen ini berisi spesifikasi teknis, standar arsitektur, panduan keamanan, serta peta jalan (*roadmap*) pengembangan fitur **Foto Profil Pengguna (User Avatar System)** pada aplikasi **SIABSEN (UNIROW Tuban)**.

---

## 🎯 1. Tujuan & Latar Belakang

Fitur **User Avatar System** bertujuan untuk memberikan identitas visual yang personal, konsisten, dan profesional bagi seluruh civitas akademika (Admin, Dosen, dan Mahasiswa). 

### Goals Utama:
1. **Identifikasi Visual Cepat**: Memudahkan validasi identitas pengguna pada antarmuka aplikasi (Sidebar, Header, Rekap Presensi, Modul Live Sesi, dan Manajemen User).
2. **Role-Based Fallback Avatar**: Menyediakan foto profil default bawaan untuk masing-masing role (Admin, Dosen, Mahasiswa) agar antarmuka tidak pernah menampilkan *broken image* atau inisial polos yang monoton.
3. **Keamanan & Performa**: Menjamin seluruh berkas foto yang diunggah divalidasi dengan ketat (tipe berkas, ukuran maksimum, kompresi, dan penamaan terenkripsi).

---

## 🎨 2. Avatar Bawaan Berbasis Role (Initial 3 Role Avatars)

Sebagai permulaan (*starter pack*), aplikasi telah menyediakan 3 avatar default resmi yang tersimpan pada direktori `public/images/avatars/`:

| Role | Nama Berkas Asset | Jalur Berkas | Deskripsi Visual |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin.jpg` | `public/images/avatars/admin.jpg` | Potret profesional administrator akademik dengan jas formal & latar bersih |
| **Dosen** | `dosen.jpg` | `public/images/avatars/dosen.jpg` | Potret dosen/pengajar akademik dengan kacamata & ekspresi ramah |
| **Mahasiswa** | `mahasiswa.jpg` | `public/images/avatars/mahasiswa.jpg` | Potret mahasiswa muda kampus UNIROW dengan almamater/jaket mahasiswa |

---

## 🏗️ 3. Arsitektur Data & Model Accessor (`avatar_url`)

### A. Struktur Database
Kolom `avatar` tersimpan pada tabel `users` (tipe: `VARCHAR(255) NULLABLE`):
```sql
ALTER TABLE users ADD COLUMN avatar VARCHAR(255) NULL AFTER role;
```

### B. Smart Model Accessor (`getAvatarUrlAttribute`)
Pada model `App\Models\User`, diimplementasikan logika cerdas untuk menentukan URL avatar:

```php
public function getAvatarUrlAttribute(): string
{
    // 1. Cek apakah user telah mengunggah avatar khusus & berkas ada di storage
    if ($this->avatar && \Illuminate\Support\Facades\Storage::disk('public')->exists($this->avatar)) {
        return asset('storage/' . $this->avatar);
    }

    // 2. Fallback otomatis berdasarkan role pengguna
    $roleAvatar = match ($this->role) {
        'admin' => 'images/avatars/admin.jpg',
        'dosen' => 'images/avatars/dosen.jpg',
        default => 'images/avatars/mahasiswa.jpg',
    };

    return asset($roleAvatar);
}
```

---

## 🛡️ 4. Spesifikasi Teknis & Standar Keamanan Upload

### A. Aturan Validasi Form Update Foto Profil
- **Tipe MIME Diizinkan**: `image/jpeg`, `image/png`, `image/webp`
- **Ukuran Maksimum**: `2048 KB (2 MB)`
- **Dimensi Direkomendasikan**: `400 x 400 pixel` (Aspect Ratio `1:1`)

### B. Alur Pemrosesan Berkas (Upload Flow)
```mermaid
flowchart TD
    A[Pengguna Memilih Foto Profil] --> B[Client-Side Preview Alpine.js]
    B --> C[Submit Form ke ProfileController@updateAvatar]
    C --> D{Validasi MIME & Max 2MB?}
    D -->|Gagal| E[Kembalikan Validation Error]
    D -->|Lolos| F[Hapus Berkas Avatar Lama dari Storage jika ada]
    F --> G[Generate Nama Unik: hash_id.webp/jpg]
    G --> H[Simpan Berkas ke storage/app/public/avatars/]
    H --> I[Update Kolom avatar pada Tabel users]
    I --> J[Kembalikan Response Sukses + Toast Notification]
```

---

## 📌 5. Matriks Integrasi Tampilan UI/UX

Foto profil pengguna diintegrasikan secara menyeluruh pada komponen antarmuka berikut:

| Komponen UI | Lokasi File Blade | Ukuran Display | Efek Visual |
| :--- | :--- | :--- | :--- |
| **Sidebar Navigation** | `resources/views/layouts/app.blade.php` | `w-9 h-9` (36px) | Rounded-full + Ring border `primary/20` |
| **Form Profile Edit** | `resources/views/profile/edit.blade.php` | `w-24 h-24` (96px) | Avatar preview + Dropzone upload + Tombol hapus |
| **Tabel Management Users** | `resources/views/modules/Academic/users/index.blade.php` | `w-10 h-10` (40px) | Avatar thumbnail + Name badge |
| **Kartu Dosen & Mahasiswa**| `modules/Academic/dosen/show.blade.php` | `w-20 h-20` (80px) | Card header profile avatar |
| **Header Sesi QR Presensi** | `modules/Academic/sesi_presensi/show.blade.php` | `w-12 h-12` (48px) | Dosen pengampu avatar badge |

---

## 🚀 6. Peta Jalan Pengembangan (Feature Implementation Roadmap)

```mermaid
timeline
    title Peta Jalan Fitur User Avatar SIABSEN
    Fase 1 (Selesai) : Implementasi 3 Avatar Role Starter Pack : Smart Accessor User avatar_url : Integrasi Sidebar & Top Navbar
    Fase 2 (Berikutnya) : Interactive Dropzone Component : Client-side Image Crop Cropper.js : Upload Profile Photo Form di Profile Page
    Fase 3 (Mendatang) : In-App Webcam Photo Capture : Watermark Stamp NIM/NIDN pada Foto Presensi : Sync Avatar ke Kartu Tanda Mahasiswa (KTM Digital)
```

---

*Dokumen ini dibuat secara resmi sebagai bagian dari dokumentasi pengembang aplikasi SIABSEN (UNIROW Tuban).*

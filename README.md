# Kindred Paws 🐾

Sistem informasi adopsi hewan peliharaan berbasis web yang dibangun menggunakan Laravel. Aplikasi ini memungkinkan calon adopter untuk mencari hewan peliharaan, melihat detail hewan, mengajukan permohonan adopsi, serta memudahkan admin dalam mengelola data hewan dan proses adopsi.

---

## 📋 Deskripsi Proyek

Kindred Paws merupakan platform adopsi hewan yang dirancang untuk menghubungkan hewan yang membutuhkan rumah baru dengan calon pemilik yang bertanggung jawab.

Melalui sistem ini, pengguna dapat:

- Melihat katalog hewan yang tersedia untuk diadopsi.
- Melihat informasi detail hewan.
- Mengajukan permohonan adopsi secara online.
- Melacak status pengajuan adopsi.

Sementara itu, admin dapat:

- Mengelola data hewan.
- Mengelola pengajuan adopsi.
- Menyetujui atau menolak permohonan adopsi.
- Mengelola pengaturan website.

---

# 🚀 Fitur Utama

## Pengunjung

### Beranda
- Menampilkan hewan unggulan.
- Informasi singkat mengenai layanan adopsi.

### Tentang Kami
- Menampilkan profil organisasi atau shelter.

### Katalog Hewan
- Daftar hewan yang tersedia.
- Filter berdasarkan jenis hewan.
- Pencarian hewan.

### Detail Hewan
- Foto hewan.
- Informasi ras.
- Jenis kelamin.
- Umur.
- Berat badan.
- Lokasi.
- Riwayat dan cerita hewan.
- Karakteristik hewan.

### Formulir Adopsi
Calon adopter dapat mengisi:

- Nama lengkap
- Email
- Nomor telepon
- Alamat
- Kota
- Provinsi
- Tipe rumah
- Kepemilikan halaman rumah
- Hewan peliharaan lain
- Alasan adopsi
- Persetujuan syarat dan ketentuan

### Halaman Sukses Adopsi
- Konfirmasi bahwa pengajuan berhasil dikirim.

---

## Admin Panel

### Dashboard
Menampilkan statistik:

- Total hewan
- Hewan tersedia
- Hewan berhasil diadopsi
- Total pengajuan adopsi

### Manajemen Hewan

Fitur CRUD:

- Tambah hewan
- Edit hewan
- Hapus hewan (Soft Delete)
- Restore data hewan

Data yang dikelola:

- Nama hewan
- Jenis
- Ras
- Jenis kelamin
- Umur
- Warna
- Berat
- Lokasi
- Status adopsi
- Foto utama
- Galeri foto

### Manajemen Pengajuan Adopsi

Admin dapat:

- Melihat seluruh pengajuan
- Melihat detail pengajuan
- Mengubah status menjadi:
  - Pending
  - Reviewing
  - Approved
  - Rejected
- Memberikan catatan admin

### Pengaturan Sistem

- Update profil admin
- Pengaturan website

---

# 🏗️ Struktur Sistem

## Public Routes

| Route | Deskripsi |
|---------|------------|
| / | Beranda |
| /tentang-kami | Halaman Tentang Kami |
| /katalog | Katalog Hewan |
| /katalog/{slug} | Detail Hewan |
| /adopsi/{slug} | Form Adopsi |
| /adopsi/sukses/{id} | Halaman Sukses |

## Admin Routes

| Route | Deskripsi |
|---------|------------|
| /admin | Dashboard |
| /admin/animals | Manajemen Hewan |
| /admin/applications | Pengajuan Adopsi |
| /admin/pengaturan | Pengaturan Sistem |

---

# 🛠️ Teknologi yang Digunakan

## Backend

- PHP 8.3
- Laravel 13

## Frontend

- Blade Template
- Tailwind CSS 4
- Vite

## Database

- MySQL

## Tools

- Composer
- NPM
- Laravel Artisan

---

# 📂 Struktur Database

## Tabel Animal

Menyimpan data hewan:

- name
- slug
- type
- breed
- gender
- age_category
- age_years
- color
- weight_kg
- description
- personality
- story
- vaccinated
- sterilized
- microchipped
- child_friendly
- pet_friendly
- status
- location
- shelter_name

---

## Tabel Adoption Applications

Menyimpan data pengajuan adopsi:

- applicant_name
- applicant_email
- applicant_phone
- applicant_address
- applicant_city
- applicant_province
- home_type
- has_yard
- has_other_pets
- adoption_reason
- status
- admin_notes

---

# ⚙️ Instalasi

## 1. Clone Repository

```bash
git clone https://github.com/username/kindred-paws.git
cd kindred-paws
```

## 2. Install Dependency PHP

```bash
composer install
```

## 3. Install Dependency Frontend

```bash
npm install
```

## 4. Konfigurasi Environment

Salin file environment:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

---

## 5. Konfigurasi Database

Buat database MySQL:

```sql
CREATE DATABASE kindred_paws;
```

Sesuaikan konfigurasi pada file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kindred_paws
DB_USERNAME=root
DB_PASSWORD=
```

---

## 6. Import Database

Import file:

```text
database/kindred_paws.sql
```

Atau gunakan:

```bash
php artisan migrate
```

---

## 7. Storage Link

```bash
php artisan storage:link
```

---

## 8. Jalankan Development Server

```bash
php artisan serve
```

Jalankan Vite:

```bash
npm run dev
```

Akses aplikasi:

```text
http://127.0.0.1:8000
```

Login menggunakan:

```text
Email    : admin@kindredpaws.com
Password : password
```

---

# 🔐 Hak Akses

## Admin

Dapat:

- Login
- Mengelola hewan
- Mengelola pengajuan adopsi
- Mengelola pengaturan sistem

## Pengunjung

Dapat:

- Melihat katalog
- Melihat detail hewan
- Mengajukan adopsi

---

# 📸 Fitur Unggulan

- Responsive Design
- Soft Delete Data
- Manajemen Status Adopsi
- Multi Image Hewan
- Filter dan Pencarian Hewan
- Dashboard Statistik
- Sistem Approval Adopsi
- Laravel Authentication
- SEO Friendly URL (Slug)

---

# 📄 Lisensi

Proyek ini dikembangkan untuk kebutuhan pembelajaran dan pengembangan sistem adopsi hewan berbasis web.

---

## 👨‍💻 Developer

**Kindred Paws Team**

Sistem Adopsi Hewan Berbasis Laravel yang membantu menemukan rumah terbaik bagi setiap hewan peliharaan.
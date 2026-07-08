# 🏥 SIMKES — Sistem Informasi Tes Kesehatan, Narkoba & Psikotest

> **Skripsi:** Rancang Bangun Sistem Informasi Tes Kesehatan, Tes Narkoba, dan Psikotest Kepribadian Berbasis Web Menggunakan Metode Big Five  
> **Mahasiswa:** Ananda Aulia Zyalsabilla Harnis — NIM. 221280113  
> **Program Studi:** Teknik Informatika, Universitas Muhammadiyah Parepare  
> **Lokasi Penelitian:** UPT RSUD Andi Makkasau, Kota Parepare

---

## 📋 Daftar Isi

- [Tentang Aplikasi](#tentang-aplikasi)
- [Fitur Utama](#fitur-utama)
- [Alur Sistem](#alur-sistem)
- [Stack Teknologi](#stack-teknologi)
- [Persyaratan Sistem](#persyaratan-sistem)
- [Instalasi](#instalasi)
- [Konfigurasi Database](#konfigurasi-database)
- [Struktur Folder](#struktur-folder)
- [Modul Aplikasi](#modul-aplikasi)
- [Alur Psikotest Big Five](#alur-psikotest-big-five)
- [Panduan Admin](#panduan-admin)
- [Panduan Pengujian](#panduan-pengujian)
- [Kontribusi](#kontribusi)

---

## 🏨 Tentang Aplikasi

SIMKES adalah sistem informasi berbasis web yang dibangun dengan Laravel untuk mendukung proses administrasi dan pemeriksaan di UPT RSUD Andi Makkasau Kota Parepare. Sistem ini mengintegrasikan tiga layanan utama dalam satu platform:

| Layanan                                     | Dokumen Output                            |
| ------------------------------------------- | ----------------------------------------- |
| Surat Keterangan Berbadan Sehat             | Suket Sehat Jasmani                       |
| Surat Keterangan Pemeriksaan Kesehatan Jiwa | Suket Sehat Rohani                        |
| Surat Keterangan Bebas NAPZA                | Suket Narkoba (Parameter 3 / Parameter 6) |
| Psikotest Kepribadian Big Five              | Laporan Profil Kepribadian                |

Setiap surat yang dihasilkan dilengkapi **barcode verifikasi** yang saat di-scan akan menampilkan dokumen resmi yang telah disetujui dan ditandatangani oleh dokter penanggung jawab.

---

## ✨ Fitur Utama

### Untuk Peserta / Pasien

- Pendaftaran online dengan pengisian formulir lengkap
- Upload foto 3×4 berlatar merah (format JPG/JPEG/PNG)
- Pemilihan layanan: Suket Sehat, Suket Rohani, atau Bebas NAPZA
- Pemilihan parameter tes narkoba (3 parameter atau 6 parameter)
- Pengerjaan Psikotest Big Five 44 item secara online
- Melihat hasil dan mengunduh surat keterangan
- Notifikasi melalui WhatsApp

### Untuk Petugas / Admin

- Dashboard ringkasan pendaftaran per layanan
- Input manual hasil pemeriksaan laboratorium (tes narkoba & kesehatan)
- Upload dokumen surat keterangan final (PDF) ke sistem
- Pencarian data peserta menggunakan **No. Rekam Medik (No. RM)**
- Filter data berdasarkan jenis layanan, parameter tes, atau tanggal
- Generate laporan dan export PDF
- Manajemen pengguna dan role

### Fitur Sistem

- Autentikasi & otorisasi berbasis role (Admin, Petugas, Peserta)
- Barcode/QR Code otomatis pada setiap surat keterangan
- Perhitungan skor Big Five otomatis dengan interpretasi
- Pencarian data lama dan baru berdasarkan No. RM
- Cetak / export surat dalam format PDF (menggunakan DomPDF)

---

## 🔄 Alur Sistem

### Alur Umum (Semua Layanan)

```
Peserta Datang ke Loket
        ↓
Setor KTP (tanpa BPJS — kebutuhan pribadi)
        ↓
Pembayaran (Bank / Cash / Debit)
        ↓
Ambil Nomor Antrian di Loket
        ↓
Diarahkan ke Tujuan Pemeriksaan
   ┌────┴────┬─────────────┐
Suket     Suket        Psikotest
Sehat    Narkoba       Big Five
Rohani
```

---

### Alur 1 — Surat Keterangan Berbadan Sehat (Jasmani)

```
Isi Formulir / Scan QR Code
        ↓
Pemeriksaan Fisik oleh Petugas
(Tekanan Darah, TB, BB, Suhu, Nadi)
        ↓
Input Hasil oleh Petugas di Sistem
        ↓
Peserta Melakukan Pembayaran
        ↓
Admin Upload Surat Keterangan (PDF) + Barcode TTD
        ↓
Peserta Dapat Mengakses & Unduh Dokumen
```

**Data yang diisi peserta:**

1. Nama Lengkap
2. Tempat Lahir
3. Tanggal Lahir
4. Jenis Kelamin
5. Alamat sesuai KTP
6. Kelurahan, Kecamatan, Kabupaten/Kota
7. Keperluan (dicantumkan dalam surat)
8. Tanggal Pemeriksaan
9. Nomor WhatsApp
10. Pekerjaan
11. Foto 3×4 latar merah (JPG/JPEG/PNG)

---

### Alur 2 — Surat Keterangan Pemeriksaan Kesehatan Jiwa (Rohani)

```
Isi Formulir / Scan QR Code
        ↓
Pemeriksaan Psikiatrik oleh Dokter Spesialis
(Psikopatologi, Kepribadian, Kecerdasan, Fungsi Eksekutif)
        ↓
Input Hasil Pemeriksaan oleh Petugas
        ↓
Peserta Melakukan Pembayaran
        ↓
Admin Upload Surat Keterangan (PDF) + Barcode TTD
        ↓
Peserta Dapat Mengakses & Unduh Dokumen
```

**Data yang diisi peserta:** (sama dengan Suket Sehat Jasmani + tambahan keperluan rohani)

---

### Alur 3 — Surat Keterangan Bebas NAPZA (Narkoba)

```
Isi Formulir / Scan QR Code
        ↓
Pilih Parameter Tes: [3 Parameter] atau [6 Parameter]
        ↓
Pemeriksaan Urine di Laboratorium
        ↓
Input Hasil oleh Petugas (Negatif / Positif per zat)
        ↓
Peserta Melakukan Pembayaran
        ↓
Admin Upload Surat Keterangan (PDF) + Barcode TTD
        ↓
Peserta Dapat Mengakses & Unduh Dokumen
```

**Parameter yang tersedia:**

| No  | Parameter 3                                  | Parameter 6                                 |
| --- | -------------------------------------------- | ------------------------------------------- |
| 1   | AMP/MET (Amphetamine/Methamphetamine — Sabu) | AMP/MET (Sabu/Ekstasi)                      |
| 2   | THC (Ganja)                                  | THC (Ganja)                                 |
| 3   | MOP/OPI (Morfin/Heroin/Opiat)                | MOP/OPI (Morfin/Heroin/Opiat)               |
| 4   | —                                            | BZO (Benzodiazepine — Alprazolam, Diazepam) |
| 5   | —                                            | COC (Cocaine/Kokain)                        |
| 6   | —                                            | BAR/MDMA (Barbiturat/Ekstasi)               |

**Data yang diisi peserta:**

1. Nama Lengkap
2. Tempat Lahir
3. Tanggal Lahir
4. Jenis Kelamin
5. Alamat sesuai KTP
6. Kelurahan, Kecamatan, Kabupaten/Kota
7. Keperluan (dicantumkan dalam surat)
8. Tanggal Pemeriksaan
9. Nomor WhatsApp
10. Pilihan Parameter (3 atau 6)
11. Pekerjaan
12. Foto 3×4 latar merah (JPG/JPEG/PNG)

---

### Alur 4 — Psikotest Kepribadian Big Five

```
Isi Formulir Identitas
        ↓
Kerjakan 44 Pernyataan Big Five Inventory
(Skala Likert 1–5)
        ↓
Submit Jawaban
        ↓
Sistem Hitung Skor Otomatis Per Dimensi
        ↓
Tampilkan Profil Kepribadian
        ↓
Admin Lihat & Verifikasi Hasil (Read-Only)
        ↓
Generate Laporan PDF
```

---

## 🛠 Stack Teknologi

| Komponen           | Teknologi                        |
| ------------------ | -------------------------------- |
| Framework Backend  | Laravel 10.x / 11.x              |
| Bahasa Pemrograman | PHP 8.1+, JavaScript             |
| Frontend           | HTML5, CSS3, Bootstrap 5         |
| Database           | MySQL 8.x                        |
| PDF Generator      | DomPDF (barryvdh/laravel-dompdf) |
| QR Code / Barcode  | simplesoftwareio/simple-qrcode   |
| Code Editor        | Visual Studio Code               |
| Version Control    | Git / GitHub                     |
| Server Lokal       | XAMPP / Laragon                  |

---

## ⚙️ Persyaratan Sistem

### Perangkat Keras (Minimum)

| Komponen  | Spesifikasi                             |
| --------- | --------------------------------------- |
| Processor | AMD Ryzen 5 / Intel Core i5 atau setara |
| RAM       | 8 GB                                    |
| Storage   | 256 GB SSD                              |
| OS        | Windows 10/11                           |

### Perangkat Lunak

| Software        | Versi                       |
| --------------- | --------------------------- |
| PHP             | >= 8.1                      |
| Composer        | >= 2.x                      |
| MySQL           | >= 8.0                      |
| Node.js         | >= 18.x (untuk asset build) |
| XAMPP / Laragon | Versi terbaru               |

---

## 🚀 Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/username/simkes-parepare.git
cd simkes-parepare
```

### 2. Install Dependensi PHP

```bash
composer install
```

### 3. Install Dependensi Node.js

```bash
npm install
npm run build
```

### 4. Salin File Environment

```bash
cp .env.example .env
php artisan key:generate
```

### 5. Konfigurasi File `.env`

```env
APP_NAME="SIMKES - RS Andi Makkasau"
APP_ENV=local
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=simkes_db
DB_USERNAME=root
DB_PASSWORD=

FILESYSTEM_DISK=public
```

### 6. Buat Database & Jalankan Migrasi

```bash
php artisan migrate --seed
```

### 7. Buat Storage Link (untuk upload foto)

```bash
php artisan storage:link
```

### 8. Jalankan Aplikasi

```bash
php artisan serve
```

Akses di browser: `http://localhost:8000`

---

## 🗄️ Konfigurasi Database

### Tabel Utama

```
pendaftaran          — Data umum semua peserta
suket_sehat          — Hasil pemeriksaan jasmani
suket_rohani         — Hasil pemeriksaan jiwa
suket_narkoba        — Hasil tes NAPZA (parameter 3/6)
psikotest_sessions   — Sesi pengerjaan psikotest
psikotest_answers    — Jawaban per item Big Five
psikotest_results    — Skor & interpretasi per dimensi
users                — Data akun (admin, petugas, peserta)
dokumen_surat        — File PDF surat keterangan final
```

### Seeder Default (Akun Admin)

Setelah `php artisan migrate --seed`, akun default tersedia:

| Role    | Email                    | Password |
| ------- | ------------------------ | -------- |
| Admin   | admin@rsud-parepare.id   | password |
| Petugas | petugas@rsud-parepare.id | password |

> ⚠️ Ganti password segera setelah pertama login di menu **Pengaturan Akun**.

---

## 📁 Struktur Folder

```
simkes-parepare/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── PendaftaranController.php
│   │   │   │   ├── HasilNarkobaController.php
│   │   │   │   ├── HasilKesehatanController.php
│   │   │   │   ├── HasilRohaniController.php
│   │   │   │   └── LaporanController.php
│   │   │   ├── Peserta/
│   │   │   │   ├── PendaftaranController.php
│   │   │   │   └── PsikotestController.php
│   │   │   └── AuthController.php
│   │   └── Middleware/
│   ├── Models/
│   │   ├── Pendaftaran.php
│   │   ├── SuketSehat.php
│   │   ├── SuketRohani.php
│   │   ├── SuketNarkoba.php
│   │   ├── PsikotestSession.php
│   │   ├── PsikotestAnswer.php
│   │   └── PsikotestResult.php
│   └── Services/
│       ├── BigFiveCalculator.php   ← Logika hitung skor Big Five
│       └── BarcodeService.php      ← Generate QR Code / barcode
├── database/
│   ├── migrations/
│   └── seeders/
│       ├── UserSeeder.php
│       └── BigFiveItemSeeder.php   ← 44 item Big Five Inventory
├── resources/
│   └── views/
│       ├── layouts/
│       ├── auth/
│       ├── admin/
│       │   ├── dashboard.blade.php
│       │   ├── narkoba/
│       │   ├── kesehatan/
│       │   └── laporan/
│       └── peserta/
│           ├── daftar/
│           └── psikotest/
├── public/
│   └── storage/         ← Foto peserta & dokumen PDF
├── storage/
│   └── app/public/
└── routes/
    ├── web.php
    └── api.php
```

---

## 📦 Modul Aplikasi

### Modul 1 — Pendaftaran Online

- Form pendaftaran responsif (bisa diakses via QR Code di loket)
- Upload foto 3×4 dengan validasi format dan ukuran file
- Pilihan layanan dan parameter tes narkoba
- Generate No. RM otomatis setiap pendaftaran baru

### Modul 2 — Input Hasil Pemeriksaan (Petugas)

- Input hasil tes narkoba per parameter (Negatif/Positif)
- Input hasil pemeriksaan fisik (TD, TB, BB, Suhu, Nadi)
- Input hasil pemeriksaan jiwa (Psikopatologi, Kepribadian, Kecerdasan, Fungsi Eksekutif)
- Riwayat input tersimpan dengan timestamp dan nama petugas

### Modul 3 — Psikotest Big Five

- Tampilan 44 pernyataan Big Five Inventory (BFI-44)
- Skala Likert 1–5 (Sangat Tidak Setuju — Sangat Setuju)
- Perhitungan otomatis 5 dimensi kepribadian:
    - **E** — Extraversion (Ekstraversi)
    - **A** — Agreeableness (Kesetujuan)
    - **C** — Conscientiousness (Ketelitian)
    - **N** — Neuroticism (Neurotisisme)
    - **O** — Openness to Experience (Keterbukaan)
- Interpretasi skor: Rendah (1.0–1.9) / Sedang (2.0–3.0) / Tinggi (3.1–5.0)

### Modul 4 — Manajemen Dokumen

- Upload PDF surat keterangan final oleh admin
- Generate dan embed barcode/QR Code pada dokumen
- Saat QR Code di-scan → tampilkan dokumen terverifikasi
- Peserta dapat unduh surat melalui sistem

### Modul 5 — Pencarian & Laporan

- **Pencarian berdasarkan No. RM** (rekam medik) untuk data lama maupun baru
- Filter berdasarkan jenis layanan, parameter narkoba, dan tanggal
- Export laporan ke PDF menggunakan DomPDF
- Dashboard statistik: jumlah pendaftaran per layanan per periode

---

## 🧠 Alur Psikotest Big Five

### Rumus Perhitungan

**Skor Dimensi:**

```
Skor Dimensi = Σ Xi  (i = 1 sampai n)
```

**Item Reverse-Scored** (dibalik sebelum dijumlah):

```
X_reverse = (Skala Maksimum + 1) − Xi
           = 6 − Xi  (untuk skala 1–5)
```

**Rata-rata Dimensi:**

```
Rata-rata = Σ Xi / n
```

**Interpretasi:**
| Range Rata-rata | Kategori |
|---|---|
| 1.0 – 1.9 | Rendah |
| 2.0 – 3.0 | Sedang |
| 3.1 – 5.0 | Tinggi |

### Distribusi Item BFI-44

| Dimensi               | Jumlah Item | Contoh Pernyataan                           |
| --------------------- | ----------- | ------------------------------------------- |
| Extraversion (E)      | 8 item      | "Saya suka berbicara di depan banyak orang" |
| Agreeableness (A)     | 9 item      | "Saya mudah percaya pada orang lain"        |
| Conscientiousness (C) | 9 item      | "Saya mengerjakan tugas dengan teliti"      |
| Neuroticism (N)       | 8 item      | "Saya sering merasa cemas"                  |
| Openness (O)          | 10 item     | "Saya suka hal-hal baru dan berbeda"        |

---

## 👤 Panduan Admin

### Login Admin

1. Akses `http://localhost:8000/admin/login`
2. Masukkan email dan password
3. Diarahkan ke Dashboard Admin

### Input Hasil Pemeriksaan

1. Menu **Pendaftaran** → Cari berdasarkan No. RM atau nama
2. Pilih peserta → Klik **Input Hasil**
3. Isi hasil sesuai jenis layanan (narkoba / jasmani / rohani)
4. Klik **Simpan**

### Upload Surat Keterangan Final

1. Menu **Dokumen** → Pilih peserta yang sudah diperiksa
2. Klik **Upload Surat** → Pilih file PDF
3. Sistem otomatis menambahkan barcode verifikasi
4. Peserta dapat mengakses dokumen via akun mereka

### Fitur Pencarian Data

- Gunakan kolom pencarian di halaman **Daftar Pendaftaran**
- Cari menggunakan: **No. RM**, nama lengkap, atau tanggal pemeriksaan
- Filter tambahan: jenis layanan, parameter narkoba (3/6), status

---

## 🧪 Panduan Pengujian

Pengujian menggunakan dua metode:

### Black Box Testing

Menguji fungsionalitas sistem dari sisi pengguna:

- Validasi form pendaftaran (field wajib, format foto)
- Alur lengkap setiap layanan dari pendaftaran hingga unduh dokumen
- Fitur pencarian berdasarkan No. RM
- Perhitungan skor Big Five
- Verifikasi barcode pada dokumen

### White Box Testing

Menguji logika internal kode:

- Unit test pada `BigFiveCalculator.php`
- Unit test pada kalkulasi reverse-scored items
- Validasi query pencarian No. RM
- Test generate QR Code barcode

### Menjalankan Test

```bash
php artisan test
```

---

## 📄 Lisensi

Proyek ini dikembangkan sebagai penelitian tugas akhir/skripsi di Universitas Muhammadiyah Parepare. Dilarang digunakan untuk keperluan komersial tanpa izin tertulis.

---

## 👨‍💻 Pembimbing

| Pembimbing    | Nama                     | NBM      |
| ------------- | ------------------------ | -------- |
| Pembimbing I  | Wahyuddin, S.Kom., M.Kom | 1208 048 |
| Pembimbing II | Marlina, S.Kom., M.Kom   | 1162 680 |

**Plt. Ketua Program Studi:** Mughaffir Yunus, S.T., M.T. — NBM. 1252 809

---

## 📞 Kontak

**Ananda Aulia Zyalsabilla Harnis**  
NIM. 221280113  
Program Studi Teknik Informatika  
Fakultas Teknik — Universitas Muhammadiyah Parepare  
Tahun 2026

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

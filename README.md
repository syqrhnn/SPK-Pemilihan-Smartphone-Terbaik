# SPK Pemilihan Smartphone Terbaik untuk Anak Muda

Sistem Pendukung Keputusan (SPK) pemilihan smartphone terbaik menggunakan metode **SAW (Simple Additive Weighting)**, dibangun dengan **Laravel 12 + Tailwind CSS + Alpine.js**.

## Fitur

- **Dashboard** — statistik ringkas dan chart distribusi merk smartphone
- **Manajemen Smartphone** — CRUD data smartphone kandidat
- **Manajemen Kriteria** — kelola kriteria dan bobot penilaian
- **Penilaian SAW** — input nilai per kriteria, hitung SAW, lihat hasil ranking
- **Autentikasi** — login/logout admin

## Kriteria Penilaian

| Kode | Kriteria          | Bobot | Tipe    |
|------|-------------------|-------|---------|
| C1   | Harga             | 35%   | Cost    |
| C2   | RAM               | 25%   | Benefit |
| C3   | Kapasitas Baterai | 20%   | Benefit |
| C4   | Resolusi Kamera   | 20%   | Benefit |

## Teknologi

- **Backend**: Laravel 12 (PHP 8.2+)
- **Frontend**: Tailwind CSS v3, Alpine.js v3
- **Database**: SQLite
- **Build Tool**: Vite

---

## Cara Install dan Menjalankan

### Prasyarat

- PHP >= 8.2 dengan ekstensi `pdo_sqlite`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`
- Composer
- Node.js >= 18 + npm

### Langkah Instalasi

```bash
# 1. Masuk ke folder proyek
cd "C:\SEMESTER 4\SPK\SPK Smartphone"

# 2. Install PHP dependencies
composer install

# 3. Generate application key
php artisan key:generate

# 4. Siapkan database SQLite & jalankan migrasi + seeder
php artisan migrate --seed

# 5. Install Node dependencies & build asset CSS/JS
npm install
npm run build

# 6. Buat symlink storage
php artisan storage:link

# 7. Jalankan development server
php artisan serve
```

Buka browser: **http://localhost:8000**

### Akun Login Default

| Email                    | Password |
|--------------------------|----------|
| admin@spksmartphone.com  | password |

---

## Struktur Proyek

```
SPK Smartphone/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/
│   │   │   ├── DashboardController.php
│   │   │   ├── SmartphoneController.php
│   │   │   ├── KriteriaController.php
│   │   │   └── SawController.php
│   │   └── Auth/
│   │       └── AuthenticatedSessionController.php
│   ├── Models/
│   │   ├── Smartphone.php
│   │   ├── Criteria.php
│   │   ├── SmartphoneScore.php
│   │   └── SawResult.php
│   └── Services/
│       └── SawService.php          ← Logika inti SAW
├── database/
│   ├── migrations/                 ← Skema tabel
│   ├── seeders/                    ← Data awal (10 smartphone + 4 kriteria)
│   └── database.sqlite             ← File database SQLite
├── resources/
│   ├── css/app.css                 ← Tema tech (Tailwind)
│   ├── js/app.js
│   └── views/
│       ├── layouts/
│       ├── components/
│       └── admin/
│           ├── dashboard.blade.php
│           ├── smartphone/
│           ├── kriteria/
│           └── saw/
└── routes/
    ├── web.php
    └── auth.php
```

## Alur Penggunaan SPK

```
Login → Dashboard → Input Penilaian (SAW) → Hitung SAW → Lihat Ranking
```

1. **Login** sebagai admin
2. Tambah/kelola **Smartphone** dari menu Smartphone
3. Kelola **Kriteria** (opsional, sudah ada default)
4. Buka menu **Penilaian SAW** → isi nilai tiap kriteria untuk setiap smartphone
5. Klik **Hitung SAW** → sistem menormalisasi matriks dan menghitung skor
6. Lihat **Hasil & Ranking** dengan tabel matriks keputusan, normalisasi, dan skor akhir

## Metode SAW

### Formula Normalisasi

- **Benefit**: `r_ij = x_ij / max(x_ij)`
- **Cost**: `r_ij = min(x_ij) / x_ij`

### Formula Skor Akhir

`V_i = Σ (w_j × r_ij)`

Dimana `w_j` adalah bobot kriteria ke-j dan `r_ij` adalah nilai normalisasi.

---

## Development

```bash
# Jalankan dengan hot-reload (development)
npm run dev

# Di terminal lain
php artisan serve
```

## Lisensi

Proyek ini dibuat untuk keperluan akademis — Semester 4, Mata Kuliah Sistem Pendukung Keputusan.

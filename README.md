# 🧊 Frozeria - Sistem Stok Opname Frozen Food

Aplikasi web fullstack untuk mengelola inventori produk frozen food dengan fitur CRUD lengkap, upload gambar, search, filter, dan dashboard statistik.

## 📋 Daftar Isi

- [Fitur Utama](#fitur-utama)
- [Teknologi yang Digunakan](#teknologi-yang-digunakan)
- [Persyaratan Sistem](#persyaratan-sistem)
- [Instalasi & Setup](#instalasi--setup)
- [Struktur Database](#struktur-database)
- [Penggunaan Aplikasi](#penggunaan-aplikasi)
- [API Endpoints](#api-endpoints)
- [Troubleshooting](#troubleshooting)

## ✨ Fitur Utama

### Dashboard & Statistik
- 📊 Card statistik: Total Produk, Total Kategori, Stok Menipis, Stok Habis
- 📈 Visualisasi stok produk terbaru
- 🎯 Overview bisnis real-time

### Manajemen Produk
- ➕ Tambah produk dengan upload foto
- ✏️ Edit produk dan ganti foto
- 🗑️ Hapus produk dengan konfirmasi SweetAlert
- 🔍 Search produk berdasarkan nama
- 🏷️ Filter produk per kategori
- 📄 Pagination 10 item per halaman

### Manajemen Kategori
- ➕ Tambah kategori baru
- ✏️ Edit informasi kategori
- 🗑️ Hapus kategori dengan cascade delete
- 📊 Tampilkan jumlah produk per kategori

### Fitur Lanjutan
- 📸 Upload gambar dengan validasi (JPG/PNG/JPEG, max 2MB)
- 💰 Perhitungan harga profit dan margin
- 📍 Tracking lokasi penyimpanan produk
- 🔔 Status stok otomatis (Aman, Menipis, Habis)
- 💾 Pagination Bootstrap 5
- 📱 Responsive design mobile-friendly
- 🎨 UI modern dengan Bootstrap 5
- ⚡ Flash messages sukses/error

## 🛠️ Teknologi yang Digunakan

**Backend:**
- Laravel 12 (PHP Framework)
- MySQL Database
- Eloquent ORM
- Form Request Validation

**Frontend:**
- Blade Template Engine
- Bootstrap 5
- Bootstrap Icons
- SweetAlert2
- Vanilla JavaScript

**Tools & Library:**
- Composer (Package Manager)
- Git Version Control
- VS Code Editor

## 📦 Persyaratan Sistem

- PHP >= 8.2
- MySQL >= 5.7 atau MariaDB >= 10.2
- Composer
- Node.js (optional, untuk asset compilation)
- 500MB Free Disk Space

## 🚀 Instalasi & Setup

### 1️⃣ Clone atau Extract Project

```bash
cd C:\Frozeria
```

### 2️⃣ Install Dependencies

```bash
composer install
npm install
```

### 3️⃣ Konfigurasi .env

File .env sudah dikonfigurasi dengan:
- DB_HOST=127.0.0.1
- DB_DATABASE=frozeria_db
- DB_USERNAME=root
- DB_PASSWORD= (kosong)

Sesuaikan dengan konfigurasi MySQL Anda jika berbeda.

### 4️⃣ Buat Database MySQL

```sql
CREATE DATABASE frozeria_db;
```

### 5️⃣ Jalankan Migration

```bash
php artisan migrate
```

### 6️⃣ Jalankan Seeder

```bash
php artisan db:seed
```

### 7️⃣ Setup Storage Link

```bash
php artisan storage:link
```

### 8️⃣ Jalankan Server

```bash
php artisan serve
```

Server akan berjalan di: **http://localhost:8000**

## 📊 Struktur Database

### Tabel: categories
- id (Primary Key)
- name (VARCHAR 255, UNIQUE)
- description (TEXT, NULLABLE)
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)

### Tabel: products
- id (Primary Key)
- category_id (Foreign Key → categories.id, CASCADE)
- image (VARCHAR 255, NULLABLE)
- name (VARCHAR 255)
- unit (VARCHAR 100)
- stock (INTEGER, DEFAULT 0)
- minimum_stock (INTEGER, DEFAULT 0)
- selling_price (DECIMAL 15,2)
- purchase_price (DECIMAL 15,2)
- weight_size (VARCHAR 255)
- storage_location (VARCHAR 255)
- description (TEXT, NULLABLE)
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)

## 💻 Penggunaan Aplikasi

### Dashboard
1. Buka http://localhost:8000
2. Lihat statistik stok dan produk terbaru
3. Monitor stok menipis dan stok habis

### Mengelola Produk
1. Klik "Produk" di navbar
2. Klik "Tambah Produk" untuk tambah produk baru
3. Isi form lengkap dan upload foto
4. Klik "Simpan Produk"

### Mencari & Memfilter
1. Gunakan "Cari Produk" untuk search berdasarkan nama
2. Gunakan "Filter Kategori" untuk filter per kategori
3. Klik "Cari" untuk apply

### Mengelola Kategori
1. Klik "Kategori" di navbar
2. Klik "Tambah Kategori"
3. Isi nama dan deskripsi
4. Klik "Simpan Kategori"

## 🔌 API Endpoints

**Dashboard:** `GET /`
**Produk:** `GET /products, POST /products, GET /products/{id}, PUT /products/{id}, DELETE /products/{id}`
**Kategori:** `GET /categories, POST /categories, PUT /categories/{id}, DELETE /categories/{id}`
**Bantuan:** `GET /bantuan`

## 🐛 Troubleshooting

### Error: "Database not found"
```bash
CREATE DATABASE frozeria_db;
php artisan migrate
php artisan db:seed
```

### Error: "Access denied for user 'root'"
Edit .env dan sesuaikan DB_PASSWORD dengan password MySQL Anda

### Error: "No storage link found"
```bash
php artisan storage:link
```

### Gambar tidak ditampilkan
Pastikan storage link sudah dibuat dan permissions folder sudah benar

## 📝 Catatan Penting

- Setiap produk diwajibkan memiliki kategori
- Minimum stok digunakan untuk menentukan status "Stok Menipis"
- Gambar upload otomatis di-resize dan di-optimize
- Deleted produk tidak bisa dikembalikan
- Deleted kategori akan menghapus semua produknya (CASCADE)

## 👨‍💻 Developer

**Frozeria Development Team**  
Email: info@frozeria.id  
Telepon: +62 812-3456-7890  

---

**Versi 1.0.0** | Production Ready ✅

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

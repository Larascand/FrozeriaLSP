## ⚡ Quick Start Guide - Frozeria dalam 10 Menit

Panduan cepat untuk setup & menjalankan Frozeria jika MySQL sudah terinstall.

---

## 🏃 Quick Setup (Windows)

### 1️⃣ Buka Terminal & Navigasi Folder

```bash
cd C:\Frozeria
```

### 2️⃣ Install Dependencies

```bash
composer install
npm install
```

### 3️⃣ Setup Environment

File `.env` sudah dikonfigurasi, tapi verify:
- `DB_HOST=127.0.0.1`
- `DB_USERNAME=root`
- `DB_PASSWORD=` (kosong jika default MySQL)

Jika berbeda, edit `.env`:
```bash
notepad .env
```

### 4️⃣ Generate Key

```bash
php artisan key:generate
```

### 5️⃣ Buat Database & Run Migrations

```bash
& "C:\xampp\mysql\bin\mysql.exe" -u root

# Di MySQL prompt:
CREATE DATABASE frozeria_db;
EXIT;

# Kembali di terminal:
php artisan migrate
php artisan db:seed
```

Jika perintah di atas masih error, buat database lewat phpMyAdmin di `http://localhost/phpmyadmin`, lalu lanjutkan dengan `php artisan migrate` dan `php artisan db:seed`.

### 6️⃣ Setup Storage Link

```bash
php artisan storage:link
```

### 7️⃣ Run Server

```bash
php artisan serve
```

### 8️⃣ Akses Aplikasi

Buka browser:
```
http://localhost:8000
```

---

## ✅ Verifikasi Berjalan

- ✓ Dashboard tampil dengan 4 statistik card
- ✓ 15 produk ada di database
- ✓ 5 kategori ada di database
- ✓ Klik "Produk" → tabel produk tampil

---

## 🎯 First Steps

1. **Lihat Dashboard** - Overview statistik
2. **Lihat Produk** - Browse sample products
3. **Tambah Produk** - Test upload foto
4. **Lihat Bantuan** - Read documentation

---

## 🔄 Troubleshooting Cepat

| Problem | Solution |
|---------|----------|
| Database error | `php artisan migrate:fresh && php artisan db:seed` |
| Port 8000 taken | `php artisan serve --port=8001` |
| Image not showing | `php artisan storage:link` |
| Cache issue | `php artisan optimize:clear` |

---

## 📖 Dokumentasi Lengkap

- **Setup Detail:** [INSTALLATION.md](INSTALLATION.md)
- **Testing Guide:** [TESTING.md](TESTING.md)
- **Project Structure:** [PROJECT_STRUCTURE.md](PROJECT_STRUCTURE.md)
- **Features:** [README.md](README.md)

---

**Selesai! Anda siap menggunakan Frozeria! 🎉**

Akses di: http://localhost:8000

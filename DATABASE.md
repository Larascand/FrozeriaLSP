## 🗄️ Database Migration & Schema Guide - Frozeria

Panduan lengkap tentang struktur database dan cara melakukan migrasi di Frozeria.

---

## 📊 Memahami Database Frozeria

### 1. Tabel Categories

```sql
CREATE TABLE categories (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) UNIQUE NOT NULL,
    description TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    INDEX idx_name (name)
);
```

**Penjelasan:**
- `id` - Primary key, auto-increment
- `name` - Nama kategori (UNIQUE = tidak boleh ada duplikat)
- `description` - Deskripsi kategori
- `created_at` - Waktu pembuatan (auto-set oleh Eloquent)
- `updated_at` - Waktu perubahan terakhir (auto-update)

**Contoh Data:**
```
id=1, name="Daging & Seafood", description="Produk daging dan seafood beku"
id=2, name="Sayuran Beku", description="Sayuran pilihan beku"
id=3, name="Produk Jadi", description="Produk makanan jadi beku"
id=4, name="Buah-buahan", description="Buah-buahan beku"
id=5, name="Roti & Pastry", description="Roti dan pastry beku"
```

---

### 2. Tabel Products

```sql
CREATE TABLE products (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    category_id BIGINT UNSIGNED NOT NULL,
    image VARCHAR(255) NULL,
    name VARCHAR(255) NOT NULL,
    unit VARCHAR(100) NOT NULL,
    stock INT DEFAULT 0,
    minimum_stock INT DEFAULT 0,
    selling_price DECIMAL(15,2) NOT NULL,
    purchase_price DECIMAL(15,2) NOT NULL,
    weight_size VARCHAR(255) NOT NULL,
    storage_location VARCHAR(255) NOT NULL,
    description TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE,
    INDEX idx_category (category_id),
    INDEX idx_name (name),
    INDEX idx_stock (stock)
);
```

**Penjelasan Field:**
- `id` - Primary key
- `category_id` - Foreign key ke categories table (CASCADE DELETE)
- `image` - Path ke gambar produk (NULL jika tidak ada)
- `name` - Nama produk
- `unit` - Satuan (pcs, kg, box, dll)
- `stock` - Jumlah stok saat ini
- `minimum_stock` - Minimum stok untuk warning
- `selling_price` - Harga jual
- `purchase_price` - Harga beli/cost
- `weight_size` - Berat/ukuran produk
- `storage_location` - Lokasi penyimpanan
- `description` - Deskripsi produk

**Contoh Data:**
```
id=1, category_id=1, image="products/img1.jpg", name="Ayam Fillet Beku Premium",
unit="kg", stock=50, minimum_stock=20, selling_price=85000, purchase_price=45000,
weight_size="1kg", storage_location="Rak A1", description="Ayam fillet quality"
```

---

## 🔗 Relasi Database

### One-to-Many: Categories → Products

```
┌──────────────────────────────────────┐
│         categories                   │
├──────────────────────────────────────┤
│ PK: id (1, 2, 3, 4, 5)              │
│ name: Daging & Seafood, Sayuran ... │
└──────────────────────────────────────┘
              │
              │ 1:M (hasMany)
              │
              ▼
┌──────────────────────────────────────┐
│         products                     │
├──────────────────────────────────────┤
│ PK: id (1, 2, ..., 15)              │
│ FK: category_id (1, 1, 1, 2, 2, ...)│
│ name: Ayam Fillet, Udang, ...       │
└──────────────────────────────────────┘
```

### Cascade Delete

Jika kategori dihapus → semua produk di kategori itu otomatis terhapus:

```
DELETE FROM categories WHERE id = 1
↓
Semua products dengan category_id=1 juga terhapus
```

---

## 🛠️ File Migration

### Lokasi File

```
database/migrations/
├── 2024_01_01_000001_create_categories_table.php
└── 2024_01_01_000002_create_products_table.php
```

### Struktur Migration File

Setiap migration memiliki 2 method:

**1. `up()` - Jalankan saat migrate**
```php
public function up(): void
{
    Schema::create('categories', function (Blueprint $table) {
        // Buat table
    });
}
```

**2. `down()` - Rollback saat migrate:rollback**
```php
public function down(): void
{
    Schema::dropIfExists('categories');
}
```

---

## 📝 Cara Menggunakan Migrations

### Menjalankan Migrations

```bash
# Jalankan semua migrations yang belum dijalankan
php artisan migrate

# Menampilkan status migrations
php artisan migrate:status

# Output:
# Migration Name .................................... Batch
# 2014_10_12_000000_create_users_table ............... 1
# 2024_01_01_000001_create_categories_table ......... 1
# 2024_01_01_000002_create_products_table ........... 1
```

### Rollback (Batalkan) Migrations

```bash
# Rollback batch terakhir
php artisan migrate:rollback

# Rollback semua migrations
php artisan migrate:reset

# Rollback dan jalankan ulang (fresh)
php artisan migrate:fresh

# Refresh dan seed data
php artisan migrate:fresh --seed
```

---

## 🔄 Menambah Migration Baru

Jika ingin menambah kolom atau table baru:

### Step 1: Buat Migration File

```bash
php artisan make:migration add_discount_to_products --table=products
```

Output: `database/migrations/2024_XX_XX_XXXXXX_add_discount_to_products.php`

### Step 2: Edit Migration

```php
public function up(): void
{
    Schema::table('products', function (Blueprint $table) {
        // Tambah kolom discount
        $table->decimal('discount', 15, 2)->default(0);
        
        // Kolom lain jika diperlukan
        $table->string('supplier')->nullable();
        $table->date('expired_date')->nullable();
    });
}

public function down(): void
{
    Schema::table('products', function (Blueprint $table) {
        // Hapus kolom
        $table->dropColumn('discount');
        $table->dropColumn('supplier');
        $table->dropColumn('expired_date');
    });
}
```

### Step 3: Jalankan Migration

```bash
php artisan migrate
```

---

## 🗑️ Menghapus Migration

Jika migration belum di-deploy ke production:

```bash
# Rollback untuk undo
php artisan migrate:rollback

# Hapus file migration dari database/migrations/
# Jalankan ulang
php artisan migrate
```

---

## 📋 Seeder & Test Data

### Lokasi Seeder

```
database/seeders/
├── DatabaseSeeder.php      # Main orchestrator
├── CategorySeeder.php      # Seed 5 kategori
└── ProductSeeder.php       # Seed 15 produk
```

### Menjalankan Seeder

```bash
# Jalankan DatabaseSeeder (calls CategorySeeder → ProductSeeder)
php artisan db:seed

# Jalankan seeder spesifik
php artisan db:seed --class=CategorySeeder

# Fresh migrate + seed
php artisan migrate:fresh --seed
```

### Data yang Di-Seed

**5 Kategori:**
1. Daging & Seafood
2. Sayuran Beku
3. Produk Jadi
4. Buah-buahan
5. Roti & Pastry

**15 Produk Sample:**
- 3 Daging/Seafood (Ayam Fillet, Udang Vaname, Daging Sapi)
- 3 Sayuran (Brokoli, Wortel, Jagung)
- 3 Produk Jadi (Bakso, Nugget, Sosis)
- 2 Buah (Strawberry, Mangga)
- 4 Roti/Pastry (Roti Tawar, Croissant, Donat, Puding)

---

## 🔍 Query Examples

### Menggunakan Tinker

```bash
php artisan tinker
```

### 1. Hitung Kategori

```php
>>> App\Models\Category::count()
=> 5
```

### 2. Hitung Produk

```php
>>> App\Models\Product::count()
=> 15
```

### 3. Lihat Produk Tertentu

```php
>>> $product = App\Models\Product::where('name', 'Ayam Fillet Beku Premium')->first()
>>> $product->toArray()
```

### 4. Lihat Kategori dengan Produknya

```php
>>> $category = App\Models\Category::find(1)
>>> $category->products  // Get all products in category
```

### 5. Hitung Produk per Kategori

```php
>>> App\Models\Category::withCount('products')->get()
```

### 6. Produk Stok Habis

```php
>>> App\Models\Product::where('stock', 0)->get()
```

### 7. Produk Stok Menipis

```php
>>> App\Models\Product::whereRaw('stock <= minimum_stock AND stock > 0')->get()
```

---

## 🔧 Advanced: Backup & Restore

### Backup Database

```bash
# Windows dengan MySQL Command Line
mysqldump -u root -p frozeria_db > backup_frozeria.sql

# Mac/Linux
mysqldump -u root -ppassword frozeria_db > backup_frozeria.sql
```

### Restore Database

```bash
mysql -u root -p frozeria_db < backup_frozeria.sql
```

---

## 📊 Database Normalization

Database Frozeria menggunakan **3NF (Third Normal Form)**:

### 1st NF (1NF)
- ✅ Semua kolom atomic (tidak boleh array)
- ✅ Tidak ada repeating groups

### 2nd NF (2NF)
- ✅ Sudah 1NF
- ✅ Semua non-key attributes depend on primary key

### 3rd NF (3NF)
- ✅ Sudah 2NF
- ✅ Tidak ada transitive dependency

---

## ⚡ Performance Tips

### 1. Gunakan Eager Loading

```php
// ❌ N+1 query problem
$products = Product::all();
foreach ($products as $product) {
    echo $product->category->name; // Query setiap kali!
}

// ✅ Eager loading (recommended)
$products = Product::with('category')->get();
foreach ($products as $product) {
    echo $product->category->name; // Sudah di-load
}
```

### 2. Gunakan Pagination

```php
// ❌ Load semua sekaligus
$products = Product::all();

// ✅ Pagination
$products = Product::paginate(10);
```

### 3. Select Specific Columns

```php
// ❌ Select semua kolom
$products = Product::all();

// ✅ Select yang dibutuhkan saja
$products = Product::select('id', 'name', 'price')->get();
```

### 4. Use Indexing

Database sudah memiliki index di:
- Primary keys
- Foreign keys
- `categories.name`
- `products.category_id`
- `products.name`
- `products.stock`

---

## 🔒 Data Integrity

### Constraint Types Digunakan

1. **Primary Key** - Unique identifier
2. **Foreign Key** - Relasi antar table
3. **Unique Constraint** - `categories.name` unique
4. **Default Values** - `stock=0`, `minimum_stock=0`
5. **Not Null** - Required fields
6. **Cascade Delete** - Hapus products saat kategori dihapus

### Referential Integrity

```sql
-- Jika coba hapus kategori yang punya produk
DELETE FROM categories WHERE id = 1;
-- Error: Cannot delete or update a parent row: a foreign key constraint fails

-- Solution: Hapus produk terlebih dahulu ATAU gunakan cascade delete
DELETE FROM products WHERE category_id = 1;
DELETE FROM categories WHERE id = 1;
```

---

## 📈 Scaling Considerations

Jika aplikasi grow:

### 1. Menambah Table

```bash
php artisan make:migration create_suppliers_table
php artisan make:migration create_sales_table
php artisan make:migration create_purchase_orders_table
```

### 2. Menambah Index

```bash
php artisan make:migration add_indexes_to_products --table=products
```

### 3. Denormalisasi

Jika query lambat, pertimbangkan menambah calculated columns:

```php
// Migration example
$table->decimal('total_stock_value', 15, 2)->nullable();
// Calculate: stock * purchase_price
```

### 4. Archive Old Data

```bash
// Archive produk tidak aktif ke separate table
$inactiveProducts = Product::where('updated_at', '<', now()->subMonths(6))->get();
// Pindah ke archive table
```

---

## ✅ Database Maintenance

### Regular Tasks

```bash
# Monthly: Backup database
mysqldump -u root -p frozeria_db > backup_$(date +%Y%m%d).sql

# Check database integrity
mysqlcheck -u root -p frozeria_db -a -r

# Optimize tables
php artisan tinker
>>> DB::statement('OPTIMIZE TABLE categories');
>>> DB::statement('OPTIMIZE TABLE products');
```

---

## 📚 Resources

- **Laravel Migrations:** https://laravel.com/docs/migrations
- **Eloquent Relationships:** https://laravel.com/docs/eloquent-relationships
- **MySQL Docs:** https://dev.mysql.com/doc/
- **Database Normalization:** https://en.wikipedia.org/wiki/Database_normalization

---

**Database setup selesai! Anda sudah memahami structure database Frozeria.** 🎉

Untuk pertanyaan lebih lanjut, lihat kode migrations di `database/migrations/` atau dokumentasi Laravel.

## 🚀 Developer's Roadmap - Extending Frozeria

Panduan lengkap untuk developers yang ingin memahami, extend, dan maintain aplikasi Frozeria.

---

## 📋 Documentation Index

```
Quick Links:
├── QUICK_START.md           - Jalankan app dalam 10 menit
├── README.md                - Feature overview
├── INSTALLATION.md          - Detailed setup
├── DATABASE.md              - Database structure & queries
├── PROJECT_STRUCTURE.md     - File organization
├── TESTING.md               - Test scenarios
├── MANIFEST.md              - Complete file checklist
└── DEVELOPER_ROADMAP.md     - File ini (architecture & extension)
```

---

## 🏗️ Aplikasi Architecture

### MVC Pattern

```
┌─────────────────────────────────────────────────┐
│              User (Browser)                     │
└────────────────────┬────────────────────────────┘
                     │ HTTP Request
                     ▼
        ┌────────────────────────────┐
        │       Routes (web.php)     │ Route mapping
        └──────────┬─────────────────┘
                   │
                   ▼
   ┌───────────────────────────────────┐
   │    Controller (ProductController) │ Business Logic
   │    - index(), create(), store()   │
   │    - show(), edit(), update()     │
   │    - destroy()                    │
   └───────────┬───────────────────────┘
               │
       ┌───────┴──────────┐
       │                  │
       ▼                  ▼
   ┌────────────┐    ┌──────────────┐
   │Model       │    │Form Request  │ Validation
   │(Product)   │    │(StoreProduct)│
   └─────┬──────┘    └──────┬───────┘
         │                  │
         └──────────┬───────┘
                    ▼
         ┌────────────────────┐
         │ Database (MySQL)   │ Persistence
         └────────────────────┘
                    │
         ┌──────────┴──────────┐
         │                     │
         ▼                     ▼
    ┌──────────┐         ┌──────────┐
    │categories│         │ products │ Data
    └──────────┘         └──────────┘
                    │
         ┌──────────┘
         │
         ▼
   ┌────────────────┐
   │ View (Blade)   │ Presentation
   │(products/index)│
   └────────┬───────┘
            │
            ▼ HTML + CSS + JavaScript
   ┌────────────────────┐
   │   Browser          │
   │  (User Interface)  │
   └────────────────────┘
```

---

## 📂 Code Organization

### By Responsibility

```
Business Logic Layer:
- Controllers (app/Http/Controllers/)
- Models (app/Models/)

Data Layer:
- Migrations (database/migrations/)
- Seeders (database/seeders/)

Presentation Layer:
- Views (resources/views/)
- CSS (public/css/)
- JavaScript (public/js/)

Validation Layer:
- Form Requests (app/Http/Requests/)

Routing Layer:
- Routes (routes/web.php)
```

### By Feature

```
Product Feature:
├── ProductController.php
├── Product.php (model)
├── StoreProductRequest.php
├── UpdateProductRequest.php
├── products/index.blade.php
├── products/create.blade.php
├── products/edit.blade.php
└── products/show.blade.php

Category Feature:
├── CategoryController.php
├── Category.php (model)
├── StoreCategoryRequest.php
├── UpdateCategoryRequest.php
├── categories/index.blade.php
├── categories/create.blade.php
└── categories/edit.blade.php
```

---

## 🔄 Request Flow Walkthrough

### Contoh: Tambah Produk Baru

```
1. User clicks "Tambah Produk" button
   └─> GET /products/create

2. ProductController@create()
   ├─> Get all categories
   ├─> Return products/create.blade.php
   └─> Browser shows form

3. User fills form and submits
   └─> POST /products (with form data)

4. ProductController@store()
   ├─> Validate with StoreProductRequest
   │   ├─> Check if all required fields present
   │   ├─> Validate image (type, size)
   │   └─> Return errors if validation fails
   ├─> Handle image upload
   │   ├─> Store file to storage/app/public/products/
   │   └─> Get file path
   ├─> Create product in database
   │   ├─> Product::create($validated)
   │   └─> Assign category_id
   ├─> Redirect to index
   └─> Show success message

5. ProductController@index()
   ├─> Get products with pagination
   ├─> Get categories for filter
   ├─> Apply search filter
   ├─> Return products/index.blade.php
   └─> Browser shows product list

6. User sees new product in list
   └─> Success!
```

---

## 🧠 Key Design Patterns Used

### 1. MVC (Model-View-Controller)

```php
// Controller handles request
ProductController::store($request)
  ├─> Validate (Form Request)
  ├─> Process data (Model)
  └─> Return view or redirect

// Model represents data
Product::create($data)  // Interact with database

// View displays data
@foreach($products as $product)
  {{ $product->name }}
```

### 2. Active Record (Eloquent)

```php
// Instead of raw SQL:
$product = Product::find(1);
$product->update(['name' => 'New Name']);

// Instead of:
DB::statement("UPDATE products SET name = ? WHERE id = ?", 
    ['New Name', 1]);
```

### 3. Form Request Validation

```php
// Validation logic separated from controller
ProductController::store(StoreProductRequest $request)
{
    // Validation already done before reaching here
    // $request is guaranteed valid
    Product::create($request->validated());
}
```

### 4. Eager Loading (N+1 Query Prevention)

```php
// Bad: N+1 queries
$products = Product::all();
foreach ($products as $product) {
    echo $product->category->name;  // Query for each product!
}

// Good: Single query with join
$products = Product::with('category')->get();
foreach ($products as $product) {
    echo $product->category->name;  // No additional query
}
```

### 5. Relationship Methods

```php
// Category-Product relationship
class Category extends Model {
    public function products() {
        return $this->hasMany(Product::class);
    }
}

class Product extends Model {
    public function category() {
        return $this->belongsTo(Category::class);
    }
}

// Usage:
$category->products;           // Get all products in category
$product->category;            // Get product's category
$category->products()->count(); // Count products
```

### 6. Accessor (Computed Property)

```php
// Model
class Product extends Model {
    protected $appends = ['stock_status'];
    
    public function getStockStatusAttribute() {
        if ($this->stock == 0) {
            return ['label' => 'Habis', 'class' => 'danger'];
        }
        // ...
    }
}

// Usage in view
{{ $product->stock_status['label'] }}  // Habis/Menipis/Aman
```

---

## 💡 How To: Common Tasks

### 1. Tambah Field Baru ke Products

**Step 1: Create Migration**
```bash
php artisan make:migration add_barcode_to_products --table=products
```

**Step 2: Edit Migration**
```php
public function up(): void {
    Schema::table('products', function (Blueprint $table) {
        $table->string('barcode')->nullable()->unique();
    });
}

public function down(): void {
    Schema::table('products', function (Blueprint $table) {
        $table->dropColumn('barcode');
    });
}
```

**Step 3: Update Model**
```php
class Product extends Model {
    protected $fillable = [
        // ... existing
        'barcode',  // Add this
    ];
}
```

**Step 4: Update Form Request**
```php
class StoreProductRequest extends FormRequest {
    public function rules(): array {
        return [
            // ... existing
            'barcode' => 'nullable|string|unique:products,barcode',
        ];
    }
}
```

**Step 5: Update Views**
```blade
<input type="text" name="barcode" value="{{ old('barcode') }}">
```

**Step 6: Update Controller (optional)**
```php
// Display in show view
{{ $product->barcode }}
```

**Step 7: Run Migration**
```bash
php artisan migrate
```

---

### 2. Tambah Validation Rule Baru

**Edit Form Request:**
```php
// app/Http/Requests/StoreProductRequest.php

public function rules(): array {
    return [
        'name' => 'required|string|max:255|regex:/^[a-zA-Z\s]+$/',
        'stock' => 'required|numeric|min:0|max:999999',
        // Add custom rule
        'selling_price' => [
            'required',
            'numeric',
            'min:0',
            function ($attribute, $value, $fail) {
                if ($value < $this->purchase_price) {
                    $fail('Harga jual harus lebih besar dari harga beli!');
                }
            },
        ],
    ];
}
```

---

### 3. Tambah Feature Baru (Supplier Management)

**Step 1: Create Migration**
```bash
php artisan make:migration create_suppliers_table
php artisan make:migration add_supplier_to_products --table=products
```

**Step 2: Create Model**
```bash
php artisan make:model Supplier
```

**Step 3: Create Controller**
```bash
php artisan make:controller SupplierController
```

**Step 4: Setup Relationship**
```php
// Supplier model
public function products() {
    return $this->hasMany(Product::class);
}

// Product model
public function supplier() {
    return $this->belongsTo(Supplier::class);
}
```

**Step 5: Add Routes**
```php
// routes/web.php
Route::resource('suppliers', SupplierController::class);
```

**Step 6: Create Views**
- Create suppliers/index.blade.php
- Create suppliers/create.blade.php
- Create suppliers/edit.blade.php

---

### 4. Tambah Search Filter

**Already implemented! Lihat:**
```php
// ProductController@index()
$query = Product::with('category');

if ($request->search) {
    $query->where('name', 'like', "%{$request->search}%");
}

if ($request->category_id) {
    $query->where('category_id', $request->category_id);
}
```

**Untuk filter lain, tambah similarly:**
```php
if ($request->min_price) {
    $query->where('selling_price', '>=', $request->min_price);
}

if ($request->max_price) {
    $query->where('selling_price', '<=', $request->max_price);
}
```

---

### 5. Tambah Relationship Query

**Count products per category:**
```php
// Controller
$categories = Category::withCount('products')->get();

// View
{{ $category->products_count }} produk
```

**Get products with category info:**
```php
$products = Product::with('category')
    ->where('stock', '<=', 10)
    ->get();
```

---

## 🧪 Testing New Features

### Manual Testing Checklist

```
□ Feature works in happy path (normal flow)
□ Validation catches invalid input
□ Error messages display correctly
□ Database saves data correctly
□ Related entities updated (if applicable)
□ UI displays new data correctly
□ Mobile responsive
□ Edge cases handled
```

### Automated Testing

```bash
# Create test class
php artisan make:test ProductTest

# Run tests
php artisan test

# Run specific test
php artisan test tests/Feature/ProductTest.php
```

---

## 📊 Database Queries Explained

### Understanding Eloquent Queries

```php
// SELECT * FROM products WHERE category_id = 1
Product::where('category_id', 1)->get();

// SELECT * FROM products WHERE stock = 0 LIMIT 1
Product::where('stock', 0)->first();

// SELECT COUNT(*) FROM products
Product::count();

// SELECT * FROM products LIMIT 10 OFFSET 20 (page 3, 10 per page)
Product::paginate(10); // Automatically handles offset

// SELECT * FROM products LEFT JOIN categories
// WHERE products.category_id = categories.id
Product::join('categories', 'products.category_id', '=', 'categories.id')->get();

// SELECT * FROM products WITH their categories (eager load)
Product::with('category')->get();

// SELECT * FROM products WHERE stock > 10 AND price < 50000
Product::where('stock', '>', 10)
    ->where('selling_price', '<', 50000)
    ->get();

// SELECT * FROM products WHERE stock > 10 OR price < 50000
Product::where('stock', '>', 10)
    ->orWhere('selling_price', '<', 50000)
    ->get();
```

---

## 🔒 Security Best Practices

### Already Implemented:
- ✅ CSRF token (Blade helper)
- ✅ SQL injection prevention (Eloquent ORM)
- ✅ XSS prevention (Blade escaping)
- ✅ File upload validation

### When Extending:

```php
// ✅ Good: Use Eloquent
$product = Product::find($id);

// ❌ Avoid: Raw SQL
$product = DB::statement("SELECT * FROM products WHERE id = $id");

// ✅ Good: Blade escaping
{{ $product->name }}

// ❌ Avoid: Raw output
{!! $product->name !!}  // Only if you trust the data

// ✅ Good: Validate all input
$request->validated()

// ❌ Avoid: Use all input
$product = Product::create($request->all());
```

---

## 🎯 Common Bugs & Solutions

### Bug 1: N+1 Query Problem
```php
// ❌ Problem
$products = Product::all();
foreach ($products as $product) {
    echo $product->category->name;  // Query per product!
}

// ✅ Solution
$products = Product::with('category')->get();
foreach ($products as $product) {
    echo $product->category->name;
}
```

### Bug 2: Image Not Showing
```php
// ❌ Problem: Storage link not created
php artisan storage:link

// ✅ Solution: Create link and verify folder permissions
chmod -R 755 storage/
```

### Bug 3: Validation Not Working
```php
// ❌ Problem: Not using Form Request
public function store(Request $request) {
    Product::create($request->all());  // No validation!
}

// ✅ Solution: Use Form Request
public function store(StoreProductRequest $request) {
    Product::create($request->validated());
}
```

### Bug 4: Data Not Persisting
```php
// ❌ Problem: Model not fillable
protected $fillable = [];  // Empty!

// ✅ Solution: Add fields to fillable
protected $fillable = ['name', 'price', 'stock', ...];
```

---

## 📚 Learning Resources

### Laravel Documentation
- Routing: https://laravel.com/docs/routing
- Controllers: https://laravel.com/docs/controllers
- Eloquent ORM: https://laravel.com/docs/eloquent
- Migrations: https://laravel.com/docs/migrations
- Validation: https://laravel.com/docs/validation
- Blade: https://laravel.com/docs/blade

### Best Practices
- PSR-2: https://www.php-fig.org/psr/psr-2/
- PSR-12: https://www.php-fig.org/psr/psr-12/
- Laravel Best Practices: https://github.com/alexeymezenin/laravel-best-practices

---

## 🚀 Performance Optimization Tips

### 1. Query Optimization

```php
// ❌ Get all data
$products = Product::all();

// ✅ Use pagination
$products = Product::paginate(10);

// ✅ Select specific columns
$products = Product::select('id', 'name', 'price')->get();

// ✅ Use eager loading
$products = Product::with('category')->get();
```

### 2. Caching

```php
// Cache category list (changes rarely)
$categories = Cache::rememberForever('categories', function () {
    return Category::all();
});

// Invalidate cache on update
public function update(UpdateCategoryRequest $request, Category $category) {
    $category->update($request->validated());
    Cache::forget('categories');  // Clear cache
    return redirect('categories');
}
```

### 3. Indexing

Already implemented on:
- Primary keys
- Foreign keys
- `categories.name` (UNIQUE)
- `products.category_id`
- `products.name`
- `products.stock`

---

## 🎨 Customization Guide

### Change Color Scheme

Edit `public/css/style.css`:

```css
:root {
    --primary-color: #0099ff;  /* Change this */
    --success-color: #28a745;
    --warning-color: #ffc107;
    --danger-color: #dc3545;
}
```

### Change Logo/Brand

Edit `resources/views/app.blade.php`:

```blade
<a href="/" class="navbar-brand">
    <i class="bi bi-snow"></i> Frozeria  <!-- Change this -->
</a>
```

### Add New Navigation Item

Edit `resources/views/app.blade.php`:

```blade
<nav class="navbar">
    <a href="/products">Produk</a>
    <a href="/categories">Kategori</a>
    <a href="/reports">Reports</a>  <!-- Add this -->
    <a href="/bantuan">Bantuan</a>
</nav>
```

---

## 📈 Deployment Checklist

```bash
# 1. Set production environment
APP_ENV=production
APP_DEBUG=false

# 2. Generate app key
php artisan key:generate

# 3. Optimize autoloader
composer install --optimize-autoloader --no-dev

# 4. Cache configuration
php artisan config:cache

# 5. Cache routes
php artisan route:cache

# 6. Set permissions
chmod -R 755 storage/ bootstrap/cache/

# 7. Run migrations
php artisan migrate --force

# 8. Verify application
php artisan tinker
>>> App\Models\Product::count()

# 9. Test in browser
# Verify all features work
```

---

## 🆘 Getting Help

1. **Check error log:** `storage/logs/laravel.log`
2. **Read related documentation** in this package
3. **Google the error message** (usually helpful!)
4. **Stack Overflow:** https://stackoverflow.com/questions/tagged/laravel
5. **Laravel Discord:** https://discord.gg/mPZNm7A
6. **Review code comments** in source files

---

## 🎓 Next Steps

1. **Read all documentation** in this folder
2. **Explore the code** - understand how it works
3. **Make small changes** - test your understanding
4. **Add a new feature** - practice the patterns
5. **Deploy** - prepare for production
6. **Maintain** - keep it updated and secure

---

**Selamat! Anda sudah siap sebagai developer Frozeria! 🎉**

Happy coding! 💻✨

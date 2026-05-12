<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;

/**
 * ProductSeeder
 * 
 * Seeder untuk membuat data produk sample di database.
 * Jalankan dengan command: php artisan db:seed --class=ProductSeeder
 * 
 * Membuat produk frozen food dengan berbagai kategori dan harga.
 */
class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Method ini akan dieksekusi saat seeding
     * Membuat 15 produk sample dengan kategori yang berbeda
     * 
     * Data mencakup:
     * - Daging & Seafood: Ayam, Ikan, Udang
     * - Sayuran Beku: Brokoli, Jagung, Wortel
     * - Produk Jadi: Nugget, Bakso, Perkedel
     * - Buah-buahan: Strawberry, Blueberry
     * - Roti & Pastry: Roti Tawar, Croissant
     */
    public function run(): void
    {
        // Ambil semua kategori dari database
        $categories = Category::all();

        // Mapping kategori untuk kemudahan akses
        $daggingSeafood = $categories->where('name', 'Daging & Seafood')->first();
        $sayurBeku = $categories->where('name', 'Sayuran Beku')->first();
        $produkJadi = $categories->where('name', 'Produk Jadi')->first();
        $buah = $categories->where('name', 'Buah-buahan')->first();
        $rotiPastry = $categories->where('name', 'Roti & Pastry')->first();

        // Data produk yang akan diinsert
        $products = [
            // Daging & Seafood
            [
                'category_id' => $daggingSeafood->id,
                'name' => 'Ayam Fillet Beku Premium',
                'unit' => 'kg',
                'stock' => 25,
                'minimum_stock' => 10,
                'selling_price' => 85000,
                'purchase_price' => 60000,
                'weight_size' => '1 kg',
                'storage_location' => 'Rak A1',
                'description' => 'Fillet ayam premium dari peternakan terpilih, sudah dibersihkan dan dibekukan dengan teknologi blast freezing untuk menjaga kualitas.',
            ],
            [
                'category_id' => $daggingSeafood->id,
                'name' => 'Ikan Salmon Fillet',
                'unit' => 'kg',
                'stock' => 15,
                'minimum_stock' => 5,
                'selling_price' => 150000,
                'purchase_price' => 120000,
                'weight_size' => '500 g',
                'storage_location' => 'Rak A2',
                'description' => 'Salmon fillet segar berkualitas tinggi, kaya omega 3 dan protein.',
            ],
            [
                'category_id' => $daggingSeafood->id,
                'name' => 'Udang Vaname Besar',
                'unit' => 'kg',
                'stock' => 0,
                'minimum_stock' => 8,
                'selling_price' => 125000,
                'purchase_price' => 95000,
                'weight_size' => '500 g',
                'storage_location' => 'Rak A3',
                'description' => 'Udang vaname besar ukuran 12-15 ekor per 500g, bersih dan terawat.',
            ],

            // Sayuran Beku
            [
                'category_id' => $sayurBeku->id,
                'name' => 'Brokoli Beku',
                'unit' => 'pack',
                'stock' => 40,
                'minimum_stock' => 15,
                'selling_price' => 35000,
                'purchase_price' => 22000,
                'weight_size' => '500 g',
                'storage_location' => 'Rak B1',
                'description' => 'Brokoli segar yang sudah dibekukan, mempertahankan nutrisi dan kesegaran.',
            ],
            [
                'category_id' => $sayurBeku->id,
                'name' => 'Jagung Manis Beku',
                'unit' => 'pack',
                'stock' => 35,
                'minimum_stock' => 12,
                'selling_price' => 28000,
                'purchase_price' => 18000,
                'weight_size' => '500 g',
                'storage_location' => 'Rak B2',
                'description' => 'Jagung manis dalam butir, sempurna untuk berbagai menu makanan.',
            ],
            [
                'category_id' => $sayurBeku->id,
                'name' => 'Wortel Potong Beku',
                'unit' => 'pack',
                'stock' => 7,
                'minimum_stock' => 10,
                'selling_price' => 32000,
                'purchase_price' => 20000,
                'weight_size' => '500 g',
                'storage_location' => 'Rak B3',
                'description' => 'Wortel yang sudah dipotong dengan ukuran seragam, siap masak.',
            ],

            // Produk Jadi
            [
                'category_id' => $produkJadi->id,
                'name' => 'Nugget Ayam 1kg',
                'unit' => 'box',
                'stock' => 50,
                'minimum_stock' => 20,
                'selling_price' => 65000,
                'purchase_price' => 42000,
                'weight_size' => '1 kg (40 pieces)',
                'storage_location' => 'Rak C1',
                'description' => 'Nugget ayam berkualitas dengan topping tepung roti, mudah digoreng.',
            ],
            [
                'category_id' => $produkJadi->id,
                'name' => 'Bakso Daging Beku',
                'unit' => 'pack',
                'stock' => 30,
                'minimum_stock' => 12,
                'selling_price' => 45000,
                'purchase_price' => 28000,
                'weight_size' => '500 g (20 biji)',
                'storage_location' => 'Rak C2',
                'description' => 'Bakso daging sapi murni dengan bumbu tradisional yang gurih.',
            ],
            [
                'category_id' => $produkJadi->id,
                'name' => 'Perkedel Kentang Beku',
                'unit' => 'pack',
                'stock' => 5,
                'minimum_stock' => 15,
                'selling_price' => 38000,
                'purchase_price' => 24000,
                'weight_size' => '500 g (20 biji)',
                'storage_location' => 'Rak C3',
                'description' => 'Perkedel dari kentang pilihan dengan isian daging, empuk dan lezat.',
            ],

            // Buah-buahan
            [
                'category_id' => $buah->id,
                'name' => 'Strawberry Beku',
                'unit' => 'pack',
                'stock' => 20,
                'minimum_stock' => 8,
                'selling_price' => 55000,
                'purchase_price' => 38000,
                'weight_size' => '500 g',
                'storage_location' => 'Rak D1',
                'description' => 'Strawberry segar yang sudah dibekukan tanpa menambahkan gula.',
            ],
            [
                'category_id' => $buah->id,
                'name' => 'Blueberry Premium',
                'unit' => 'pack',
                'stock' => 12,
                'minimum_stock' => 6,
                'selling_price' => 75000,
                'purchase_price' => 55000,
                'weight_size' => '300 g',
                'storage_location' => 'Rak D2',
                'description' => 'Blueberry premium import, kaya antioksidan dan vitamin.',
            ],

            // Roti & Pastry
            [
                'category_id' => $rotiPastry->id,
                'name' => 'Roti Tawar Putih Beku',
                'unit' => 'pack',
                'stock' => 22,
                'minimum_stock' => 10,
                'selling_price' => 28000,
                'purchase_price' => 18000,
                'weight_size' => '600 g (1 loaf)',
                'storage_location' => 'Rak E1',
                'description' => 'Roti tawar putih lembut, dapat dipanggang atau dimakan langsung.',
            ],
            [
                'category_id' => $rotiPastry->id,
                'name' => 'Croissant Coklat Beku',
                'unit' => 'box',
                'stock' => 18,
                'minimum_stock' => 8,
                'selling_price' => 52000,
                'purchase_price' => 35000,
                'weight_size' => '500 g (8 pcs)',
                'storage_location' => 'Rak E2',
                'description' => 'Croissant dengan isi coklat leleh, sempurna untuk sarapan atau camilan.',
            ],
            [
                'category_id' => $rotiPastry->id,
                'name' => 'Donat Glazur Beku',
                'unit' => 'box',
                'stock' => 26,
                'minimum_stock' => 12,
                'selling_price' => 42000,
                'purchase_price' => 26000,
                'weight_size' => '500 g (10 pcs)',
                'storage_location' => 'Rak E3',
                'description' => 'Donat dengan glazur manis, ringan dan empuk di mulut.',
            ],
        ];

        // Looping untuk insert setiap produk
        foreach ($products as $product) {
            // Menggunakan create() untuk insert langsung
            Product::create($product);
        }
    }
}

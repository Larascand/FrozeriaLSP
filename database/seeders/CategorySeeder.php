<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

/**
 * CategorySeeder
 * 
 * Seeder untuk membuat data kategori sample di database.
 * Jalankan dengan command: php artisan db:seed --class=CategorySeeder
 * 
 * Membuat kategori frozen food yang umum digunakan.
 */
class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Method ini akan dieksekusi saat seeding
     * Membuat 5 kategori default untuk aplikasi Frozeria
     */
    public function run(): void
    {
        // Data kategori yang akan diinsert
        $categories = [
            [
                'name' => 'Daging & Seafood',
                'description' => 'Produk frozen daging dan seafood berkualitas tinggi',
            ],
            [
                'name' => 'Sayuran Beku',
                'description' => 'Sayuran segar yang sudah dibekukan dengan teknik modern',
            ],
            [
                'name' => 'Produk Jadi',
                'description' => 'Produk makanan siap masak atau siap saji',
            ],
            [
                'name' => 'Buah-buahan',
                'description' => 'Buah-buahan segar yang dibekukan',
            ],
            [
                'name' => 'Roti & Pastry',
                'description' => 'Produk roti dan pastry yang sudah dibekukan',
            ],
        ];

        // Looping untuk insert setiap kategori
        foreach ($categories as $category) {
            // Menggunakan create() untuk insert langsung
            Category::create($category);
        }
    }
}

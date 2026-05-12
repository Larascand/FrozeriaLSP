<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * DatabaseSeeder
 * 
 * Main seeder untuk menjalankan semua seeder lainnya.
 * Jalankan dengan command: php artisan db:seed
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * 
     * Memanggil semua seeder yang diinginkan
     * Urutan penting: CategorySeeder harus dijalankan sebelum ProductSeeder
     * karena Product memiliki foreign key ke Category
     */
    public function run(): void
    {
        // Jalankan CategorySeeder terlebih dahulu
        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
        ]);
    }
}

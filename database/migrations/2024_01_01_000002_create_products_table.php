<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * CreateProductsTable
 * 
 * Migration untuk membuat tabel products pada database.
 * Tabel ini menyimpan data produk frozen food dengan relasi ke categories.
 * 
 * Fields:
 * - id: Primary key auto increment
 * - category_id: Foreign key ke tabel categories
 * - image: Path foto produk
 * - name: Nama produk
 * - unit: Satuan produk (pcs, pack, box, kg, liter, dll)
 * - stock: Jumlah stok saat ini
 * - minimum_stock: Batas minimal stok untuk alert
 * - selling_price: Harga jual produk
 * - purchase_price: Harga beli produk
 * - weight_size: Berat atau ukuran produk
 * - storage_location: Lokasi penyimpanan produk
 * - description: Deskripsi produk
 * - created_at: Timestamp pembuatan
 * - updated_at: Timestamp update terakhir
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Eksekusi untuk membuat tabel products
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            // Primary key
            $table->id();

            // Foreign key ke tabel categories
            // set null: jika kategori dihapus, produk tetap ada tanpa kategori
            $table->foreignId('category_id')
                ->nullable()
                ->constrained('categories')
                ->nullOnDelete();

            // Foto/gambar produk (nullable karena bisa tidak ada saat pertama kali)
            $table->string('image')->nullable();

            // Informasi dasar produk
            $table->string('name');
            $table->string('unit');

            // Informasi stok
            $table->integer('stock')->default(0);
            $table->integer('minimum_stock')->default(0);

            // Informasi harga (decimal untuk akurasi moneter)
            $table->decimal('selling_price', 15, 2);
            $table->decimal('purchase_price', 15, 2);

            // Informasi tambahan produk
            $table->string('weight_size');
            $table->string('storage_location');

            // Deskripsi produk
            $table->text('description')->nullable();

            // Timestamp pembuatan dan update
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     * 
     * Rollback untuk menghapus tabel products
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

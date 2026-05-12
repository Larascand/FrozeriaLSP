<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * CreateCategoriesTable
 * 
 * Migration untuk membuat tabel categories pada database.
 * Tabel ini menyimpan data kategori produk frozen food.
 * 
 * Fields:
 * - id: Primary key auto increment
 * - name: Nama kategori
 * - description: Deskripsi kategori
 * - created_at: Timestamp pembuatan
 * - updated_at: Timestamp update terakhir
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Eksekusi untuk membuat tabel categories
     */
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            // Primary key
            $table->id();

            // Nama kategori (unique untuk mencegah duplikasi)
            $table->string('name')->unique();

            // Deskripsi kategori
            $table->text('description')->nullable();

            // Timestamp pembuatan dan update
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     * 
     * Rollback untuk menghapus tabel categories
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};

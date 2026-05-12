<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HelpController;
use Illuminate\Support\Facades\Route;

/**
 * Routes untuk aplikasi Frozeria
 * 
 * Aplikasi sistem stok opname frozen food dengan fitur:
 * - Dashboard statistik
 * - CRUD Produk
 * - CRUD Kategori
 * - Upload gambar
 * - Search dan filter
 * - Halaman bantuan
 */

/**
 * Route: Dashboard / Home
 * 
 * GET / → DashboardController@index
 * Menampilkan halaman dashboard dengan statistik stok
 */
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

/**
 * Route: Products
 * 
 * Routes untuk CRUD produk:
 * - GET    /products           → ProductController@index (daftar produk)
 * - GET    /products/create    → ProductController@create (form tambah)
 * - POST   /products           → ProductController@store (simpan)
 * - GET    /products/{id}      → ProductController@show (detail)
 * - GET    /products/{id}/edit → ProductController@edit (form edit)
 * - PUT    /products/{id}      → ProductController@update (update)
 * - DELETE /products/{id}      → ProductController@destroy (hapus)
 * 
 * Menggunakan Route::resource yang otomatis menggenerate semua routes RESTful
 */
Route::resource('products', ProductController::class);

/**
 * Route: Categories
 * 
 * Routes untuk CRUD kategori:
 * - GET    /categories         → CategoryController@index (daftar kategori)
 * - GET    /categories/create  → CategoryController@create (form tambah)
 * - POST   /categories         → CategoryController@store (simpan)
 * - GET    /categories/{id}/edit → CategoryController@edit (form edit)
 * - PUT    /categories/{id}    → CategoryController@update (update)
 * - DELETE /categories/{id}    → CategoryController@destroy (hapus)
 * 
 * Tidak ada route show untuk kategori (optional)
 */
Route::resource('categories', CategoryController::class)->except('show');

/**
 * Route: Help / Bantuan
 * 
 * GET /bantuan → HelpController@index
 * Menampilkan halaman bantuan dan panduan penggunaan
 */
Route::get('/bantuan', [HelpController::class, 'index'])->name('help');


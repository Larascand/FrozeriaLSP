<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * CategoryController
 * 
 * Controller untuk mengelola kategori produk frozen food.
 * Menangani CRUD operations (Create, Read, Update, Delete) untuk kategori.
 * 
 * Routes:
 * - GET  /categories           → index (daftar kategori)
 * - GET  /categories/create    → create (form tambah)
 * - POST /categories           → store (simpan ke database)
 * - GET  /categories/{id}/edit → edit (form edit)
 * - PUT  /categories/{id}      → update (update ke database)
 * - DELETE /categories/{id}    → destroy (hapus dari database)
 */
class CategoryController extends Controller
{
    /**
     * Tampilkan daftar semua kategori dengan jumlah produk per kategori.
     * 
     * Logic:
     * 1. Ambil semua kategori dari database
     * 2. Untuk setiap kategori, hitung jumlah produk yang terkait
     * 3. Return view dengan data kategori
     * 
     * @return View
     */
    public function index(): View
    {
        // Ambil semua kategori dengan jumlah produk (menggunakan withCount)
        // withCount akan menambahkan attribute 'products_count' pada setiap kategori
        $categories = Category::withCount('products')->get();

        return view('categories.index', ['categories' => $categories]);
    }

    /**
     * Tampilkan form untuk membuat kategori baru.
     * 
     * @return View
     */
    public function create(): View
    {
        return view('categories.create');
    }

    /**
     * Simpan kategori baru ke database.
     * 
     * Logic:
     * 1. Validasi data menggunakan StoreCategoryRequest
     * 2. Create kategori dengan data yang sudah divalidasi
     * 3. Redirect ke halaman kategori dengan flash message sukses
     * 
     * @param StoreCategoryRequest $request
     * @return RedirectResponse
     */
    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        // Dapatkan data yang sudah divalidasi
        $validated = $request->validated();

        // Create kategori dengan data yang sudah divalidasi
        Category::create($validated);

        // Redirect ke halaman kategori dengan flash message sukses
        return redirect()->route('categories.index')
                         ->with('success', 'Kategori berhasil ditambahkan!');
    }

    /**
     * Tampilkan form untuk mengedit kategori.
     * 
     * Logic:
     * 1. Ambil kategori berdasarkan id
     * 2. Return view form edit dengan data kategori
     * 
     * @param Category $category
     * @return View
     */
    public function edit(Category $category): View
    {
        return view('categories.edit', ['category' => $category]);
    }

    /**
     * Update kategori di database.
     * 
     * Logic:
     * 1. Validasi data menggunakan UpdateCategoryRequest
     * 2. Update kategori dengan data yang sudah divalidasi
     * 3. Redirect ke halaman kategori dengan flash message sukses
     * 
     * @param UpdateCategoryRequest $request
     * @param Category $category
     * @return RedirectResponse
     */
    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        // Dapatkan data yang sudah divalidasi
        $validated = $request->validated();

        // Update kategori dengan data yang sudah divalidasi
        $category->update($validated);

        // Redirect ke halaman kategori dengan flash message sukses
        return redirect()->route('categories.index')
                         ->with('success', 'Kategori berhasil diperbarui!');
    }

    /**
     * Hapus kategori dari database.
     * 
     * Logic:
     * 1. Ambil kategori berdasarkan id
     * 2. Hapus kategori (produk yang terkait tetap ada dan menjadi tidak berkategori)
     * 3. Redirect ke halaman kategori dengan flash message sukses
     * 
     * @param Category $category
     * @return RedirectResponse
     */
    public function destroy(Category $category): RedirectResponse
    {
        // Hapus kategori dari database
        $category->delete();

        // Redirect ke halaman kategori dengan flash message sukses
        return redirect()->route('categories.index')
                         ->with('success', 'Kategori berhasil dihapus!');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

/**
 * ProductController
 * 
 * Controller untuk mengelola produk frozen food.
 * Menangani CRUD operations (Create, Read, Update, Delete) untuk produk.
 * Termasuk upload gambar, search, filter, dan pagination.
 * 
 * Routes:
 * - GET  /products           → index (daftar produk)
 * - GET  /products/create    → create (form tambah)
 * - POST /products           → store (simpan ke database)
 * - GET  /products/{id}      → show (detail produk)
 * - GET  /products/{id}/edit → edit (form edit)
 * - PUT  /products/{id}      → update (update ke database)
 * - DELETE /products/{id}    → destroy (hapus dari database)
 */
class ProductController extends Controller
{
    /**
     * Tampilkan daftar semua produk dengan pagination, search, dan filter.
     * 
     * Logic:
     * 1. Ambil query dari request (search dan category_id)
     * 2. Gunakan eager loading untuk kategori
     * 3. Filter berdasarkan search (nama produk)
     * 4. Filter berdasarkan kategori jika ada
     * 5. Paginate dengan 10 item per halaman
     * 6. Hitung statistik untuk dashboard
     * 
     * @return View
     */
    public function index(): View
    {
        // Ambil parameter search dan category_id dari query string
        $search = request()->query('search', '');
        $categoryId = request()->query('category_id', '');

        // Query awal dengan eager loading kategori
        // Eager loading mencegah N+1 query problem
        $query = Product::with('category');

        // Filter berdasarkan search (nama produk)
        if ($search) {
            $query->where('name', 'like', '%' . $search . '%');
        }

        // Filter berdasarkan kategori jika ada
        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        // Paginate hasil dengan 10 item per halaman
        $products = $query->paginate(10);

        // Hitung statistik stok untuk dashboard
        // Total produk di database (tanpa filter)
        $totalProducts = Product::count();

        // Total kategori
        $totalCategories = Category::count();

        // Stok menipis: stock <= minimum_stock dan stock > 0
        $lowStock = Product::whereRaw('stock <= minimum_stock AND stock > 0')->count();

        // Stok habis: stock = 0
        $outOfStock = Product::where('stock', 0)->count();

        // Ambil semua kategori untuk filter dropdown
        $categories = Category::all();

        // Return view dengan data
        return view('products.index', [
            'products' => $products,
            'categories' => $categories,
            'search' => $search,
            'categoryId' => $categoryId,
            'totalProducts' => $totalProducts,
            'totalCategories' => $totalCategories,
            'lowStock' => $lowStock,
            'outOfStock' => $outOfStock,
        ]);
    }

    /**
     * Tampilkan form untuk membuat produk baru.
     * 
     * @return View
     */
    public function create(): View
    {
        // Ambil semua kategori untuk dropdown di form
        $categories = Category::all();

        return view('products.create', ['categories' => $categories]);
    }

    /**
     * Simpan produk baru ke database.
     * 
     * Logic:
     * 1. Validasi data menggunakan StoreProductRequest
     * 2. Jika ada upload gambar, simpan ke storage
     * 3. Create produk dengan data yang sudah divalidasi
     * 4. Redirect ke halaman detail dengan flash message sukses
     * 
     * @param StoreProductRequest $request
     * @return RedirectResponse
     */
    public function store(StoreProductRequest $request): RedirectResponse
    {
        // Dapatkan data yang sudah divalidasi
        $validated = $request->validated();

        // Handle upload gambar
        if ($request->hasFile('image')) {
            // Simpan gambar ke folder storage/app/public/products
            // File akan tersimpan dengan nama file original
            $imagePath = $request->file('image')->store('products', 'public');
            $validated['image'] = $imagePath;
        }

        // Create produk dengan data yang sudah divalidasi
        Product::create($validated);

        // Redirect ke halaman produk dengan flash message sukses
        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil ditambahkan!');
    }

    /**
     * Tampilkan detail produk tertentu.
     * 
     * Logic:
     * 1. Ambil produk dengan eager loading kategori
     * 2. Return view dengan data produk lengkap
     * 
     * @param Product $product
     * @return View
     */
    public function show(Product $product): View
    {
        // Load kategori jika belum di-load
        $product->load('category');

        return view('products.show', ['product' => $product]);
    }

    /**
     * Tampilkan form untuk mengedit produk.
     * 
     * Logic:
     * 1. Ambil produk berdasarkan id
     * 2. Ambil semua kategori untuk dropdown
     * 3. Return view form edit dengan data produk
     * 
     * @param Product $product
     * @return View
     */
    public function edit(Product $product): View
    {
        // Ambil semua kategori untuk dropdown
        $categories = Category::all();

        return view('products.edit', [
            'product' => $product,
            'categories' => $categories,
        ]);
    }

    /**
     * Update produk di database.
     * 
     * Logic:
     * 1. Validasi data menggunakan UpdateProductRequest
     * 2. Jika ada upload gambar baru, hapus gambar lama dan simpan yang baru
     * 3. Update produk dengan data yang sudah divalidasi
     * 4. Redirect ke halaman detail dengan flash message sukses
     * 
     * @param UpdateProductRequest $request
     * @param Product $product
     * @return RedirectResponse
     */
    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        // Dapatkan data yang sudah divalidasi
        $validated = $request->validated();

        // Handle upload gambar baru
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            // Simpan gambar baru
            $imagePath = $request->file('image')->store('products', 'public');
            $validated['image'] = $imagePath;
        }

        // Update produk dengan data yang sudah divalidasi
        $product->update($validated);

        // Redirect ke halaman detail dengan flash message sukses
        return redirect()->route('products.show', $product->id)
                         ->with('success', 'Produk berhasil diperbarui!');
    }

    /**
     * Hapus produk dari database.
     * 
     * Logic:
     * 1. Ambil produk berdasarkan id
     * 2. Hapus gambar dari storage jika ada
     * 3. Hapus produk dari database
     * 4. Redirect ke halaman produk dengan flash message sukses
     * 
     * @param Product $product
     * @return RedirectResponse
     */
    public function destroy(Product $product): RedirectResponse
    {
        // Hapus gambar jika ada
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        // Hapus produk dari database
        $product->delete();

        // Redirect ke halaman produk dengan flash message sukses
        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil dihapus!');
    }
}

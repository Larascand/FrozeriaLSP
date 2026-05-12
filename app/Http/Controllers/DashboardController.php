<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\View\View;

/**
 * DashboardController
 * 
 * Controller untuk menampilkan halaman dashboard/home aplikasi.
 * Menampilkan statistik stok dan overview produk.
 */
class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard dengan statistik.
     * 
     * Logic:
     * 1. Hitung total produk
     * 2. Hitung total kategori
     * 3. Hitung produk dengan stok menipis
     * 4. Hitung produk dengan stok habis
     * 5. Ambil data produk terbaru
     * 6. Return view dengan semua statistik
     * 
     * @return View
     */
    public function index(): View
    {
        // Ambil parameter search dan filter kategori dari query string
        $search = request()->query('search', '');
        $categoryId = request()->query('category_id', '');

        // Query produk dengan eager loading kategori agar tidak kena N+1 query
        $query = Product::with('category');

        // Filter berdasarkan nama produk jika ada keyword search
        if ($search) {
            $query->where('name', 'like', '%' . $search . '%');
        }

        // Filter berdasarkan kategori jika dipilih
        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        // Paginate produk untuk ditampilkan di dashboard
        $products = $query->paginate(10);

        // Hitung total produk di database
        $totalProducts = Product::count();

        // Hitung total kategori
        $totalCategories = Category::count();

        // Hitung stok menipis: stock <= minimum_stock dan stock > 0
        $lowStock = Product::whereRaw('stock <= minimum_stock AND stock > 0')->count();

        // Hitung stok habis: stock = 0
        $outOfStock = Product::where('stock', 0)->count();

        // Ambil semua kategori untuk dropdown filter
        $categories = Category::all();

        // Return view dengan semua data statistik
        return view('dashboard', [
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
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * StoreProductRequest
 * 
 * Form Request untuk validasi data saat membuat produk baru.
 * Gunakan dalam ProductController@store()
 * 
 * Rules yang divalidasi:
 * - name: Wajib, string, max 255 karakter
 * - category_id: Wajib, harus ada di tabel categories
 * - unit: Wajib, string, max 100 karakter
 * - stock: Wajib, numeric, minimal 0
 * - minimum_stock: Wajib, numeric, minimal 0
 * - selling_price: Wajib, numeric, minimal 0
 * - purchase_price: Wajib, numeric, minimal 0
 * - weight_size: Wajib, string, max 100 karakter
 * - storage_location: Wajib, string, max 255 karakter
 * - image: Opsional, file, jpg/png/jpeg, max 2MB
 * - description: Opsional, string
 */
class StoreProductRequest extends FormRequest
{
    /**
     * Tentukan apakah user diizinkan membuat request ini.
     * 
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Dapatkan aturan validasi yang berlaku untuk request.
     * 
     * Mengembalikan array dari rules validasi
     * Setiap field memiliki satu atau lebih rule
     * 
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            // Validasi nama produk
            'name' => ['required', 'string', 'max:255'],
            
            // Validasi kategori - harus ada di tabel categories
            'category_id' => ['required', 'exists:categories,id'],
            
            // Validasi satuan produk
            'unit' => ['required', 'string', 'max:100'],
            
            // Validasi stok - harus angka, minimal 0
            'stock' => ['required', 'numeric', 'min:0'],
            
            // Validasi minimum stok - harus angka, minimal 0
            'minimum_stock' => ['required', 'numeric', 'min:0'],
            
            // Validasi harga jual - harus angka, minimal 0
            'selling_price' => ['required', 'numeric', 'min:0'],
            
            // Validasi harga beli - harus angka, minimal 0
            'purchase_price' => ['required', 'numeric', 'min:0'],
            
            // Validasi berat/ukuran produk
            'weight_size' => ['required', 'string', 'max:100'],
            
            // Validasi lokasi penyimpanan
            'storage_location' => ['required', 'string', 'max:255'],
            
            // Validasi gambar - opsional, harus image, max 2MB
            'image' => ['nullable', 'image', 'mimes:jpg,png,jpeg', 'max:2048'],
            
            // Validasi deskripsi - opsional
            'description' => ['nullable', 'string'],
        ];
    }

    /**
     * Dapatkan pesan error custom untuk validasi.
     * 
     * Mengembalikan pesan error yang lebih user-friendly
     * 
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama produk wajib diisi.',
            'name.string' => 'Nama produk harus berupa teks.',
            'name.max' => 'Nama produk maksimal 255 karakter.',
            
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            
            'unit.required' => 'Satuan produk wajib diisi.',
            'unit.string' => 'Satuan produk harus berupa teks.',
            
            'stock.required' => 'Stok produk wajib diisi.',
            'stock.numeric' => 'Stok harus berupa angka.',
            'stock.min' => 'Stok tidak boleh negatif.',
            
            'minimum_stock.required' => 'Minimum stok wajib diisi.',
            'minimum_stock.numeric' => 'Minimum stok harus berupa angka.',
            'minimum_stock.min' => 'Minimum stok tidak boleh negatif.',
            
            'selling_price.required' => 'Harga jual wajib diisi.',
            'selling_price.numeric' => 'Harga jual harus berupa angka.',
            'selling_price.min' => 'Harga jual tidak boleh negatif.',
            
            'purchase_price.required' => 'Harga beli wajib diisi.',
            'purchase_price.numeric' => 'Harga beli harus berupa angka.',
            'purchase_price.min' => 'Harga beli tidak boleh negatif.',
            
            'weight_size.required' => 'Berat/ukuran produk wajib diisi.',
            'weight_size.string' => 'Berat/ukuran harus berupa teks.',
            
            'storage_location.required' => 'Lokasi penyimpanan wajib diisi.',
            'storage_location.string' => 'Lokasi penyimpanan harus berupa teks.',
            
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Gambar harus dalam format jpg, png, atau jpeg.',
            'image.max' => 'Ukuran gambar maksimal 2MB.',
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * StoreCategoryRequest
 * 
 * Form Request untuk validasi data saat membuat kategori baru.
 * Gunakan dalam CategoryController@store()
 * 
 * Rules yang divalidasi:
 * - name: Wajib, string, max 255, unique
 * - description: Opsional, string
 */
class StoreCategoryRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            // Validasi nama kategori - wajib, unique
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
            
            // Validasi deskripsi - opsional
            'description' => ['nullable', 'string'],
        ];
    }

    /**
     * Dapatkan pesan error custom untuk validasi.
     * 
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.string' => 'Nama kategori harus berupa teks.',
            'name.max' => 'Nama kategori maksimal 255 karakter.',
            'name.unique' => 'Nama kategori sudah ada, silakan gunakan nama yang berbeda.',
        ];
    }
}

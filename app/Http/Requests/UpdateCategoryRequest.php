<?php

namespace App\Http\Requests;

use App\Models\Category;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * UpdateCategoryRequest
 * 
 * Form Request untuk validasi data saat mengupdate kategori.
 * Gunakan dalam CategoryController@update()
 * 
 * Rules yang divalidasi:
 * - name: Wajib, string, max 255, unique except current id
 * - description: Opsional, string
 */
class UpdateCategoryRequest extends FormRequest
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
     * Menggunakan unique:categories,name,{id}
     * Ini berarti name harus unique kecuali untuk id kategori yang sedang diupdate
     * 
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            // Validasi nama kategori - wajib, unique kecuali untuk kategori ini
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'name')->ignore($this->route('category')),
            ],
            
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

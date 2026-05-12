<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * HelpController
 * 
 * Controller untuk menampilkan halaman bantuan aplikasi.
 * Menampilkan tutorial dan panduan penggunaan Frozeria.
 *
 * Jangan dihapus jika route /bantuan masih dipakai, karena route tersebut
 * langsung memanggil controller ini.
 */
class HelpController extends Controller
{
    /**
     * Tampilkan halaman bantuan.
     * 
     * Fungsi:
     * Mengirim halaman bantuan ke user supaya mereka bisa membaca panduan
     * penggunaan aplikasi.
     * 
     * @return View
     */
    public function index(): View
    {
        return view('help');
    }
}

<?php

namespace App\Http\Controllers;

/**
 * Controller dasar untuk semua controller di aplikasi ini.
 *
 * Fungsinya sebagai induk bersama supaya controller lain bisa mewarisi
 * struktur yang sama dan mengikuti pola Laravel.
 *
 * Jangan dihapus, karena controller seperti DashboardController,
 * ProductController, CategoryController, dan HelpController masih
 * mewarisi class ini. Kalau dihapus, controller-controller itu akan error.
 */
abstract class Controller
{
    // Class ini sengaja dibiarkan kosong sebagai base class bersama.
}

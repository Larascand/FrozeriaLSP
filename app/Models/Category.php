<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Category Model
 * 
 * Model ini merepresentasikan tabel categories di database.
 * Menggunakan Eloquent ORM untuk interaksi database.
 * 
 * Relationships:
 * - hasMany: Satu kategori memiliki banyak produk
 * 
 * Attributes:
 * - id: Primary key
 * - name: Nama kategori
 * - description: Deskripsi kategori
 * - created_at: Timestamp pembuatan
 * - updated_at: Timestamp update
 */
class Category extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang digunakan
     * 
     * @var string
     */
    protected $table = 'categories';

    /**
     * Primary key dari tabel
     * 
     * @var string
     */
    protected $primaryKey = 'id';

    /**
     * Attribute yang dapat diisi (mass assignment)
     * 
     * @var array
     */
    protected $fillable = [
        'name',
        'description',
    ];

    /**
     * Relasi: Satu kategori memiliki banyak produk
     * 
     * Menggunakan Eloquent relationship hasMany
        * Ketika suatu kategori dihapus, produk yang terkait tetap ada dan
        * category_id mereka akan menjadi null.
     * 
     * @return HasMany
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}

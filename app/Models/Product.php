<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Product Model
 * 
 * Model ini merepresentasikan tabel products di database.
 * Menggunakan Eloquent ORM untuk interaksi database.
 * 
 * Relationships:
 * - belongsTo: Produk dimiliki oleh satu kategori
 * 
 * Attributes:
 * - id: Primary key
 * - category_id: Foreign key ke kategori
 * - image: Path foto produk
 * - name: Nama produk
 * - unit: Satuan produk
 * - stock: Jumlah stok saat ini
 * - minimum_stock: Batas minimal stok
 * - selling_price: Harga jual
 * - purchase_price: Harga beli
 * - weight_size: Berat atau ukuran
 * - storage_location: Lokasi penyimpanan
 * - description: Deskripsi produk
 * - created_at: Timestamp pembuatan
 * - updated_at: Timestamp update
 */
class Product extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang digunakan
     * 
     * @var string
     */
    protected $table = 'products';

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
        'category_id',
        'image',
        'name',
        'unit',
        'stock',
        'minimum_stock',
        'selling_price',
        'purchase_price',
        'weight_size',
        'storage_location',
        'description',
    ];

    /**
     * Cast attribute ke tipe data yang sesuai
     * 
     * Casting membantu untuk konversi tipe data otomatis
     * - stock dan minimum_stock dicast sebagai integer
     * - selling_price dan purchase_price dicast sebagai decimal
     * 
     * @var array
     */
    protected $casts = [
        'stock' => 'integer',
        'minimum_stock' => 'integer',
        'selling_price' => 'decimal:2',
        'purchase_price' => 'decimal:2',
    ];

    /**
     * Relasi: Produk dimiliki oleh satu kategori
     * 
     * Menggunakan Eloquent relationship belongsTo
        * Produk bisa tetap ada tanpa kategori jika kategori asalnya dihapus
     * 
     * @return BelongsTo
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Accessor: Nama kategori produk
     * 
     * Mengembalikan nama kategori jika ada, atau label fallback
     * saat produk tidak lagi memiliki kategori.
     * 
     * @return string
     */
    public function getCategoryNameAttribute(): string
    {
        return $this->category?->name ?? 'Tidak berkategori';
    }

    /**
     * Accessor: Status stok produk
     * 
     * Method untuk menentukan status stok berdasarkan nilai stock dan minimum_stock
     * 
     * Logic:
     * - Jika stock = 0 → Status "Stok Habis" (class badge danger)
     * - Jika stock <= minimum_stock → Status "Stok Menipis" (class badge warning)
     * - Jika stock > minimum_stock → Status "Stok Aman" (class badge success)
     * 
     * @return array
     */
    public function getStockStatusAttribute(): array
    {
        if ($this->stock == 0) {
            return [
                'label' => 'Stok Habis',
                'class' => 'danger',
            ];
        } elseif ($this->stock <= $this->minimum_stock) {
            return [
                'label' => 'Stok Menipis',
                'class' => 'warning',
            ];
        } else {
            return [
                'label' => 'Stok Aman',
                'class' => 'success',
            ];
        }
    }

    /**
     * Method: Hitung profit (selisih harga jual dan beli)
     * 
     * Menghitung keuntungan dari selisih harga jual dan harga beli
     * 
     * @return float
     */
    public function getProfit(): float
    {
        return $this->selling_price - $this->purchase_price;
    }

    /**
     * Method: Hitung margin profit dalam persen
     * 
     * Menghitung margin keuntungan dalam persentase
     * Formula: (Profit / Harga Beli) * 100
     * 
     * @return float
     */
    public function getProfitMargin(): float
    {
        if ($this->purchase_price == 0) {
            return 0;
        }
        return ($this->getProfit() / $this->purchase_price) * 100;
    }

    /**
     * Method: Hitung total nilai stok
     * 
     * Menghitung total nilai dari seluruh stok produk
     * Formula: Stok * Harga Beli
     * 
     * @return float
     */
    public function getTotalStockValue(): float
    {
        return $this->stock * $this->purchase_price;
    }
}

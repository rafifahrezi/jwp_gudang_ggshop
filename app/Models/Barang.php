<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Illuminate\Database\Eloquent\SoftDeletes;

class Barang extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'barangs';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'category_id',
        'code',
        'name',
        'price',
        'brand',
        'stock',
        'minimum_stock',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'stock' => 'integer',
        'minimum_stock' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the category that owns the barang.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get all barang masuk for this item.
     */
    public function barangMasuk()
    {
        return $this->hasMany(BarangMasuk::class);
    }

    /**
     * Get all barang keluar for this item.
     */
    public function barangKeluar()
    {
        return $this->hasMany(BarangKeluar::class);
    }

    /**
     * Scope: Get items with low stock
     */
    public function scopeLowStock($query)
    {
        return $query->whereRaw('stock <= minimum_stock');
    }

    /**
     * Scope: Get items out of stock
     */
    public function scopeOutOfStock($query)
    {
        return $query->where('stock', '<=', 0);
    }

    /**
     * Scope: Get items by category
     */
    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    /**
     * Scope: Search by name or code
     */
    public function scopeSearch($query, $search)
    {
        return $query->where('name', 'like', "%{$search}%")
            ->orWhere('code', 'like', "%{$search}%")
            ->orWhere('brand', 'like', "%{$search}%");
    }

    /**
     * Check if item is low stock
     */
    public function isLowStock()
    {
        return $this->stock <= $this->minimum_stock;
    }

    /**
     * Check if item is out of stock
     */
    public function isOutOfStock()
    {
        return $this->stock <= 0;
    }

    /**
     * Get stock status
     */
    public function getStockStatus()
    {
        if ($this->isOutOfStock()) {
            return 'out_of_stock';
        } elseif ($this->isLowStock()) {
            return 'low_stock';
        }
        return 'available';
    }

    /**
     * Get stock status label
     */
    public function getStockStatusLabel()
    {
        $status = $this->getStockStatus();

        return match ($status) {
            'out_of_stock' => 'Habis',
            'low_stock' => 'Menipis',
            'available' => 'Tersedia',
            default => 'Unknown',
        };
    }

    /**
     * Get stock status color
     */
    public function getStockStatusColor()
    {
        $status = $this->getStockStatus();

        return match ($status) {
            'out_of_stock' => '#EF4444',
            'low_stock' => '#F59E0B',
            'available' => '#10B981',
            default => '#64748B',
        };
    }
}

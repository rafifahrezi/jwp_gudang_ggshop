<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'category';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get all items in this category.
     */
    public function barangs()
    {
        return $this->hasMany(Barang::class);
    }
    // alias
    public function items()
    {
        return $this->hasMany(Barang::class);
    }

    /**
     * Scope: Get active categories
     */
    // public function scopeActive($query)
    // {
    //     return $query->whereNull('deleted_at');
    // }

    /**
     * Scope: Search by name
     */
    // public function scopeSearch($query, $search)
    // {
    //     return $query->where('name', 'like', "%{$search}%")
    //         ->orWhere('description', 'like', "%{$search}%");
    // }

    /**
     * Get total items count in category
     */
    public function getItemsCount()
    {
        return $this->barangs()->count();
    }

    /**
     * Get total stock in category
     */
    public function getTotalStock()
    {
        return $this->barangs()->sum('stock');
    }

    /**
     * Get low stock items count
     */
    public function getLowStockCount()
    {
        return $this->barangs()->lowStock()->count();
    }
}

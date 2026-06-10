<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BarangMasuk extends Model
{
    use HasFactory;

    /**
     * Field yang diizinkan untuk mass-assignment.
     */
    protected $fillable = [
        'item_id',
        'user_id',
        'quantity',
        'incoming_date',
        'note',
    ];

    /**
     * Casting tipe data agar Laravel otomatis mengubah formatnya.
     */
    protected $casts = [
        'incoming_date' => 'date',
        'quantity'      => 'integer',
    ];

    /**
     * Relasi ke model Barang.
     * Karena foreign key-nya 'item_id' (bukan standar 'barang_id'),
     * kita harus mendefinisikannya secara eksplisit di parameter kedua.
     */
    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'item_id');
    }

    /**
     * Relasi ke model User (Pengguna yang mencatat).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

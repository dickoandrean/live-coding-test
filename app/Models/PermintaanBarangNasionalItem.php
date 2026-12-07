<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermintaanBarangNasionalItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'permintaan_barang_nasional_id',
        'product_id',
        'qty_requested',
        'qty_approved',
        'harga_satuan',
        'subtotal',
    ];

    protected $casts = [
        'qty_requested' => 'integer',
        'qty_approved' => 'integer',
        'harga_satuan' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function permintaan(): BelongsTo
    {
        return $this->belongsTo(PermintaanBarangNasional::class, 'permintaan_barang_nasional_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}

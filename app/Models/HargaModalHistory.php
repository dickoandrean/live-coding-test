<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HargaModalHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'mitra_product_id',
        'harga_modal_lama',
        'harga_modal_baru',
        'changed_by',
        'catatan',
        'changed_at',
    ];

    protected $casts = [
        'harga_modal_lama' => 'decimal:2',
        'harga_modal_baru' => 'decimal:2',
        'changed_at' => 'datetime',
    ];

    public function mitraProduct(): BelongsTo
    {
        return $this->belongsTo(MitraProduct::class);
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}

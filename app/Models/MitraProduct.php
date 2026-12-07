<?php

namespace App\Models;

use App\Traits\BelongsToMitra;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MitraProduct extends Model
{
    use BelongsToMitra, HasFactory;

    protected $fillable = [
        'mitra_id',
        'sku',
        'name',
        'unit',
        'harga_modal',
        'harga_jual',
        'is_active',
    ];

    protected $casts = [
        'harga_modal' => 'decimal:2',
        'harga_jual' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function hargaModalHistories(): HasMany
    {
        return $this->hasMany(HargaModalHistory::class)->latest('changed_at');
    }
}

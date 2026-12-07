<?php

namespace App\Models;

use App\Enums\PbnStatus;
use App\Traits\BelongsToOutlet;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PermintaanBarangNasional extends Model
{
    use BelongsToOutlet, HasFactory;

    protected $fillable = [
        'nomor_pbn',
        'outlet_id',
        'requested_by',
        'approved_by',
        'tanggal_permintaan',
        'approved_at',
        'status',
        'catatan',
    ];

    protected $casts = [
        'tanggal_permintaan' => 'date',
        'approved_at' => 'datetime',
        'status' => PbnStatus::class,
    ];

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(PermintaanBarangNasionalItem::class);
    }
}

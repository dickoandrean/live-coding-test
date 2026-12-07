<?php

namespace App\Models;

use App\Traits\BelongsToMitra;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengajuanHargaModal extends Model
{
    use BelongsToMitra;

    protected $table = 'pengajuan_harga_modals';

    protected $guarded = ['*'];

    protected $casts = [
        'harga_modal_lama' => 'decimal:2',
        'harga_modal_baru' => 'decimal:2',
        'reviewed_at' => 'datetime',
    ];

    public static array $statuses = [
        'pending' => 'Pending',
        'approved' => 'Approved',
        'rejected' => 'Rejected',
    ];

    public function mitra(): BelongsTo
    {
        return $this->belongsTo(Mitra::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(
            MitraProduct::class,
            'mitra_product_id'
        );
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'requested_by'
        );
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'reviewed_by'
        );
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where(
            $this->qualifyColumn('status'),
            'pending'
        );
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }
}
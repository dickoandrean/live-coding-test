<?php

namespace App\Traits;

use App\Models\Outlet;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToOutlet
{
    protected static function bootBelongsToOutlet(): void
    {
        static::addGlobalScope('outlet_scope', function (Builder $builder) {
            if (app()->runningInConsole()) {
                return;
            }

            $user = auth()->user();
            if (! $user || $user->isManagerial()) {
                return;
            }

            $outletId = session('current_outlet_id') ?? $user->outlet_id;
            if ($outletId) {
                $builder->where($builder->getModel()->getTable() . '.outlet_id', $outletId);
            }
        });

        static::creating(function ($model) {
            if (empty($model->outlet_id) && ! app()->runningInConsole()) {
                $model->outlet_id = session('current_outlet_id') ?? auth()->user()?->outlet_id;
            }
        });
    }

    public function outlet(): BelongsTo
    {
        return $this->belongsTo(Outlet::class);
    }
}

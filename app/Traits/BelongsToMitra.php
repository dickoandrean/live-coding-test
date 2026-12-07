<?php

namespace App\Traits;

use App\Models\Mitra;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToMitra
{
    protected static function bootBelongsToMitra(): void
    {
        static::addGlobalScope('mitra_scope', function (Builder $builder) {
            if (app()->runningInConsole()) {
                return;
            }

            $user = auth()->user();
            if (! $user || $user->isManagerial()) {
                return;
            }

            if ($user->mitra_id) {
                $builder->where($builder->getModel()->getTable() . '.mitra_id', $user->mitra_id);
            }
        });

        static::creating(function ($model) {
            if (empty($model->mitra_id) && ! app()->runningInConsole()) {
                $model->mitra_id = auth()->user()?->mitra_id;
            }
        });
    }

    public function mitra(): BelongsTo
    {
        return $this->belongsTo(Mitra::class);
    }
}

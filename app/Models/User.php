<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser
{
    use HasApiTokens, HasFactory, HasRoles, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'outlet_id',
        'mitra_id',
        'panel_access',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'panel_access' => 'array',
    ];

    public function outlet(): BelongsTo
    {
        return $this->belongsTo(Outlet::class);
    }

    public function mitra(): BelongsTo
    {
        return $this->belongsTo(Mitra::class);
    }

    public function isManagerial(): bool
    {
        return $this->hasAnyRole([
            'super_admin',
            'direktur',
            'manager_operasional',
            'manager_purchasing',
            'manager_accounting',
            'audit',
        ]);
    }

    public function canAccessPanel(Panel $panel): bool
    {
        if ($this->hasRole('super_admin')) {
            return true;
        }

        $panelId = $panel->getId();
        $allowedPanels = $this->panel_access ?? [];

        if ($panelId === 'mitra') {
            return in_array('mitra', $allowedPanels, true) && $this->mitra_id !== null;
        }

        return in_array($panelId, $allowedPanels, true);
    }
}

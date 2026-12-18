<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Space extends Model
{
    protected $fillable = [
        'name',
        'description',
        'capacity',
        'location',
        'image_path',
        'active',
        'is_library',
        'electronic_resources',
    ];

    /**
     * Ruta relativa dentro del disco public para Storage.
     */
    public function imageRelativePath(): ?string
    {
        if (empty($this->image_path)) {
            return null;
        }

        $path = preg_replace('#^storage/#', '', $this->image_path);
        $path = preg_replace('#^public/#', '', $path);

        return ltrim($path, '/');
    }

    /**
     * URL pública de la imagen (null si el archivo no existe).
     */
    public function getImageUrlAttribute(): ?string
    {
        $relative = $this->imageRelativePath();

        if (! $relative || ! Storage::disk('public')->exists($relative)) {
            return null;
        }

        return asset('storage/' . $relative);
    }

    /**
     * Obtiene las reservas asociadas a este espacio
     */
    public function reservations(): HasMany
    {
        return $this->hasMany(SpaceReservation::class);
    }

    /**
     * Obtiene los bloqueos asociados a este espacio
     */
    public function blocks(): HasMany
    {
        return $this->hasMany(SpaceBlock::class);
    }

    /**
     * Verifica si un espacio está bloqueado para un día específico de ciclo
     */
    public function isBlockedForCycleDay(int $schoolCycleId, int $cycleDay): bool
    {
        return $this->blocks()
            ->where('school_cycle_id', $schoolCycleId)
            ->where('cycle_day', $cycleDay)
            ->exists();
    }
    
    /**
     * Obtiene los ítems para préstamo asociados a este espacio
     */
    public function items(): HasMany
    {
        return $this->hasMany(SpaceItem::class);
    }

    /**
     * Obtiene las habilidades asociadas a este espacio
     */
    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class, 'space_skill', 'space_id', 'skill_id')
            ->withPivot('description')
            ->withTimestamps();
    }
}

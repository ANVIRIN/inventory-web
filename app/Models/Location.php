<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    use HasFactory;

    protected $table = 'locations';

    protected $fillable = [
        'name',
        'building',
        'floor',
        'room',
        'description',
    ];

    /**
     * Relationship: A location has many stored items.
     */
    public function items(): HasMany
    {
        return $this->hasMany(Item::class, 'location_id');
    }

    /**
     * Movements originating from this location.
     */
    public function movementsFrom(): HasMany
    {
        return $this->hasMany(ItemMovement::class, 'from_location_id');
    }

    /**
     * Movements arriving at this location.
     */
    public function movementsTo(): HasMany
    {
        return $this->hasMany(ItemMovement::class, 'to_location_id');
    }

    /**
     * Accessor for full detailed location text.
     */
    public function getFullLocationAttribute(): string
    {
        $parts = array_filter([
            $this->name,
            $this->building ? "Gedung: {$this->building}" : null,
            $this->floor ? "Lantai: {$this->floor}" : null,
            $this->room ? "Ruang: {$this->room}" : null,
        ]);

        return implode(' - ', $parts);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    use HasFactory;

    protected $table = 'items';

    protected $fillable = [
        'item_code',
        'name',
        'category_id',
        'brand',
        'model',
        'serial_number',
        'specification',
        'quantity',
        'unit',
        'condition',
        'status',
        'location_id',
        'responsible_person',
        'acquisition_date',
        'acquisition_price',
        'source',
        'image',
        'description',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'acquisition_date' => 'date',
        'acquisition_price' => 'decimal:2',
    ];

    /**
     * Category relationship
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    /**
     * Location relationship
     */
    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'location_id');
    }

    /**
     * Incoming history records
     */
    public function incomingItems(): HasMany
    {
        return $this->hasMany(IncomingItem::class, 'item_id');
    }

    /**
     * Outgoing history records
     */
    public function outgoingItems(): HasMany
    {
        return $this->hasMany(OutgoingItem::class, 'item_id');
    }

    /**
     * Movement history records
     */
    public function movements(): HasMany
    {
        return $this->hasMany(ItemMovement::class, 'item_id');
    }

    /**
     * Borrowing records
     */
    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class, 'item_id');
    }

    /**
     * Scope for available items
     */
    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('status', 'tersedia')->where('quantity', '>', 0);
    }

    /**
     * Scope for filter by condition
     */
    public function scopeCondition(Builder $query, string $condition): Builder
    {
        return $query->where('condition', $condition);
    }

    /**
     * Scope for filter by status
     */
    public function scopeStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    /**
     * Human-readable condition label
     */
    public function getConditionLabelAttribute(): string
    {
        return match ($this->condition) {
            'baik' => 'Baik',
            'rusak_ringan' => 'Rusak Ringan',
            'rusak_berat' => 'Rusak Berat',
            'dalam_perbaikan' => 'Dalam Perbaikan',
            'hilang' => 'Hilang',
            default => ucfirst($this->condition),
        };
    }

    /**
     * Human-readable status label
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'tersedia' => 'Tersedia',
            'digunakan' => 'Digunakan',
            'dipinjam' => 'Dipinjam',
            'disimpan' => 'Disimpan',
            'dikeluarkan' => 'Dikeluarkan',
            'tidak_aktif' => 'Tidak Aktif',
            default => ucfirst($this->status),
        };
    }

    /**
     * Formatted Indonesian Rupiah Price
     */
    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format((float) $this->acquisition_price, 0, ',', '.');
    }
}

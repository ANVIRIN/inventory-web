<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Borrowing extends Model
{
    use HasFactory;

    protected $table = 'borrowings';

    protected $fillable = [
        'borrowing_code',
        'item_id',
        'borrower',
        'department',
        'quantity',
        'borrow_date',
        'expected_return_date',
        'return_date',
        'status',
        'approved_by',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'borrow_date' => 'date',
        'expected_return_date' => 'date',
        'return_date' => 'date',
    ];

    /**
     * Item relationship
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'item_id');
    }

    /**
     * Scope for active borrowings
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->whereIn('status', ['borrowed', 'overdue']);
    }

    /**
     * Scope for overdue borrowings
     */
    public function scopeOverdue(Builder $query): Builder
    {
        return $query->where('status', 'overdue')
            ->orWhere(function ($q) {
                $q->where('status', 'borrowed')
                    ->whereNotNull('expected_return_date')
                    ->where('expected_return_date', '<', now()->toDateString());
            });
    }

    /**
     * Human readable status label
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu Persetujuan',
            'borrowed' => 'Dipinjam',
            'returned' => 'Dikembalikan',
            'overdue' => 'Jatuh Tempo (Terlambat)',
            'cancelled' => 'Dibatalkan',
            default => ucfirst($this->status),
        };
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OutgoingItem extends Model
{
    use HasFactory;

    protected $table = 'outgoing_items';

    protected $fillable = [
        'transaction_code',
        'item_id',
        'quantity',
        'transaction_date',
        'destination',
        'recipient',
        'purpose',
        'approved_by',
        'issued_by',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'transaction_date' => 'date',
    ];

    /**
     * Item relationship
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'item_id');
    }
}

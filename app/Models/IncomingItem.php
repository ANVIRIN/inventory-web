<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IncomingItem extends Model
{
    use HasFactory;

    protected $table = 'incoming_items';

    protected $fillable = [
        'transaction_code',
        'item_id',
        'supplier_id',
        'quantity',
        'transaction_date',
        'source',
        'purchase_order',
        'invoice_number',
        'received_by',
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

    /**
     * Supplier relationship
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }
}

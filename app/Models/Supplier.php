<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    use HasFactory;

    protected $table = 'suppliers';

    protected $fillable = [
        'name',
        'contact_person',
        'phone',
        'email',
        'address',
        'description',
    ];

    /**
     * Relationship: Supplier has supplied many incoming items.
     */
    public function incomingItems(): HasMany
    {
        return $this->hasMany(IncomingItem::class, 'supplier_id');
    }
}

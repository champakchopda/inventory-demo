<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryLog extends Model
{
    protected $fillable = [
        'product_id',
        'action',
        'quantity',
        'note',
    ];

    /**
     * An inventory log belongs to a product.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}

<?php

namespace App\Listeners;

use App\Events\ProductCreated;
use App\Models\InventoryLog;

class CreateInventoryLog
{
    public function handle(ProductCreated $event): void
    {
        InventoryLog::create([
            'product_id' => $event->product->id,
            'action'     => $event->action,   // passed action
            'quantity'   => $event->product->quantity,
            'note'       => $event->message, // passed message
        ]);
    }
}

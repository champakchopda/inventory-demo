<?php

namespace App\Events;

use App\Models\Product;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ProductCreated
{
    use Dispatchable, SerializesModels;

    public $product;
    public $action;
    public $message;

    public function __construct(Product $product, string $action, string $message)
    {
        $this->product = $product;
        $this->action  = $action;
        $this->message = $message;
    }
}

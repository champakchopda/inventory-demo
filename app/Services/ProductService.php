<?php

namespace App\Services;

use App\Models\Product;
use App\Events\ProductCreated;

class ProductService
{
    public $product;

    public function __construct(Product $product)
    {
        $this->product = $product; // use the injected Product model
    }

    /**
     * Find a product by ID
     */
    public function resource(int $id): ?Product
    {
        return $this->product->find($id);
    }

    /**
     * Create a new product
     */
    public function store(array $data): Product
    {
        $product = $this->product->create($data);

        ProductCreated::dispatch(
            $product,
            'create',
            "Product '{$product->name}' has been created with initial stock of {$product->quantity} units at price ₹{$product->price} each."
        );

        return $product;
    }


    /**
     * Update a product
     */
    public function update(Product $product, array $data): Product
    {

        $oldQuantity = $product->quantity;
        $data['is_active'] = $data['is_active'] ?? 0;

        $product->update($data);

        if (isset($data['quantity']) && $data['quantity'] != $oldQuantity) {

            ProductCreated::dispatch(
                $product,
                'update',
                "Quantity changed from {$oldQuantity} to {$data['quantity']}",
            );
        }

        return $product;
    }

    /**
     * Delete a product (soft delete)
     */
    public function delete(Product $product): bool
    {
        $deleted = $product->delete();

        if ($deleted) {
            ProductCreated::dispatch(
                $product,
                'delete',
                "Product '{$product->name}' (Qty: {$product->quantity}, Price: ₹{$product->price}) has been deleted."
            );
        }

        return $deleted;
    }


    /**
     * Restore a soft-deleted product.
     *
     * @param int $id
     * @return Product
     */
    public function restoreProduct(int $id): Product
    {
        // Find the product in trashed records
        $product = $this->product->onlyTrashed()->findOrFail($id);

        // Restore the product
        $product->restore();

        // Dispatch event for logging
        ProductCreated::dispatch(
            $product,
            'restore',
            "Product '{$product->name}' has been restored"
        );

        return $product;
    }
}

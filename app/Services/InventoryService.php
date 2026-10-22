<?php

namespace App\Services;

use App\Models\InventoryMovement;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class InventoryService
{
    /**
     * Record inventory change with validation against negative stock.
     */
    public function recordMovement(
        Product $product,
        int $quantityChange,
        string $type,
        ?User $actor = null,
        ?string $notes = null,
        ?Order $order = null
    ): InventoryMovement {
        return DB::transaction(function () use ($product, $quantityChange, $type, $actor, $notes, $order) {
            // Re-lock product row for accurate calculation
            $lockedProduct = Product::where('id', $product->id)->lockForUpdate()->firstOrFail();
            
            $previous = $lockedProduct->stock_quantity;
            $newQuantity = $previous + $quantityChange;

            if ($newQuantity < 0) {
                throw new InvalidArgumentException("Insufficient stock for '{$lockedProduct->name}'. Current: {$previous}, Requested deduction: " . abs($quantityChange));
            }

            $lockedProduct->stock_quantity = $newQuantity;
            $lockedProduct->save();

            return InventoryMovement::create([
                'product_id' => $lockedProduct->id,
                'user_id' => $actor?->id,
                'quantity_change' => $quantityChange,
                'previous_quantity' => $previous,
                'new_quantity' => $newQuantity,
                'type' => $type,
                'notes' => $notes,
                'order_id' => $order?->id,
            ]);
        });
    }

    /**
     * Explicit adjustment helper for admin interface.
     */
    public function adjustStock(Product $product, int $newTargetQuantity, User $actor, string $reason): InventoryMovement
    {
        $diff = $newTargetQuantity - $product->stock_quantity;
        return $this->recordMovement(
            $product,
            $diff,
            'adjustment',
            $actor,
            $reason
        );
    }

    /**
     * Deduct stock for an entire order.
     */
    public function deductOrderStock(Order $order, ?User $actor = null): void
    {
        foreach ($order->items as $item) {
            if ($item->product) {
                $this->recordMovement(
                    $item->product,
                    -$item->quantity,
                    'sold',
                    $actor,
                    "Order #{$order->order_number} placed",
                    $order
                );
            }
        }
    }

    /**
     * Restore stock for a cancelled/refunded order.
     */
    public function restoreOrderStock(Order $order, User $actor, string $reason): void
    {
        // Prevent duplicate restoration
        $alreadyRestored = InventoryMovement::where('order_id', $order->id)
            ->where('type', 'returned')
            ->exists();

        if ($alreadyRestored) {
            return;
        }

        foreach ($order->items as $item) {
            if ($item->product) {
                $this->recordMovement(
                    $item->product,
                    $item->quantity,
                    'returned',
                    $actor,
                    "Order #{$order->order_number} cancelled: {$reason}",
                    $order
                );
            }
        }
    }

    /**
     * Get all products currently at or below their low stock threshold.
     */
    public function getLowStockProducts(): Collection
    {
        return Product::where('is_active', true)
            ->whereColumn('stock_quantity', '<=', 'low_stock_threshold')
            ->orderBy('stock_quantity', 'asc')
            ->get();
    }
}

<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ClinicSetting;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class OrderService
{
    public function __construct(
        protected InventoryService $inventoryService
    ) {}

    /**
     * Authoritative server-side cart & totals calculation.
     */
    public function calculateTotals(array $items, string $fulfillmentType = 'pickup', bool $lockProducts = false): array
    {
        if (!in_array($fulfillmentType, ['pickup', 'delivery'], true)) {
            throw new InvalidArgumentException('Choose a valid fulfillment method.');
        }

        $calculatedItems = [];
        $subtotal = 0.00;

        foreach ($items as $productId => $quantity) {
            if (!ctype_digit((string) $productId) || !filter_var($quantity, FILTER_VALIDATE_INT) || (int) $quantity < 1) {
                throw new InvalidArgumentException('Your cart contains an invalid product quantity. Please review your cart.');
            }

            $query = Product::where('id', $productId)->where('is_active', true);
            if ($lockProducts) {
                $query->lockForUpdate();
            }
            $product = $query->first();
            if (!$product) {
                throw new InvalidArgumentException('A product in your cart is no longer available. Please review your cart.');
            }

            if ($product->stock_quantity < $quantity) {
                throw new InvalidArgumentException("Product '{$product->name}' only has {$product->stock_quantity} units available.");
            }

            $lineTotal = round((float) $product->price * $quantity, 2);
            $subtotal += $lineTotal;

            $calculatedItems[] = [
                'product' => $product,
                'quantity' => $quantity,
                'unit_price' => (float) $product->price,
                'subtotal' => $lineTotal,
            ];
        }

        $deliveryFee = ($fulfillmentType === 'delivery' && $subtotal > 0)
            ? max(0, (float) ClinicSetting::get('delivery_fee', 0))
            : 0.00;
        $discount = 0.00;
        $tax = 0.00;
        $total = round($subtotal + $deliveryFee + $tax - $discount, 2);

        return [
            'items' => $calculatedItems,
            'subtotal' => $subtotal,
            'delivery_fee' => $deliveryFee,
            'discount' => $discount,
            'tax' => $tax,
            'total' => $total,
        ];
    }

    /**
     * Create an order with authoritative calculation, transactions, and inventory deduction.
     */
    public function createOrder(
        User $customer,
        array $cartItems,
        string $fulfillmentType,
        array $shippingData,
        string $paymentMethod,
        ?string $paymentReference = null,
        ?string $paymentProofPath = null,
        ?string $notes = null
    ): Order {
        return DB::transaction(function () use (
            $customer,
            $cartItems,
            $fulfillmentType,
            $shippingData,
            $paymentMethod,
            $paymentReference,
            $paymentProofPath,
            $notes
        ) {
            if (!in_array($paymentMethod, ['cash', 'bank_transfer'], true)) {
                throw new InvalidArgumentException('Choose a valid payment method.');
            }

            $calculation = $this->calculateTotals($cartItems, $fulfillmentType, true);

            if (empty($calculation['items'])) {
                throw new InvalidArgumentException("Your cart is empty or requested products are unavailable.");
            }

            $orderNumber = 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(8));
            while (Order::where('order_number', $orderNumber)->exists()) {
                $orderNumber = 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(8));
            }

            $paymentStatus = match ($paymentMethod) {
                'bank_transfer' => 'pending_verification',
                'cash' => 'unpaid',
                default => 'unpaid'
            };

            $order = Order::create([
                'order_number' => $orderNumber,
                'customer_id' => $customer->id,
                'subtotal' => $calculation['subtotal'],
                'discount' => $calculation['discount'],
                'delivery_fee' => $calculation['delivery_fee'],
                'tax' => $calculation['tax'],
                'total' => $calculation['total'],
                'fulfillment_type' => $fulfillmentType,
                'shipping_name' => $shippingData['name'] ?? $customer->name,
                'shipping_phone' => $shippingData['phone'] ?? $customer->phone,
                'shipping_address' => $shippingData['address'] ?? null,
                'order_status' => 'pending',
                'payment_method' => $paymentMethod,
                'payment_status' => $paymentStatus,
                'payment_reference' => $paymentReference,
                'payment_proof_path' => $paymentProofPath,
                'notes' => $notes,
            ]);

            foreach ($calculation['items'] as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product']->id,
                    'product_name' => $item['product']->name,
                    'sku' => $item['product']->sku,
                    'unit_price' => $item['unit_price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            // Deduct inventory
            $this->inventoryService->deductOrderStock($order, $customer);

            // In-app notifications
            if ($order->customer_id) Notification::create([
                'user_id' => $customer->id,
                'title' => 'Order Placed Successfully',
                'message' => "Your order #{$order->order_number} for $" . number_format($order->total, 2) . " has been placed.",
                'link' => route('customer.orders.show', $order->id, false),
            ]);

            return $order;
        });
    }

    /**
     * Verify a manual bank transfer payment by authorized staff/admin.
     */
    public function verifyPayment(Order $order, User $verifier, ?string $notes = null): Order
    {
        return DB::transaction(function () use ($order, $verifier, $notes) {
            $order = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            $awaitingTransfer = $order->payment_method === 'bank_transfer' && $order->payment_status === 'pending_verification';
            $awaitingCash = $order->payment_method === 'cash' && $order->payment_status === 'unpaid';
            if ((!$awaitingTransfer && !$awaitingCash) || $order->order_status === 'cancelled') {
                throw new InvalidArgumentException('This order is not awaiting payment verification.');
            }

            $order->payment_status = 'paid';
            $order->verified_by_user_id = $verifier->id;
            $order->verified_at = now();
            if ($order->order_status === 'pending') {
                $order->order_status = 'confirmed';
            }
            if ($notes) {
                $order->notes = ($order->notes ? $order->notes . "\n" : "") . "[Verified by {$verifier->name}]: " . $notes;
            }
            $order->save();

            if ($order->customer_id) Notification::create([
                'user_id' => $order->customer_id,
                'title' => 'Payment Verified',
                'message' => "Payment for order #{$order->order_number} has been verified and confirmed.",
                'link' => route('customer.orders.show', $order->id, false),
            ]);

            return $order;
        });
    }

    public function transitionOrderStatus(Order $order, string $newStatus, User $actor, ?string $notes = null): Order
    {
        $transitions = [
            'pending' => ['confirmed', 'cancelled'],
            'confirmed' => ['processing', 'cancelled'],
            'processing' => ['ready_for_pickup', 'shipped', 'completed'],
            'ready_for_pickup' => ['completed'],
            'shipped' => ['completed'],
            'completed' => [],
            'cancelled' => [],
            'refunded' => [],
        ];

        return DB::transaction(function () use ($order, $newStatus, $actor, $notes, $transitions) {
            $order = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            if (!in_array($newStatus, $transitions[$order->order_status] ?? [], true)) {
                throw new InvalidArgumentException("Invalid order status transition from '{$order->order_status}' to '{$newStatus}'.");
            }

            $order->order_status = $newStatus;
            if ($notes) {
                $order->notes = ($order->notes ? $order->notes . "\n" : '') . "[{$actor->name}]: {$notes}";
            }
            $order->save();

            if ($order->customer_id) Notification::create([
                'user_id' => $order->customer_id,
                'title' => 'Order Status Updated',
                'message' => "Your order #{$order->order_number} status is now " . str_replace('_', ' ', $newStatus) . '.',
                'link' => route('customer.orders.show', $order->id, false),
            ]);

            return $order;
        });
    }

    /**
     * Cancel an order and safely restore inventory.
     */
    public function cancelOrder(Order $order, User $actor, string $reason): Order
    {
        return DB::transaction(function () use ($order, $actor, $reason) {
            $order = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            if (!$order->canBeCancelled()) {
                throw new InvalidArgumentException('This order can no longer be cancelled. Paid orders require an authorized refund workflow.');
            }

            $order->order_status = 'cancelled';
            $order->notes = ($order->notes ? $order->notes . "\n" : "") . "[Cancelled by {$actor->name}]: " . $reason;
            $order->save();

            // Safely restore stock
            $this->inventoryService->restoreOrderStock($order, $actor, $reason);

            if ($order->customer_id) Notification::create([
                'user_id' => $order->customer_id,
                'title' => 'Order Cancelled',
                'message' => "Order #{$order->order_number} has been cancelled. Reason: {$reason}",
                'link' => route('customer.orders.show', $order->id, false),
            ]);

            return $order;
        });
    }
}

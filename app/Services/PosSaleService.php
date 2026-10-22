<?php

namespace App\Services;

use App\Models\ClinicSetting;
use App\Models\Notification;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Service;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class PosSaleService
{
    public function __construct(private InventoryService $inventory) {}

    public function checkout(User $cashier, array $data): Order
    {
        return DB::transaction(function () use ($cashier, $data) {
            $existing = Order::where('checkout_token', $data['checkout_token'])->first();
            if ($existing) {
                if ($existing->cashier_id !== $cashier->id) throw new InvalidArgumentException('This checkout token has already been used.');
                return $existing->load('items', 'cashier', 'customer');
            }

            $customer = empty($data['customer_id']) ? null : User::where('role', 'customer')->where('status', 'active')->findOrFail($data['customer_id']);
            $maxDiscount = (float) ClinicSetting::get('pos_max_discount_percent', 0);
            $lines = [];
            $grossCents = 0;
            $lineDiscountCents = 0;
            foreach ($data['items'] as $input) {
                $qty = (int) $input['quantity'];
                $type = $input['type'];
                $item = $type === 'product'
                    ? Product::query()->whereKey($input['id'])->lockForUpdate()->where('is_active', true)->firstOrFail()
                    : Service::query()->whereKey($input['id'])->where('is_active', true)->firstOrFail();
                $unit = (int) round((float) $item->price * 100);
                $gross = $unit * $qty;
                if ($type === 'product' && $item->stock_quantity < $qty) throw new InvalidArgumentException("Insufficient stock for {$item->name}.");
                $discount = (int) round((float) ($input['discount'] ?? 0) * 100);
                if ($discount < 0 || $discount > $gross || ($gross > 0 && $discount * 100 > $gross * $maxDiscount)) {
                    throw new InvalidArgumentException('A line discount exceeds the configured cashier discount limit.');
                }
                $grossCents += $gross;
                $lineDiscountCents += $discount;
                $lines[] = compact('item', 'type', 'qty', 'unit', 'gross', 'discount');
            }
            if (!$lines) throw new InvalidArgumentException('Add at least one item to the sale.');
            $orderDiscount = (int) round((float) ($data['discount'] ?? 0) * 100);
            $discountCap = (int) floor($grossCents * $maxDiscount / 100);
            if ($orderDiscount < 0 || $lineDiscountCents + $orderDiscount > $discountCap || $lineDiscountCents + $orderDiscount > $grossCents) {
                throw new InvalidArgumentException('The discounts exceed the configured cashier discount limit.');
            }
            $totalCents = $grossCents - $lineDiscountCents - $orderDiscount;
            $cash = $data['payment_method'] === 'cash';
            $receivedCents = $cash ? (int) round((float) ($data['cash_received'] ?? 0) * 100) : 0;
            if ($cash && $receivedCents < $totalCents) throw new InvalidArgumentException('Cash received must cover the total due.');

            $order = Order::create([
                'order_number' => 'POS-' . now()->format('ymd') . '-' . strtoupper(Str::random(8)),
                'customer_id' => $customer?->id,
                'cashier_id' => $cashier->id,
                'source' => 'pos',
                'checkout_token' => $data['checkout_token'],
                'subtotal' => number_format($grossCents / 100, 2, '.', ''),
                'discount' => number_format(($lineDiscountCents + $orderDiscount) / 100, 2, '.', ''),
                'delivery_fee' => '0.00', 'tax' => '0.00',
                'total' => number_format($totalCents / 100, 2, '.', ''),
                'fulfillment_type' => 'pickup',
                'shipping_name' => $customer?->name ?? (($data['walk_in_name'] ?? '') ?: 'Walk-in customer'),
                'shipping_phone' => $customer?->phone ?? ($data['walk_in_phone'] ?? null),
                'order_status' => $cash ? 'completed' : 'confirmed',
                'payment_method' => $data['payment_method'],
                'payment_status' => $cash ? 'paid' : 'pending_verification',
                'payment_reference' => $data['payment_reference'] ?? null,
                'cash_received' => $cash ? number_format($receivedCents / 100, 2, '.', '') : null,
                'change_due' => $cash ? number_format(($receivedCents - $totalCents) / 100, 2, '.', '') : '0.00',
                'verified_by_user_id' => $cash ? $cashier->id : null,
                'verified_at' => $cash ? now() : null,
                'notes' => $data['notes'] ?? null,
            ]);
            foreach ($lines as $line) {
                $item = $line['item'];
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $line['type'] === 'product' ? $item->id : null,
                    'service_id' => $line['type'] === 'service' ? $item->id : null,
                    'item_type' => $line['type'],
                    'product_name' => $item->name,
                    'sku' => $line['type'] === 'product' ? $item->sku : null,
                    'unit_price' => number_format($line['unit'] / 100, 2, '.', ''),
                    'quantity' => $line['qty'],
                    'line_discount' => number_format($line['discount'] / 100, 2, '.', ''),
                    'subtotal' => number_format(($line['gross'] - $line['discount']) / 100, 2, '.', ''),
                ]);
            }
            $order->load('items.product');
            $this->inventory->deductOrderStock($order, $cashier);
            if ($customer) Notification::create(['user_id' => $customer->id, 'title' => 'In-clinic sale', 'message' => "Receipt {$order->order_number} has been recorded.", 'link' => route('customer.orders.show', $order->id, false)]);
            AuditService::log($cashier, 'pos_sale_created', Order::class, $order->id, ['order_number' => $order->order_number, 'total' => $order->total, 'payment_status' => $order->payment_status]);
            return $order->load('items', 'cashier', 'customer');
        });
    }

    public function refund(Order $order, User $actor, string $reason): Order
    {
        return DB::transaction(function () use ($order, $actor, $reason) {
            $order = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            if ($order->source !== 'pos' || $order->payment_status !== 'paid' || $order->refunded_at) throw new InvalidArgumentException('Only a paid, unrefunded POS sale can be refunded.');
            $order->load('items.product');
            $this->inventory->restoreOrderStock($order, $actor, $reason);
            $order->update(['payment_status' => 'refunded', 'order_status' => 'cancelled', 'refunded_at' => now(), 'refunded_by_user_id' => $actor->id, 'refund_reason' => $reason]);
            AuditService::log($actor, 'pos_sale_refunded', Order::class, $order->id, ['reason' => $reason, 'total' => $order->total]);
            return $order;
        });
    }
}

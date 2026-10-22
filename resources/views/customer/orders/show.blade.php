@extends('layouts.customer')

@section('header_title', 'Order Details')

@section('content')
<div class="max-w-4xl space-y-8">
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-sm space-y-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 pb-6 border-b border-gray-100">
            <div>
                <span class="text-[10px] font-mono font-bold text-[#6D28D9] uppercase tracking-wider block">Order Reference</span>
                <h2 class="text-2xl font-serif font-bold text-[#27213A] mt-0.5">#{{ $order->order_number }}</h2>
                <span class="text-xs text-gray-400">Placed on {{ $order->created_at->format('M d, Y \a\t h:i A') }}</span>
            </div>

            <div class="flex items-center space-x-2">
                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $order->payment_status_badge_class }}">
                    Payment: {{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}
                </span>
                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $order->order_status_badge_class }}">
                    Order: {{ ucfirst(str_replace('_', ' ', $order->order_status)) }}
                </span>
                <a href="{{ route('customer.orders.receipt', $order->id) }}" target="_blank" class="px-4 py-1.5 rounded-xl bg-[#27213A] hover:bg-black text-white text-xs font-semibold uppercase tracking-wider transition-all">
                    Print Receipt
                </a>
            </div>
        </div>

        <!-- Line Items -->
        <div class="divide-y divide-gray-100">
            <h4 class="font-serif font-bold text-sm text-[#27213A] pb-2">Purchased Skincare Products</h4>
            @foreach($order->items as $item)
                <div class="py-3.5 flex justify-between items-center text-xs">
                    <div>
                        <span class="font-bold text-[#27213A] block text-sm">{{ $item->product_name }}</span>
                        <span class="text-gray-400 block text-[11px]">SKU: {{ $item->sku }} • Qty: {{ $item->quantity }}</span>
                    </div>
                    <span class="font-serif font-bold text-gray-800 text-sm">${{ number_format($item->subtotal, 2) }}</span>
                </div>
            @endforeach
        </div>

        <!-- Totals & Fulfillment Info -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-4 border-t border-gray-100 text-xs">
            <div class="space-y-1.5 text-gray-600">
                <span class="font-bold text-gray-800 uppercase tracking-wider text-[10px] block">Fulfillment Details</span>
                <p><strong>Type:</strong> {{ ucfirst($order->fulfillment_type) }}</p>
                <p><strong>Recipient:</strong> {{ $order->shipping_name }} ({{ $order->shipping_phone }})</p>
                @if($order->shipping_address)
                    <p><strong>Address:</strong> {{ $order->shipping_address }}</p>
                @endif
                <p><strong>Payment Method:</strong> {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</p>
                @if($order->payment_reference)
                    <p><strong>Payment Ref:</strong> <code class="font-mono">{{ $order->payment_reference }}</code></p>
                @endif
            </div>

            <div class="space-y-2 text-right">
                <div class="flex justify-between text-gray-600">
                    <span>Subtotal:</span>
                    <span class="font-semibold text-gray-800">${{ number_format($order->subtotal, 2) }}</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Fulfillment / Delivery:</span>
                    <span class="font-semibold text-gray-800">${{ number_format($order->delivery_fee, 2) }}</span>
                </div>
                @if($order->discount > 0)
                    <div class="flex justify-between text-emerald-600">
                        <span>Discount:</span>
                        <span>-${{ number_format($order->discount, 2) }}</span>
                    </div>
                @endif
                <div class="flex justify-between text-base font-bold text-[#27213A] pt-2 border-t border-gray-100">
                    <span>Total:</span>
                    <span class="font-serif text-[#6D28D9] text-xl">${{ number_format($order->total, 2) }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

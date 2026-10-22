@extends('layouts.admin')

@section('header_title', 'Order Management & Verification')

@section('content')
<div class="max-w-5xl space-y-8">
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
                <a href="{{ route('admin.orders.receipt', $order->id) }}" target="_blank" class="px-4 py-1.5 rounded-xl bg-[#27213A] hover:bg-black text-white text-xs font-semibold uppercase tracking-wider transition-all">
                    Print Receipt
                </a>
            </div>
        </div>

        <!-- Items Table -->
        <div class="divide-y divide-gray-100">
            <h4 class="font-serif font-bold text-sm text-[#27213A] pb-2">Purchased Products</h4>
            @foreach($order->items as $item)
                <div class="py-3 flex justify-between items-center text-xs">
                    <div>
                        <span class="font-bold text-[#27213A] block text-sm">{{ $item->product_name }}</span>
                        <span class="text-gray-400 block text-[11px]">SKU: {{ $item->sku }} • Qty: {{ $item->quantity }} × ${{ number_format($item->unit_price, 2) }}</span>
                    </div>
                    <span class="font-serif font-bold text-gray-800 text-sm">${{ number_format($item->subtotal, 2) }}</span>
                </div>
            @endforeach
        </div>

        <!-- Financial Summary & Delivery Details -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-4 border-t border-gray-100 text-xs text-gray-600">
            <div class="space-y-1.5">
                <span class="font-bold text-gray-800 uppercase tracking-wider text-[10px] block">Customer & Shipping Information</span>
                <p><strong>Customer:</strong> {{ $order->customer?->name ?? $order->shipping_name ?? 'Walk-in customer' }} @if($order->customer)({{ $order->customer->email }})@endif</p>
                <p><strong>Recipient:</strong> {{ $order->shipping_name }} ({{ $order->shipping_phone }})</p>
                <p><strong>Fulfillment:</strong> {{ ucfirst($order->fulfillment_type) }}</p>
                @if($order->shipping_address)
                    <p><strong>Delivery Address:</strong> {{ $order->shipping_address }}</p>
                @endif
                <p><strong>Payment Method:</strong> {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</p>
                @if($order->payment_reference)
                    <p><strong>Transaction Ref:</strong> <code class="bg-gray-100 px-1 py-0.5 rounded font-mono">{{ $order->payment_reference }}</code></p>
                @endif
                @if($order->verified_at)
                    <div class="p-2.5 rounded-xl bg-emerald-50 text-emerald-800 font-medium text-[11px] mt-2">
                        ✓ Payment verified by {{ $order->verifiedBy?->name ?? 'Admin' }} on {{ $order->verified_at->format('M d, Y h:i A') }}
                    </div>
                @endif
            </div>

            <div class="space-y-2 text-right">
                <div class="flex justify-between">
                    <span>Subtotal:</span>
                    <span class="font-semibold text-gray-800">${{ number_format($order->subtotal, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Fulfillment Fee:</span>
                    <span class="font-semibold text-gray-800">${{ number_format($order->delivery_fee, 2) }}</span>
                </div>
                <div class="flex justify-between text-base font-bold text-[#27213A] pt-2 border-t border-gray-100">
                    <span>Total Amount:</span>
                    <span class="font-serif text-[#6D28D9] text-xl">${{ number_format($order->total, 2) }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Verification Box (Part 6.8 & Part 11) -->
    @if(in_array($order->payment_status, ['unpaid', 'pending_verification'], true) && $order->order_status !== 'cancelled')
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-purple-200 shadow-sm space-y-4">
            <h3 class="font-serif font-bold text-base text-[#27213A]">Record Payment</h3>
            <p class="text-xs text-[#777184]">Confirm funds were actually received before marking this order as paid.</p>

            @if($order->payment_method === 'bank_transfer' && $order->payment_proof_path)
                <div class="p-4 rounded-2xl bg-purple-50/50 border border-purple-100 flex items-center justify-between">
                    <span class="text-xs font-semibold text-purple-900">Payment Proof Document Uploaded</span>
                    <a href="{{ route('admin.orders.paymentProof', $order->id) }}" class="px-4 py-2 bg-[#6D28D9] text-white rounded-xl text-xs font-semibold hover:bg-[#4C1D95]">
                        View Attachment &rarr;
                    </a>
                </div>
            @elseif($order->payment_method === 'bank_transfer')
                <p class="text-xs text-amber-600 font-medium">No transfer slip attached by client.</p>
            @endif

            <form action="{{ route('admin.orders.verifyPayment', $order->id) }}" method="POST" class="pt-2">
                @csrf
                <div class="mb-3">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Verification Remarks (Optional)</label>
                    <input type="text" name="notes" placeholder="Optional internal verification note"
                           class="w-full px-3.5 py-2 border border-gray-200 rounded-xl text-xs focus:ring-[#6D28D9]">
                </div>
                <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-semibold uppercase tracking-wider shadow-sm transition-all">
                    Verify & Confirm Funds Received
                </button>
            </form>
        </div>
    @endif

    @if($order->source !== 'pos')
    <!-- Order Status Management -->
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-sm space-y-4">
        <h3 class="font-serif font-bold text-base text-[#27213A]">Fulfillment & Order Processing</h3>

        <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="space-y-4 text-xs">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold uppercase text-gray-700 tracking-wider mb-1">Order Status</label>
                    <select name="order_status" required class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
                        <option value="pending" {{ $order->order_status === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ $order->order_status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="processing" {{ $order->order_status === 'processing' ? 'selected' : '' }}>Processing / Packing</option>
                        <option value="ready_for_pickup" {{ $order->order_status === 'ready_for_pickup' ? 'selected' : '' }}>Ready for Pickup</option>
                        <option value="shipped" {{ $order->order_status === 'shipped' ? 'selected' : '' }}>Shipped / Out for Delivery</option>
                        <option value="completed" {{ $order->order_status === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ $order->order_status === 'cancelled' ? 'selected' : '' }}>Cancelled (Restores Stock)</option>
                    </select>
                </div>

                <div>
                    <label class="block font-semibold uppercase text-gray-700 tracking-wider mb-1">Status Notes</label>
                    <input type="text" name="notes" placeholder="e.g. Courier tracking #, Pickup ready at front desk"
                           class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
                </div>
            </div>

            <button type="submit" class="px-5 py-2.5 bg-[#27213A] hover:bg-black text-white font-semibold uppercase tracking-wider rounded-xl shadow-sm transition-all text-xs">
                Update Fulfillment Status
            </button>
        </form>
    </div>
    @endif
</div>
@endsection

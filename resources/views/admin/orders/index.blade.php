@extends('layouts.admin')

@section('header_title', 'Order & Payment Administration')

@section('content')
<div class="space-y-6 max-w-7xl">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-xl font-serif font-bold text-[#27213A]">Customer Orders & Receipts</h2>
            <p class="text-xs text-[#777184]">Verify manual bank transfer payments and manage dispatch/pickup fulfillment.</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white p-5 rounded-3xl border border-gray-100 shadow-sm">
        <form action="{{ route('admin.orders.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center text-xs">
            <div class="md:col-span-5">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by order #, client name, phone..."
                       class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
            </div>

            <div class="md:col-span-3">
                <select name="order_status" class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
                    <option value="">All Order Statuses</option>
                    <option value="pending" {{ request('order_status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ request('order_status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="processing" {{ request('order_status') == 'processing' ? 'selected' : '' }}>Processing</option>
                    <option value="ready_for_pickup" {{ request('order_status') == 'ready_for_pickup' ? 'selected' : '' }}>Ready for Pickup</option>
                    <option value="shipped" {{ request('order_status') == 'shipped' ? 'selected' : '' }}>Shipped</option>
                    <option value="completed" {{ request('order_status') == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ request('order_status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>

            <div class="md:col-span-3">
                <select name="payment_status" class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
                    <option value="">All Payment Statuses</option>
                    <option value="pending_verification" {{ request('payment_status') == 'pending_verification' ? 'selected' : '' }}>Pending Verification</option>
                    <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="unpaid" {{ request('payment_status') == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                    <option value="failed" {{ request('payment_status') == 'failed' ? 'selected' : '' }}>Failed</option>
                    <option value="refunded" {{ request('payment_status') == 'refunded' ? 'selected' : '' }}>Refunded</option>
                </select>
            </div>

            <div class="md:col-span-1">
                <button type="submit" class="w-full py-2.5 bg-[#27213A] text-white rounded-xl font-semibold uppercase text-[10px] tracking-wider hover:bg-black transition-colors">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#FAF9FC] border-b border-gray-100 text-gray-500 uppercase font-semibold">
                    <tr>
                        <th class="py-4 px-6">Order Number</th>
                        <th class="py-4 px-6">Date</th>
                        <th class="py-4 px-6">Client</th>
                        <th class="py-4 px-6">Items</th>
                        <th class="py-4 px-6">Total</th>
                        <th class="py-4 px-6">Payment</th>
                        <th class="py-4 px-6">Order Status</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($orders as $order)
                        <tr class="hover:bg-purple-50/20 transition-colors">
                            <td class="py-4 px-6 font-mono font-bold text-[#6D28D9]">{{ $order->order_number }}</td>
                            <td class="py-4 px-6 text-gray-600 font-mono">{{ $order->created_at->format('M d, H:i') }}</td>
                            <td class="py-4 px-6">
                                <span class="font-bold text-gray-800 block">{{ $order->customer?->name ?? $order->shipping_name ?? 'Walk-in customer' }}</span>
                                <span class="text-gray-400 text-[11px]">{{ $order->shipping_phone }}</span>
                            </td>
                            <td class="py-4 px-6 text-gray-700">{{ $order->items->count() }} item(s)</td>
                            <td class="py-4 px-6 font-serif font-bold text-[#27213A]">${{ number_format($order->total, 2) }}</td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $order->payment_status_badge_class }}">
                                    {{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $order->order_status_badge_class }}">
                                    {{ ucfirst(str_replace('_', ' ', $order->order_status)) }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right space-x-2">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="px-3.5 py-1.5 rounded-xl bg-purple-50 text-[#6D28D9] hover:bg-[#6D28D9] hover:text-white font-semibold text-xs transition-all">
                                    Manage
                                </a>
                                <a href="{{ route('admin.orders.receipt', $order->id) }}" target="_blank" class="px-3 py-1.5 rounded-xl bg-gray-100 text-gray-600 hover:bg-gray-200 font-semibold text-xs transition-all">
                                    Receipt
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-gray-400">No orders found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $orders->links() }}
    </div>
</div>
@endsection

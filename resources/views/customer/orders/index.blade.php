@extends('layouts.customer')

@section('header_title', 'My Orders')

@section('content')
<div class="space-y-6 max-w-7xl">
    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#FAF9FC] border-b border-gray-100 text-gray-500 uppercase font-semibold">
                    <tr>
                        <th class="py-4 px-6">Order Number</th>
                        <th class="py-4 px-6">Date</th>
                        <th class="py-4 px-6">Items</th>
                        <th class="py-4 px-6">Total</th>
                        <th class="py-4 px-6">Payment</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($orders as $order)
                        <tr class="hover:bg-purple-50/30 transition-colors">
                            <td class="py-4 px-6 font-mono font-bold text-[#6D28D9]">{{ $order->order_number }}</td>
                            <td class="py-4 px-6 text-gray-600">{{ $order->created_at->format('M d, Y') }}</td>
                            <td class="py-4 px-6 text-gray-700">{{ $order->items->count() }} item(s)</td>
                            <td class="py-4 px-6 font-serif font-bold text-[#27213A]">${{ number_format($order->total, 2) }}</td>
                            <td class="py-4 px-6">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $order->payment_status_badge_class }}">
                                    {{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $order->order_status_badge_class }}">
                                    {{ ucfirst(str_replace('_', ' ', $order->order_status)) }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right space-x-2">
                                <a href="{{ route('customer.orders.show', $order->id) }}" class="px-3.5 py-1.5 rounded-xl bg-purple-50 text-[#6D28D9] hover:bg-[#6D28D9] hover:text-white font-semibold text-xs transition-all">
                                    View
                                </a>
                                <a href="{{ route('customer.orders.receipt', $order->id) }}" target="_blank" class="px-3 py-1.5 rounded-xl bg-gray-100 text-gray-600 hover:bg-gray-200 font-semibold text-xs transition-all">
                                    Receipt
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-gray-400">You haven't placed any product orders yet.</td>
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

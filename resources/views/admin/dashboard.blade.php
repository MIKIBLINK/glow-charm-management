@extends('layouts.admin')

@section('header_title', 'Clinic Executive Dashboard')

@section('content')
<div class="space-y-8 max-w-7xl">
    <!-- Top KPI Stat Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Revenue Today & Month -->
        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-[#777184]">Verified Sales Today</span>
                <h3 class="text-2xl font-serif font-bold text-[#27213A] mt-1">${{ number_format($stats['today_sales'], 2) }}</h3>
                <span class="text-[11px] text-gray-400 mt-0.5 block">This Month: ${{ number_format($stats['month_sales'], 2) }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-xl">
                💰
            </div>
        </div>

        <!-- Today's Appointments -->
        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-[#777184]">Appointments Today</span>
                <h3 class="text-2xl font-serif font-bold text-[#27213A] mt-1">{{ $stats['today_appointments'] }}</h3>
                <span class="text-[11px] text-purple-600 font-semibold mt-0.5 block">{{ $stats['pending_appointments'] }} Pending Review</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-purple-50 text-[#6D28D9] flex items-center justify-center font-bold text-xl">
                📅
            </div>
        </div>

        <!-- Total Customers & Staff -->
        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-[#777184]">Registered Clients</span>
                <h3 class="text-2xl font-serif font-bold text-[#27213A] mt-1">{{ $stats['total_customers'] }}</h3>
                <span class="text-[11px] text-gray-400 mt-0.5 block">{{ $stats['active_staff'] }} Active Specialists</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xl">
                👥
            </div>
        </div>

        <!-- Low Stock Alerts -->
        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-[#777184]">Low Stock Products</span>
                <h3 class="text-2xl font-serif font-bold {{ $stats['low_stock_count'] > 0 ? 'text-amber-600' : 'text-[#27213A]' }} mt-1">
                    {{ $stats['low_stock_count'] }}
                </h3>
                <span class="text-[11px] text-gray-400 mt-0.5 block">{{ $stats['active_products'] }} Active Catalog SKUs</span>
            </div>
            <div class="w-12 h-12 rounded-2xl {{ $stats['low_stock_count'] > 0 ? 'bg-amber-50 text-amber-600' : 'bg-gray-50 text-gray-400' }} flex items-center justify-center font-bold text-xl">
                ⚠️
            </div>
        </div>
    </div>

    <!-- Low Stock Immediate Warning Banner -->
    @if($lowStockProducts->count() > 0)
        <div class="p-5 rounded-3xl bg-amber-50 border border-amber-200 text-amber-900 shadow-sm">
            <div class="flex items-center justify-between pb-3 border-b border-amber-200/60 mb-3">
                <div class="flex items-center space-x-2">
                    <span class="text-base font-bold">⚠️</span>
                    <h4 class="font-bold text-xs uppercase tracking-wider">Inventory Threshold Alert — Immediate Restock Needed</h4>
                </div>
                <a href="{{ route('admin.inventory.index') }}" class="text-xs font-bold text-amber-800 hover:underline">
                    Manage Inventory &rarr;
                </a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 text-xs">
                @foreach($lowStockProducts as $low)
                    <div class="p-3 bg-white/80 rounded-xl flex justify-between items-center">
                        <div>
                            <span class="font-bold text-gray-900 block">{{ $low->name }}</span>
                            <span class="text-[11px] text-gray-400 font-mono">{{ $low->sku }}</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-800 font-bold text-xs">
                            {{ $low->stock_quantity }} left (min: {{ $low->low_stock_threshold }})
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Appointments Table -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-sm space-y-4">
            <div class="flex justify-between items-center pb-3 border-b border-gray-100">
                <h3 class="font-serif font-bold text-base text-[#27213A]">Recent Appointment Bookings</h3>
                <a href="{{ route('admin.appointments.index') }}" class="text-xs font-semibold text-[#6D28D9] hover:underline">All Appointments &rarr;</a>
            </div>

            <div class="divide-y divide-gray-50 text-xs">
                @forelse($recentAppointments as $apt)
                    <div class="py-3 flex justify-between items-center">
                        <div>
                            <span class="font-bold text-[#27213A] block text-sm">{{ $apt->service->name }}</span>
                            <span class="text-gray-500 text-[11px]">
                                Client: <strong>{{ $apt->customer->name }}</strong> • Specialist: {{ $apt->staffProfile->name }}
                            </span>
                            <span class="text-gray-400 block text-[10px]">
                                {{ $apt->appointment_date->format('M d, Y') }} at {{ \Carbon\Carbon::parse($apt->start_time)->format('h:i A') }}
                            </span>
                        </div>
                        <div class="text-right">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $apt->status_badge_class }}">
                                {{ ucfirst(str_replace('_', ' ', $apt->status)) }}
                            </span>
                            <a href="{{ route('admin.appointments.show', $apt->id) }}" class="block text-[#6D28D9] font-medium text-[11px] mt-1 hover:underline">Manage</a>
                        </div>
                    </div>
                @empty
                    <p class="py-6 text-center text-gray-400">No appointments recorded yet.</p>
                @endforelse
            </div>
        </div>

        <!-- Recent Product Orders Table -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-sm space-y-4">
            <div class="flex justify-between items-center pb-3 border-b border-gray-100">
                <h3 class="font-serif font-bold text-base text-[#27213A]">Recent Skincare Orders</h3>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-[#6D28D9] hover:underline">All Orders &rarr;</a>
            </div>

            <div class="divide-y divide-gray-50 text-xs">
                @forelse($recentOrders as $order)
                    <div class="py-3 flex justify-between items-center">
                        <div>
                            <span class="font-bold text-[#27213A] block text-sm">#{{ $order->order_number }}</span>
                            <span class="text-gray-500 text-[11px]">Client: <strong>{{ $order->customer?->name ?? $order->shipping_name ?? 'Walk-in customer' }}</strong> ({{ $order->items->count() }} items)</span>
                            <span class="text-gray-400 block text-[10px]">{{ $order->created_at->format('M d, Y h:i A') }}</span>
                        </div>
                        <div class="text-right">
                            <span class="font-serif font-bold text-[#27213A] text-sm block">${{ number_format($order->total, 2) }}</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $order->payment_status_badge_class }}">
                                {{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}
                            </span>
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="block text-[#6D28D9] font-medium text-[11px] mt-1 hover:underline">Review</a>
                        </div>
                    </div>
                @empty
                    <p class="py-6 text-center text-gray-400">No orders placed yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

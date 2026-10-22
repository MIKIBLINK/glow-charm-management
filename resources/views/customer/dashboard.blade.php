@extends('layouts.customer')

@section('header_title', 'Client Dashboard')

@section('content')
<div class="space-y-8 max-w-7xl">
    <!-- Welcome Banner & Stat Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm flex items-center space-x-4">
            <div class="w-12 h-12 rounded-2xl bg-purple-100 text-[#6D28D9] flex items-center justify-center font-bold text-lg">
                📅
            </div>
            <div>
                <span class="text-xs text-[#777184] uppercase tracking-wider font-semibold">Total Bookings</span>
                <h3 class="text-2xl font-serif font-bold text-[#27213A] mt-0.5">{{ $stats['total_appointments'] }}</h3>
            </div>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm flex items-center space-x-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold text-lg">
                ✨
            </div>
            <div>
                <span class="text-xs text-[#777184] uppercase tracking-wider font-semibold">Completed Treatments</span>
                <h3 class="text-2xl font-serif font-bold text-[#27213A] mt-0.5">{{ $stats['completed_treatments'] }}</h3>
            </div>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm flex items-center space-x-4">
            <div class="w-12 h-12 rounded-2xl bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-lg">
                🛍
            </div>
            <div>
                <span class="text-xs text-[#777184] uppercase tracking-wider font-semibold">Skincare Orders</span>
                <h3 class="text-2xl font-serif font-bold text-[#27213A] mt-0.5">{{ $stats['total_orders'] }}</h3>
            </div>
        </div>
    </div>

    <!-- Next Upcoming Appointment -->
    @if($upcomingAppointment)
        <div class="bg-gradient-to-r from-purple-900 to-[#6D28D9] text-white p-8 rounded-3xl shadow-xl shadow-purple-900/10 relative overflow-hidden">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 relative z-10">
                <div class="space-y-2">
                    <span class="text-[11px] font-bold uppercase tracking-widest text-purple-200 bg-white/10 px-3 py-1 rounded-full">Your Next Appointment</span>
                    <h2 class="text-2xl sm:text-3xl font-serif font-bold">{{ $upcomingAppointment->service->name }}</h2>
                    <p class="text-xs text-purple-200">
                        Practitioner: <strong class="text-white">{{ $upcomingAppointment->staffProfile->name }}</strong> •
                        Date: <strong class="text-white">{{ $upcomingAppointment->appointment_date->format('l, M d, Y') }} at {{ \Carbon\Carbon::parse($upcomingAppointment->start_time)->format('h:i A') }}</strong>
                    </p>
                </div>

                <div class="flex items-center space-x-3">
                    <a href="{{ route('customer.appointments.show', $upcomingAppointment->id) }}" class="px-5 py-2.5 rounded-xl bg-white text-[#6D28D9] text-xs font-semibold uppercase tracking-wider hover:bg-purple-50 transition-all shadow-md">
                        View Details
                    </a>
                </div>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Appointments -->
        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm space-y-4">
            <div class="flex justify-between items-center pb-3 border-b border-gray-100">
                <h3 class="font-serif font-bold text-base text-[#27213A]">Recent Appointments</h3>
                <a href="{{ route('customer.appointments.index') }}" class="text-xs font-semibold text-[#6D28D9] hover:underline">View All</a>
            </div>

            <div class="divide-y divide-gray-50 text-xs">
                @forelse($recentAppointments as $apt)
                    <div class="py-3.5 flex justify-between items-center">
                        <div>
                            <span class="font-bold text-[#27213A] block text-sm">{{ $apt->service->name }}</span>
                            <span class="text-gray-400 block text-[11px] mt-0.5">
                                {{ $apt->appointment_date->format('M d, Y') }} • {{ $apt->staffProfile->name }}
                            </span>
                        </div>
                        <div class="text-right">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $apt->status_badge_class }}">
                                {{ ucfirst(str_replace('_', ' ', $apt->status)) }}
                            </span>
                            <a href="{{ route('customer.appointments.show', $apt->id) }}" class="block text-[#6D28D9] font-medium text-[11px] mt-1 hover:underline">Details &rarr;</a>
                        </div>
                    </div>
                @empty
                    <p class="py-6 text-center text-gray-400">No appointments recorded yet.</p>
                @endforelse
            </div>
        </div>

        <!-- Recent Skincare Orders -->
        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm space-y-4">
            <div class="flex justify-between items-center pb-3 border-b border-gray-100">
                <h3 class="font-serif font-bold text-base text-[#27213A]">Recent Product Orders</h3>
                <a href="{{ route('customer.orders.index') }}" class="text-xs font-semibold text-[#6D28D9] hover:underline">View All</a>
            </div>

            <div class="divide-y divide-gray-50 text-xs">
                @forelse($recentOrders as $order)
                    <div class="py-3.5 flex justify-between items-center">
                        <div>
                            <span class="font-bold text-[#27213A] block text-sm">Order #{{ $order->order_number }}</span>
                            <span class="text-gray-400 block text-[11px] mt-0.5">
                                {{ $order->created_at->format('M d, Y') }} • {{ $order->items->count() }} item(s)
                            </span>
                        </div>
                        <div class="text-right">
                            <span class="font-serif font-bold text-[#27213A] text-sm block">${{ number_format($order->total, 2) }}</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $order->order_status_badge_class }}">
                                {{ ucfirst($order->order_status) }}
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="py-6 text-center text-gray-400">No product orders yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

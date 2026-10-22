@extends('layouts.admin')

@section('header_title', 'Clinic Business Analytics & Reports')

@section('content')
<div class="space-y-8 max-w-7xl">
    <!-- Date Filter & CSV Export Actions -->
    <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center gap-4 text-xs">
        <form action="{{ route('admin.reports.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
            <div>
                <label class="block font-semibold uppercase text-gray-400 text-[10px] mb-1">From Date</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="px-3.5 py-2 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
            </div>

            <div>
                <label class="block font-semibold uppercase text-gray-400 text-[10px] mb-1">To Date</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="px-3.5 py-2 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
            </div>

            <div class="pt-5">
                <button type="submit" class="px-4 py-2 bg-[#6D28D9] hover:bg-[#4C1D95] text-white font-semibold rounded-xl uppercase tracking-wider text-[11px] transition-all">
                    Update Report
                </button>
            </div>
        </form>

        <div class="flex items-center space-x-3 pt-4 md:pt-0 border-t md:border-t-0 border-gray-100 w-full md:w-auto">
            <a href="{{ route('admin.reports.exportAppointments', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
               class="px-4 py-2 bg-purple-50 text-[#6D28D9] hover:bg-purple-100 rounded-xl font-semibold text-xs transition-colors flex items-center gap-1.5">
                <span>📥</span> Export Appointments CSV
            </a>
            <a href="{{ route('admin.reports.exportSales', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
               class="px-4 py-2 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 rounded-xl font-semibold text-xs transition-colors flex items-center gap-1.5">
                <span>📥</span> Export Sales CSV
            </a>
        </div>
    </div>

    <!-- Analytics KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm">
            <span class="text-xs font-semibold uppercase tracking-wider text-[#777184]">Verified Sales in Period</span>
            <h3 class="text-3xl font-serif font-bold text-[#6D28D9] mt-1">${{ number_format($totalSales, 2) }}</h3>
            <span class="text-[11px] text-gray-400 mt-0.5 block">{{ $totalOrdersCount }} Product Orders Fulfilled</span>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm">
            <span class="text-xs font-semibold uppercase tracking-wider text-[#777184]">Completed Procedures</span>
            <h3 class="text-3xl font-serif font-bold text-emerald-700 mt-1">{{ $appointmentsByStatus['completed'] ?? 0 }}</h3>
            <span class="text-[11px] text-gray-400 mt-0.5 block">Pending Review: {{ $appointmentsByStatus['pending'] ?? 0 }}</span>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm">
            <span class="text-xs font-semibold uppercase tracking-wider text-[#777184]">Low-Stock Threshold Items</span>
            <h3 class="text-3xl font-serif font-bold text-amber-600 mt-1">{{ $lowStockCount }}</h3>
            <span class="text-[11px] text-gray-400 mt-0.5 block">Immediate Restock Required</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Service Popularity -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-sm space-y-4">
            <h3 class="font-serif font-bold text-base text-[#27213A]">Most Requested Clinical Treatments</h3>
            <div class="divide-y divide-gray-50 text-xs">
                @forelse($popularServices as $svc)
                    <div class="py-3 flex justify-between items-center">
                        <div>
                            <span class="font-bold text-[#27213A] block text-sm">{{ $svc->name }}</span>
                            <span class="text-gray-400 text-[11px]">{{ $svc->category?->name ?? 'Clinical' }} • ${{ number_format($svc->price, 2) }}</span>
                        </div>
                        <span class="font-mono font-bold text-[#6D28D9] text-sm bg-purple-50 px-3 py-1 rounded-full">
                            {{ $svc->appointments_count }} sessions
                        </span>
                    </div>
                @empty
                    <p class="py-6 text-center text-gray-400">No appointment data in this date range.</p>
                @endforelse
            </div>
        </div>

        <!-- Staff Workload -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-sm space-y-4">
            <h3 class="font-serif font-bold text-base text-[#27213A]">Practitioner Treatment Workload</h3>
            <div class="divide-y divide-gray-50 text-xs">
                @forelse($staffWorkload as $sw)
                    <div class="py-3 flex justify-between items-center">
                        <div>
                            <span class="font-bold text-[#27213A] block text-sm">{{ $sw->name }}</span>
                            <span class="text-gray-400 text-[11px]">{{ $sw->title }}</span>
                        </div>
                        <span class="font-mono font-bold text-indigo-700 text-sm bg-indigo-50 px-3 py-1 rounded-full">
                            {{ $sw->appointments_count }} treatments
                        </span>
                    </div>
                @empty
                    <p class="py-6 text-center text-gray-400">No practitioner workload data recorded.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

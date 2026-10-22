@extends('layouts.staff')

@section('header_title', 'My Assigned Appointments')

@section('content')
<div class="space-y-6 max-w-7xl">
    <!-- Filter Bar -->
    <div class="bg-white p-5 rounded-3xl border border-gray-100 shadow-sm">
        <form action="{{ route('staff.appointments.index') }}" method="GET" class="flex flex-wrap items-center gap-4 text-xs">
            <div>
                <label class="block font-semibold uppercase text-gray-400 text-[10px] mb-1">Filter Date</label>
                <input type="date" name="date" value="{{ request('date') }}"
                       class="px-3.5 py-2 border border-gray-200 rounded-xl focus:ring-indigo-500">
            </div>

            <div>
                <label class="block font-semibold uppercase text-gray-400 text-[10px] mb-1">Filter Status</label>
                <select name="status" class="px-3.5 py-2 border border-gray-200 rounded-xl focus:ring-indigo-500">
                    <option value="">All Statuses</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="checked_in" {{ request('status') == 'checked_in' ? 'selected' : '' }}>Checked In</option>
                    <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
            </div>

            <div class="pt-5">
                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl uppercase tracking-wider text-[11px] transition-all">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#FAF9FC] border-b border-gray-100 text-gray-500 uppercase font-semibold">
                    <tr>
                        <th class="py-4 px-6">Ref</th>
                        <th class="py-4 px-6">Client</th>
                        <th class="py-4 px-6">Treatment</th>
                        <th class="py-4 px-6">Date & Time</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($appointments as $apt)
                        <tr class="hover:bg-indigo-50/20 transition-colors">
                            <td class="py-4 px-6 font-mono font-bold text-indigo-700">{{ $apt->booking_reference }}</td>
                            <td class="py-4 px-6">
                                <span class="font-bold text-gray-800 block">{{ $apt->customer->name }}</span>
                                <span class="text-gray-400 text-[11px]">{{ $apt->customer->phone ?? 'No phone' }}</span>
                            </td>
                            <td class="py-4 px-6 font-bold text-[#27213A]">{{ $apt->service->name }}</td>
                            <td class="py-4 px-6 text-gray-700">
                                {{ $apt->appointment_date->format('M d, Y') }} <br>
                                <span class="text-gray-400 text-[11px]">{{ \Carbon\Carbon::parse($apt->start_time)->format('h:i A') }} ({{ $apt->duration_minutes }}m)</span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $apt->status_badge_class }}">
                                    {{ ucfirst(str_replace('_', ' ', $apt->status)) }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <a href="{{ route('staff.appointments.show', $apt->id) }}" class="px-3.5 py-1.5 rounded-xl bg-indigo-50 text-indigo-700 hover:bg-indigo-600 hover:text-white font-semibold text-xs transition-all">
                                    Manage
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-gray-400">No appointments found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $appointments->links() }}
    </div>
</div>
@endsection

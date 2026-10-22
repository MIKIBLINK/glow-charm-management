@extends('layouts.admin')

@section('header_title', 'Appointment Administration')

@section('content')
<div class="space-y-6 max-w-7xl">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-xl font-serif font-bold text-[#27213A]">All Appointments</h2>
            <p class="text-xs text-[#777184]">Monitor clinic schedules, process confirmations, and manage status transitions.</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white p-5 rounded-3xl border border-gray-100 shadow-sm">
        <form action="{{ route('admin.appointments.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center text-xs">
            <div class="md:col-span-4">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search reference, client name, phone..."
                       class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
            </div>

            <div class="md:col-span-3">
                <select name="status" class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
                    <option value="">All Statuses</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending Review</option>
                    <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="checked_in" {{ request('status') == 'checked_in' ? 'selected' : '' }}>Checked In</option>
                    <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    <option value="no_show" {{ request('status') == 'no_show' ? 'selected' : '' }}>No Show</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <input type="date" name="date" value="{{ request('date') }}"
                       class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
            </div>

            <div class="md:col-span-2">
                <select name="staff_id" class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
                    <option value="">All Staff</option>
                    @foreach($staffMembers as $staff)
                        <option value="{{ $staff->id }}" {{ request('staff_id') == $staff->id ? 'selected' : '' }}>{{ $staff->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-1">
                <button type="submit" class="w-full py-2.5 bg-[#27213A] text-white rounded-xl font-semibold uppercase text-[10px] tracking-wider hover:bg-black transition-colors">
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
                        <th class="py-4 px-6">Reference</th>
                        <th class="py-4 px-6">Client</th>
                        <th class="py-4 px-6">Treatment</th>
                        <th class="py-4 px-6">Specialist</th>
                        <th class="py-4 px-6">Date & Time</th>
                        <th class="py-4 px-6">Fee</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($appointments as $apt)
                        <tr class="hover:bg-purple-50/20 transition-colors">
                            <td class="py-4 px-6 font-mono font-bold text-[#6D28D9]">{{ $apt->booking_reference }}</td>
                            <td class="py-4 px-6">
                                <span class="font-bold text-gray-800 block text-sm">{{ $apt->customer->name }}</span>
                                <span class="text-gray-400 text-[11px]">{{ $apt->customer->phone ?? $apt->customer->email }}</span>
                            </td>
                            <td class="py-4 px-6 font-bold text-[#27213A]">{{ $apt->service->name }}</td>
                            <td class="py-4 px-6 text-gray-600">{{ $apt->staffProfile->name }}</td>
                            <td class="py-4 px-6 text-gray-700">
                                {{ $apt->appointment_date->format('M d, Y') }} <br>
                                <span class="text-gray-400 text-[11px]">{{ \Carbon\Carbon::parse($apt->start_time)->format('h:i A') }} ({{ $apt->duration_minutes }}m)</span>
                            </td>
                            <td class="py-4 px-6 font-serif font-bold text-[#27213A]">${{ number_format($apt->price, 2) }}</td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $apt->status_badge_class }}">
                                    {{ ucfirst(str_replace('_', ' ', $apt->status)) }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <a href="{{ route('admin.appointments.show', $apt->id) }}" class="px-3.5 py-1.5 rounded-xl bg-purple-50 text-[#6D28D9] hover:bg-[#6D28D9] hover:text-white font-semibold text-xs transition-all">
                                    Manage
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-gray-400">No appointments found.</td>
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

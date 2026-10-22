@extends('layouts.customer')

@section('header_title', 'My Appointments')

@section('content')
<div class="space-y-6 max-w-7xl">
    <!-- Status Filter Tabs -->
    <div class="flex items-center space-x-2 border-b border-gray-100 pb-3 text-xs font-semibold uppercase tracking-wider">
        <a href="{{ route('customer.appointments.index', ['status' => 'all']) }}"
           class="px-4 py-2 rounded-xl {{ $status === 'all' ? 'bg-[#6D28D9] text-white' : 'text-gray-500 hover:text-gray-800' }}">
            All Bookings
        </a>
        <a href="{{ route('customer.appointments.index', ['status' => 'upcoming']) }}"
           class="px-4 py-2 rounded-xl {{ $status === 'upcoming' ? 'bg-[#6D28D9] text-white' : 'text-gray-500 hover:text-gray-800' }}">
            Upcoming
        </a>
        <a href="{{ route('customer.appointments.index', ['status' => 'completed']) }}"
           class="px-4 py-2 rounded-xl {{ $status === 'completed' ? 'bg-[#6D28D9] text-white' : 'text-gray-500 hover:text-gray-800' }}">
            Completed
        </a>
        <a href="{{ route('customer.appointments.index', ['status' => 'cancelled']) }}"
           class="px-4 py-2 rounded-xl {{ $status === 'cancelled' ? 'bg-[#6D28D9] text-white' : 'text-gray-500 hover:text-gray-800' }}">
            Cancelled / Rejected
        </a>
    </div>

    <!-- Appointments Table -->
    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#FAF9FC] border-b border-gray-100 text-gray-500 uppercase font-semibold">
                    <tr>
                        <th class="py-4 px-6">Reference</th>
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
                        <tr class="hover:bg-purple-50/30 transition-colors">
                            <td class="py-4 px-6 font-mono font-bold text-[#6D28D9]">{{ $apt->booking_reference }}</td>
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
                                <a href="{{ route('customer.appointments.show', $apt->id) }}" class="px-3.5 py-1.5 rounded-xl bg-purple-50 text-[#6D28D9] hover:bg-[#6D28D9] hover:text-white font-semibold text-xs transition-all">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-gray-400">No appointments found.</td>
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

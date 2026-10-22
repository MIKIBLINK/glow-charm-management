@extends('layouts.staff')

@section('header_title', 'Practitioner Dashboard')

@section('content')
<div class="space-y-8 max-w-7xl">
    <!-- Stats Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm flex items-center space-x-4">
            <div class="w-12 h-12 rounded-2xl bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-lg">
                🕒
            </div>
            <div>
                <span class="text-xs text-[#777184] uppercase tracking-wider font-semibold">Today's Sessions</span>
                <h3 class="text-2xl font-serif font-bold text-[#27213A] mt-0.5">{{ $stats['today_count'] }}</h3>
            </div>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm flex items-center space-x-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center font-bold text-lg">
                ⏳
            </div>
            <div>
                <span class="text-xs text-[#777184] uppercase tracking-wider font-semibold">Pending Requests</span>
                <h3 class="text-2xl font-serif font-bold text-[#27213A] mt-0.5">{{ $stats['pending_count'] }}</h3>
            </div>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm flex items-center space-x-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold text-lg">
                ✓
            </div>
            <div>
                <span class="text-xs text-[#777184] uppercase tracking-wider font-semibold">Total Completed</span>
                <h3 class="text-2xl font-serif font-bold text-[#27213A] mt-0.5">{{ $stats['completed_count'] }}</h3>
            </div>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm flex items-center space-x-4">
            <div class="w-12 h-12 rounded-2xl bg-purple-100 text-[#6D28D9] flex items-center justify-center font-bold text-lg">
                ✨
            </div>
            <div>
                <span class="text-xs text-[#777184] uppercase tracking-wider font-semibold">Assigned Protocols</span>
                <h3 class="text-2xl font-serif font-bold text-[#27213A] mt-0.5">{{ $stats['assigned_services_count'] }}</h3>
            </div>
        </div>
    </div>

    <!-- Today's Appointment Schedule -->
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-sm space-y-4">
        <div class="flex justify-between items-center pb-4 border-b border-gray-100">
            <div>
                <h3 class="font-serif font-bold text-lg text-[#27213A]">Today's Clinical Schedule</h3>
                <span class="text-xs text-[#777184]">{{ date('l, F d, Y') }}</span>
            </div>
            <a href="{{ route('staff.appointments.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">
                View Full Roster &rarr;
            </a>
        </div>

        <div class="divide-y divide-gray-50">
            @forelse($todayAppointments as $apt)
                <div class="py-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div class="flex items-center space-x-4">
                        <div class="w-14 text-center">
                            <span class="text-sm font-bold text-indigo-900 block font-mono">
                                {{ \Carbon\Carbon::parse($apt->start_time)->format('H:i') }}
                            </span>
                            <span class="text-[10px] text-gray-400 block">{{ $apt->duration_minutes }}m</span>
                        </div>
                        <div>
                            <h4 class="font-serif font-bold text-sm text-[#27213A]">{{ $apt->service->name }}</h4>
                            <span class="text-xs text-gray-500">Client: <strong>{{ $apt->customer->name }}</strong> ({{ $apt->customer->phone ?? 'No phone' }})</span>
                            <span class="text-[11px] text-gray-400 font-mono block">Ref: {{ $apt->booking_reference }}</span>
                        </div>
                    </div>

                    <div class="flex items-center space-x-3 w-full sm:w-auto justify-between sm:justify-end">
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $apt->status_badge_class }}">
                            {{ ucfirst(str_replace('_', ' ', $apt->status)) }}
                        </span>

                        <!-- Action Transitions -->
                        @if($apt->status === 'confirmed')
                            <form action="{{ route('staff.appointments.status', $apt->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="checked_in">
                                <button type="submit" class="px-3 py-1.5 rounded-xl bg-blue-50 text-blue-700 hover:bg-blue-100 font-semibold text-xs">
                                    Check In
                                </button>
                            </form>
                        @elseif($apt->status === 'checked_in')
                            <form action="{{ route('staff.appointments.status', $apt->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="in_progress">
                                <button type="submit" class="px-3 py-1.5 rounded-xl bg-purple-50 text-purple-700 hover:bg-purple-100 font-semibold text-xs">
                                    Start Treatment
                                </button>
                            </form>
                        @elseif($apt->status === 'in_progress')
                            <a href="{{ route('staff.appointments.show', $apt->id) }}" class="px-3 py-1.5 rounded-xl bg-emerald-50 text-emerald-700 hover:bg-emerald-100 font-semibold text-xs">
                                Complete & Record
                            </a>
                        @endif

                        <a href="{{ route('staff.appointments.show', $apt->id) }}" class="p-2 text-gray-400 hover:text-gray-700 text-xs font-semibold">
                            Details &rarr;
                        </a>
                    </div>
                </div>
            @empty
                <p class="py-8 text-center text-xs text-gray-400">No appointments scheduled for you today.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

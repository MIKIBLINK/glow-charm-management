@extends('layouts.staff')

@section('header_title', 'My Working Schedule & Time Off')

@section('content')
<div class="max-w-4xl space-y-8">
    <!-- Weekly Working Roster -->
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-sm space-y-4">
        <div>
            <h3 class="font-serif font-bold text-lg text-[#27213A]">Weekly Working Hours</h3>
            <p class="text-xs text-[#777184]">Your configured weekly shift timings used by the online booking system.</p>
        </div>

        <div class="divide-y divide-gray-50 text-xs">
            @foreach($availabilities as $avail)
                <div class="py-3 flex justify-between items-center">
                    <span class="font-bold text-[#27213A] w-28">{{ $avail->day_name }}</span>
                    @if($avail->is_working)
                        <span class="text-gray-700">
                            {{ \Carbon\Carbon::parse($avail->start_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($avail->end_time)->format('h:i A') }}
                            @if($avail->break_start)
                                <span class="text-gray-400 text-[11px] ml-2">(Break: {{ \Carbon\Carbon::parse($avail->break_start)->format('h:i A') }} - {{ \Carbon\Carbon::parse($avail->break_end)->format('h:i A') }})</span>
                            @endif
                        </span>
                        <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold uppercase">Working</span>
                    @else
                        <span class="text-gray-400 italic">Off Duty</span>
                        <span class="px-2 py-0.5 rounded-full bg-gray-100 text-gray-500 text-[10px] font-bold uppercase">Rest Day</span>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <!-- Request Leave / Time Off -->
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-sm space-y-4">
        <div>
            <h3 class="font-serif font-bold text-lg text-[#27213A]">Submit Time Off / Leave</h3>
            <p class="text-xs text-[#777184]">The booking engine will automatically block clients from scheduling with you during these dates.</p>
        </div>

        <form action="{{ route('staff.schedule.leave') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @csrf

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Start Date</label>
                <input type="date" name="start_date" required min="{{ date('Y-m-d') }}"
                       class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-xs focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">End Date</label>
                <input type="date" name="end_date" required min="{{ date('Y-m-d') }}"
                       class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-xs focus:ring-indigo-500">
            </div>

            <div class="col-span-full">
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Reason (e.g. Annual Leave, Medical, Training)</label>
                <input type="text" name="reason" required placeholder="Reason for time off..."
                       class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-xs focus:ring-indigo-500">
            </div>

            <div class="col-span-full pt-2">
                <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold uppercase tracking-wider rounded-xl shadow-sm transition-all">
                    Record Time Off
                </button>
            </div>
        </form>

        @if($unavailabilities->count() > 0)
            <div class="pt-6 border-t border-gray-100 space-y-2 text-xs">
                <h4 class="font-bold text-[#27213A] uppercase text-[10px] tracking-wider">Scheduled Leaves</h4>
                <div class="divide-y divide-gray-50">
                    @foreach($unavailabilities as $leave)
                        <div class="py-2 flex justify-between items-center text-gray-600">
                            <span>{{ $leave->start_date->format('M d, Y') }} — {{ $leave->end_date->format('M d, Y') }}</span>
                            <span class="text-gray-500 italic">{{ $leave->reason }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

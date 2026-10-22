@extends('layouts.admin')

@section('header_title', 'Staff Working Hours & Schedule')

@section('content')
<div class="max-w-4xl bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-sm space-y-6">
    <div class="pb-4 border-b border-gray-100 flex justify-between items-center">
        <div>
            <h2 class="text-xl font-serif font-bold text-[#27213A]">Weekly Working Schedule: {{ $staff->name }}</h2>
            <p class="text-xs text-[#777184]">Define daily operational hours and break intervals for appointment slot calculations.</p>
        </div>
        <a href="{{ route('admin.staff.index') }}" class="text-xs font-semibold text-[#6D28D9] hover:underline">
            &larr; Back to Directory
        </a>
    </div>

    <form action="{{ route('admin.staff.updateSchedule', $staff->id) }}" method="POST" class="space-y-4">
        @csrf

        <div class="divide-y divide-gray-100">
            @php
                $dayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                $availMap = $staff->availabilities->keyBy('day_of_week');
            @endphp

            @for($d = 0; $d <= 6; $d++)
                @php $av = $availMap->get($d); @endphp
                <div class="py-4 grid grid-cols-1 md:grid-cols-12 gap-3 items-center text-xs">
                    <div class="md:col-span-3 flex items-center space-x-2">
                        <input type="checkbox" name="days[{{ $d }}][is_working]" id="day_{{ $d }}" value="1"
                               {{ (!$av || $av->is_working) ? 'checked' : '' }}
                               class="text-[#6D28D9] focus:ring-[#6D28D9] rounded">
                        <label for="day_{{ $d }}" class="font-bold text-gray-800 text-sm">{{ $dayNames[$d] }}</label>
                    </div>

                    <div class="md:col-span-4 flex items-center space-x-2">
                        <span>Work:</span>
                        <input type="time" name="days[{{ $d }}][start_time]" value="{{ $av ? substr($av->start_time, 0, 5) : '09:00' }}"
                               class="px-2 py-1.5 border border-gray-200 rounded-lg text-xs">
                        <span>to</span>
                        <input type="time" name="days[{{ $d }}][end_time]" value="{{ $av ? substr($av->end_time, 0, 5) : '18:00' }}"
                               class="px-2 py-1.5 border border-gray-200 rounded-lg text-xs">
                    </div>

                    <div class="md:col-span-5 flex items-center space-x-2">
                        <span>Break:</span>
                        <input type="time" name="days[{{ $d }}][break_start]" value="{{ ($av && $av->break_start) ? substr($av->break_start, 0, 5) : '12:00' }}"
                               class="px-2 py-1.5 border border-gray-200 rounded-lg text-xs">
                        <span>to</span>
                        <input type="time" name="days[{{ $d }}][break_end]" value="{{ ($av && $av->break_end) ? substr($av->break_end, 0, 5) : '13:00' }}"
                               class="px-2 py-1.5 border border-gray-200 rounded-lg text-xs">
                    </div>
                </div>
            @endfor
        </div>

        <div class="pt-4 border-t border-gray-100 flex justify-end">
            <button type="submit" class="px-6 py-2.5 bg-[#6D28D9] hover:bg-[#4C1D95] text-white text-xs font-semibold uppercase tracking-wider rounded-xl shadow-sm transition-all">
                Save Weekly Schedule
            </button>
        </div>
    </form>
</div>
@endsection

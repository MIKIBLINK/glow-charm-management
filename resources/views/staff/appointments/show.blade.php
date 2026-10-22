@extends('layouts.staff')

@section('header_title', 'Appointment Management & Treatment Record')

@section('content')
<div class="max-w-4xl space-y-8">
    <!-- Top Details Card -->
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-sm space-y-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 pb-6 border-b border-gray-100">
            <div>
                <span class="text-[10px] font-mono font-bold text-indigo-700 uppercase tracking-wider block">Ref: {{ $appointment->booking_reference }}</span>
                <h2 class="text-2xl font-serif font-bold text-[#27213A] mt-0.5">{{ $appointment->service->name }}</h2>
                <span class="text-xs text-gray-500">Client: <strong>{{ $appointment->customer->name }}</strong> ({{ $appointment->customer->phone ?? 'No phone' }})</span>
            </div>

            <div class="flex items-center space-x-3">
                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $appointment->status_badge_class }}">
                    {{ ucfirst(str_replace('_', ' ', $appointment->status)) }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 text-xs text-gray-600">
            <div>
                <span class="text-gray-400 block mb-1 uppercase font-semibold text-[10px]">Session Schedule</span>
                <span class="text-sm font-bold text-[#27213A] block">{{ $appointment->appointment_date->format('M d, Y') }}</span>
                <span class="text-indigo-700 font-mono">{{ \Carbon\Carbon::parse($appointment->start_time)->format('h:i A') }} ({{ $appointment->duration_minutes }}m)</span>
            </div>

            <div>
                <span class="text-gray-400 block mb-1 uppercase font-semibold text-[10px]">Customer Notes</span>
                <span class="text-gray-700 italic">{{ $appointment->customer_notes ?? 'None' }}</span>
            </div>

            <div>
                <span class="text-gray-400 block mb-1 uppercase font-semibold text-[10px]">Internal Notes</span>
                <span class="text-gray-700">{{ $appointment->internal_notes ?? 'No internal notes recorded yet.' }}</span>
            </div>
        </div>

        <!-- Status Transition Action Bar -->
        <div class="pt-6 border-t border-gray-100 flex flex-wrap items-center gap-3">
            <span class="text-xs font-bold uppercase tracking-wider text-gray-400 mr-2">Update Stage:</span>

            @if($appointment->status === 'confirmed')
                <form action="{{ route('staff.appointments.status', $appointment->id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="status" value="checked_in">
                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-semibold uppercase tracking-wider shadow-sm transition-all">
                        Check In Client
                    </button>
                </form>
            @endif

            @if(in_array($appointment->status, ['confirmed', 'checked_in']))
                <form action="{{ route('staff.appointments.status', $appointment->id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="status" value="in_progress">
                    <button type="submit" class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-xl text-xs font-semibold uppercase tracking-wider shadow-sm transition-all">
                        Mark In Progress
                    </button>
                </form>
            @endif

            @if($appointment->status === 'in_progress')
                <form action="{{ route('staff.appointments.status', $appointment->id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="status" value="completed">
                    <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-semibold uppercase tracking-wider shadow-sm transition-all">
                        Mark Treatment Completed
                    </button>
                </form>
            @endif

            @if(!in_array($appointment->status, ['completed', 'cancelled']))
                <form action="{{ route('staff.appointments.status', $appointment->id) }}" method="POST" onsubmit="return confirm('Mark client as no-show?')">
                    @csrf
                    <input type="hidden" name="status" value="no_show">
                    <button type="submit" class="px-4 py-2 border border-gray-200 text-gray-600 hover:bg-gray-100 rounded-xl text-xs font-semibold uppercase tracking-wider transition-all">
                        No Show
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- Clinical Treatment Record Form (Part 7.4) -->
    @if(in_array($appointment->status, ['checked_in', 'in_progress', 'completed'], true))
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-sm space-y-5">
        <div>
            <h3 class="font-serif font-bold text-lg text-[#27213A]">Clinical Treatment Notes & Regimen</h3>
            <p class="text-xs text-[#777184]">Record skin observations, products applied, and patient aftercare instructions.</p>
        </div>

        <form action="{{ route('staff.appointments.treatment', $appointment->id) }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Treatment Notes & Observations</label>
                <textarea name="notes" rows="4" required placeholder="Detailed clinical observations, skin sensitivity, protocols applied..."
                          class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-xs focus:ring-indigo-500 focus:border-indigo-500">{{ old('notes', $appointment->treatmentRecord?->notes) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Aftercare Recommendations for Client</label>
                <textarea name="recommendations" rows="2" placeholder="e.g. Apply SPF 50 daily, avoid exfoliating acids for 48 hours..."
                          class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-xs focus:ring-indigo-500 focus:border-indigo-500">{{ old('recommendations', $appointment->treatmentRecord?->recommendations) }}</textarea>
            </div>

            <div class="flex items-center">
                <input type="hidden" name="consent_obtained" value="0">
                <input type="checkbox" name="consent_obtained" id="consent" value="1"
                       class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                <label for="consent" class="ml-2 block text-xs text-gray-700">Patient consent obtained prior to starting procedure</label>
            </div>

            <div class="pt-2">
                <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold uppercase tracking-wider rounded-xl shadow-sm transition-all">
                    Save Treatment Record
                </button>
            </div>
        </form>
    </div>
    @endif

    <!-- Client Past Treatments Context -->
    @if($customerHistory->count() > 0)
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-sm space-y-4">
            <h3 class="font-serif font-bold text-sm text-[#27213A]">Client's Previous Clinic Treatments</h3>
            <div class="divide-y divide-gray-50 text-xs text-gray-600">
                @foreach($customerHistory as $past)
                    <div class="py-2.5 flex justify-between">
                        <span>{{ $past->service->name }} ({{ $past->appointment_date->format('M d, Y') }})</span>
                        <span class="text-emerald-600 font-semibold">Completed</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection

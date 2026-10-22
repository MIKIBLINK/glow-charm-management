@extends('layouts.admin')

@section('header_title', 'Manage Appointment')

@section('content')
<div class="max-w-5xl space-y-8">
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-sm space-y-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 pb-6 border-b border-gray-100">
            <div>
                <span class="text-[10px] font-mono font-bold text-[#6D28D9] uppercase tracking-wider block">Reference: {{ $appointment->booking_reference }}</span>
                <h2 class="text-2xl font-serif font-bold text-[#27213A] mt-0.5">{{ $appointment->service->name }}</h2>
                <span class="text-xs text-gray-500">Client: <strong>{{ $appointment->customer->name }}</strong> ({{ $appointment->customer->phone ?? 'No phone' }} | {{ $appointment->customer->email }})</span>
            </div>

            <div>
                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $appointment->status_badge_class }}">
                    {{ ucfirst(str_replace('_', ' ', $appointment->status)) }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 text-xs text-gray-600">
            <div>
                <span class="text-gray-400 block mb-1 uppercase font-semibold text-[10px]">Assigned Specialist</span>
                <span class="text-sm font-bold text-[#27213A] block">{{ $appointment->staffProfile->name }}</span>
                <span class="text-xs text-gray-500">{{ $appointment->staffProfile->title }}</span>
            </div>

            <div>
                <span class="text-gray-400 block mb-1 uppercase font-semibold text-[10px]">Session Schedule</span>
                <span class="text-sm font-bold text-[#27213A] block">{{ $appointment->appointment_date->format('M d, Y') }}</span>
                <span class="text-indigo-700 font-mono">{{ \Carbon\Carbon::parse($appointment->start_time)->format('h:i A') }} ({{ $appointment->duration_minutes }}m)</span>
            </div>

            <div>
                <span class="text-gray-400 block mb-1 uppercase font-semibold text-[10px]">Price</span>
                <span class="text-lg font-serif font-bold text-[#6D28D9]">${{ number_format($appointment->price, 2) }}</span>
            </div>
        </div>

        @if($appointment->customer_notes)
            <div class="p-4 rounded-xl bg-purple-50/50 text-xs text-gray-700">
                <strong>Customer Notes:</strong> {{ $appointment->customer_notes }}
            </div>
        @endif

        @if($appointment->internal_notes)
            <div class="p-4 rounded-xl bg-gray-50 text-xs text-gray-700">
                <strong>Internal Administrative Notes:</strong>
                <pre class="font-sans whitespace-pre-wrap mt-1 text-gray-600">{{ $appointment->internal_notes }}</pre>
            </div>
        @endif
    </div>

    <!-- Controls Grid: Status Transition & Rescheduling -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- 1. Status Update Form -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-sm space-y-4">
            <h3 class="font-serif font-bold text-base text-[#27213A]">Update Appointment Status</h3>

            <form action="{{ route('admin.appointments.status', $appointment->id) }}" method="POST" class="space-y-4 text-xs">
                @csrf

                <div>
                    <label class="block font-semibold uppercase text-gray-700 tracking-wider mb-1">Target Status</label>
                    <select name="status" required class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
                        <option value="pending" {{ $appointment->status === 'pending' ? 'selected' : '' }}>Pending Review</option>
                        <option value="confirmed" {{ $appointment->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="checked_in" {{ $appointment->status === 'checked_in' ? 'selected' : '' }}>Checked In</option>
                        <option value="in_progress" {{ $appointment->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="completed" {{ $appointment->status === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ $appointment->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        <option value="rejected" {{ $appointment->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                        <option value="no_show" {{ $appointment->status === 'no_show' ? 'selected' : '' }}>No Show</option>
                    </select>
                </div>

                <div>
                    <label class="block font-semibold uppercase text-gray-700 tracking-wider mb-1">Internal Transition Notes</label>
                    <textarea name="notes" rows="2" placeholder="Reason or administrative remarks..."
                              class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]"></textarea>
                </div>

                <button type="submit" class="px-5 py-2.5 bg-[#6D28D9] hover:bg-[#4C1D95] text-white font-semibold uppercase tracking-wider rounded-xl shadow-sm transition-all text-xs">
                    Update Status
                </button>
            </form>
        </div>

        <!-- 2. Reschedule Form -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-sm space-y-4">
            <h3 class="font-serif font-bold text-base text-[#27213A]">Reschedule Appointment</h3>

            <form action="{{ route('admin.appointments.reschedule', $appointment->id) }}" method="POST" class="space-y-4 text-xs">
                @csrf

                <div>
                    <label class="block font-semibold uppercase text-gray-700 tracking-wider mb-1">Practitioner Specialist</label>
                    <select name="staff_profile_id" required class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
                        @foreach($staffMembers as $staff)
                            <option value="{{ $staff->id }}" {{ $appointment->staff_profile_id == $staff->id ? 'selected' : '' }}>
                                {{ $staff->name }} ({{ $staff->title }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold uppercase text-gray-700 tracking-wider mb-1">New Date</label>
                        <input type="date" name="appointment_date" value="{{ $appointment->appointment_date->format('Y-m-d') }}" required min="{{ date('Y-m-d') }}"
                               class="w-full px-3 py-2 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
                    </div>

                    <div>
                        <label class="block font-semibold uppercase text-gray-700 tracking-wider mb-1">New Start Time</label>
                        <input type="time" name="start_time" value="{{ substr($appointment->start_time, 0, 5) }}" required
                               class="w-full px-3 py-2 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
                    </div>
                </div>

                <button type="submit" class="px-5 py-2.5 bg-[#27213A] hover:bg-black text-white font-semibold uppercase tracking-wider rounded-xl shadow-sm transition-all text-xs">
                    Apply Reschedule
                </button>
            </form>
        </div>
    </div>

    <!-- Status History Audit Trail -->
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-sm space-y-4">
        <h3 class="font-serif font-bold text-base text-[#27213A]">Status Transition Audit Trail</h3>
        <div class="divide-y divide-gray-50 text-xs">
            @forelse($appointment->statusHistories as $hist)
                <div class="py-2.5 flex justify-between items-center text-gray-600">
                    <div>
                        <span class="font-bold text-[#27213A]">
                            {{ $hist->from_status ? ucfirst($hist->from_status) . ' → ' : '' }}{{ ucfirst($hist->to_status) }}
                        </span>
                        @if($hist->notes)
                            <span class="text-gray-500 block text-[11px] italic">{{ $hist->notes }}</span>
                        @endif
                    </div>
                    <div class="text-right text-[11px] text-gray-400">
                        <span>{{ $hist->changedBy?->name ?? 'System' }}</span> •
                        <span>{{ $hist->created_at->format('M d, H:i') }}</span>
                    </div>
                </div>
            @empty
                <p class="py-4 text-center text-gray-400">No transition history recorded.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

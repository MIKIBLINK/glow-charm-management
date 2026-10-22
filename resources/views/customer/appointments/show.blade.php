@extends('layouts.customer')

@section('header_title', 'Appointment Details')

@section('content')
<div class="max-w-4xl space-y-8">
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-sm space-y-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 pb-6 border-b border-gray-100">
            <div>
                <span class="text-[10px] font-mono font-bold text-[#6D28D9] uppercase tracking-wider block">Reference: {{ $appointment->booking_reference }}</span>
                <h2 class="text-2xl font-serif font-bold text-[#27213A] mt-1">{{ $appointment->service->name }}</h2>
            </div>
            <div>
                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $appointment->status_badge_class }}">
                    {{ ucfirst(str_replace('_', ' ', $appointment->status)) }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-xs text-gray-600">
            <div>
                <span class="text-gray-400 block mb-1 uppercase font-semibold text-[10px]">Specialist Practitioner</span>
                <span class="text-sm font-bold text-[#27213A]">{{ $appointment->staffProfile->name }}</span>
                <span class="text-xs text-gray-500 block">{{ $appointment->staffProfile->title }}</span>
            </div>

            <div>
                <span class="text-gray-400 block mb-1 uppercase font-semibold text-[10px]">Scheduled Date & Time</span>
                <span class="text-sm font-bold text-[#27213A]">{{ $appointment->appointment_date->format('l, F d, Y') }}</span>
                <span class="text-xs text-[#6D28D9] font-medium block">
                    {{ \Carbon\Carbon::parse($appointment->start_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($appointment->end_time)->format('h:i A') }} ({{ $appointment->duration_minutes }}m)
                </span>
            </div>

            <div>
                <span class="text-gray-400 block mb-1 uppercase font-semibold text-[10px]">Service Fee</span>
                <span class="text-base font-serif font-bold text-[#6D28D9]">${{ number_format($appointment->price, 2) }}</span>
            </div>

            <div>
                <span class="text-gray-400 block mb-1 uppercase font-semibold text-[10px]">Your Special Notes</span>
                <span class="text-gray-700 italic">{{ $appointment->customer_notes ?? 'No special notes provided.' }}</span>
            </div>
        </div>

        <!-- Clinical Notes / Aftercare recommendations if completed -->
        @if($appointment->treatmentRecord)
            <div class="p-6 rounded-2xl bg-purple-50/60 border border-purple-100 space-y-3">
                <h4 class="font-serif font-bold text-sm text-[#4C1D95] flex items-center gap-1.5">
                    <span>📋</span>
                    <span>Clinical Treatment & Aftercare Recommendations</span>
                </h4>
                <div class="text-xs text-gray-700 space-y-2">
                    @if($appointment->treatmentRecord->recommendations)
                        <p><strong>Follow-up recommendations:</strong> {{ $appointment->treatmentRecord->recommendations }}</p>
                    @endif
                </div>
            </div>
        @endif

        @if($appointment->canBeRescheduled())
            <div class="pt-6 border-t border-gray-100">
                <h3 class="text-sm font-semibold text-[#27213A]">Reschedule appointment</h3>
                <p class="mt-1 text-xs text-[#777184]">Availability is checked again when you submit.</p>
                <form action="{{ route('customer.appointments.reschedule', $appointment->id) }}" method="POST" class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
                    @csrf
                    <div>
                        <label for="appointment_date" class="mb-1 block text-xs font-semibold">Date</label>
                        <input id="appointment_date" type="date" name="appointment_date" min="{{ now()->toDateString() }}" required class="w-full rounded-xl border-gray-200 text-sm">
                    </div>
                    <div>
                        <label for="start_time" class="mb-1 block text-xs font-semibold">Start time</label>
                        <input id="start_time" type="time" name="start_time" required class="w-full rounded-xl border-gray-200 text-sm">
                    </div>
                    <div>
                        <label for="staff_profile_id" class="mb-1 block text-xs font-semibold">Practitioner</label>
                        <select id="staff_profile_id" name="staff_profile_id" required class="w-full rounded-xl border-gray-200 text-sm">
                            @foreach($staffMembers as $staff)
                                <option value="{{ $staff->id }}" @selected($staff->id === $appointment->staff_profile_id)>{{ $staff->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="sm:col-span-3 justify-self-start rounded-xl bg-[#6D28D9] px-4 py-2.5 text-xs font-semibold text-white hover:bg-[#4C1D95]">Check availability and reschedule</button>
                </form>
            </div>
        @endif

        <!-- Cancellation Section if allowed -->
        @if($appointment->canBeCancelled())
            <div class="pt-6 border-t border-gray-100 flex flex-col sm:flex-row justify-between items-center gap-4">
                <span class="text-xs text-gray-500">Need to cancel your session? (Available up to 12 hours prior)</span>
                <form action="{{ route('customer.appointments.cancel', $appointment->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this appointment?')">
                    @csrf
                    <input type="hidden" name="reason" value="Cancelled by client via dashboard">
                    <button type="submit" class="px-4 py-2 border border-rose-200 text-rose-600 hover:bg-rose-50 rounded-xl text-xs font-semibold uppercase tracking-wider transition-all">
                        Cancel Appointment
                    </button>
                </form>
            </div>
        @elseif($appointment->status === 'cancelled')
            <div class="p-4 rounded-xl bg-rose-50 text-rose-800 text-xs">
                <strong>Appointment Cancelled:</strong> {{ $appointment->cancellation_reason ?? 'Cancelled by request.' }}
            </div>
        @endif
    </div>

    <!-- Feedback & Review Form if Completed -->
    @if($appointment->status === 'completed')
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-sm space-y-4">
            <h3 class="font-serif font-bold text-base text-[#27213A]">Leave Your Feedback for This Treatment</h3>
            <p class="text-xs text-[#777184]">Help us continue delivering exceptional clinical care by rating your experience.</p>

            <form action="{{ route('customer.reviews.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="service_id" value="{{ $appointment->service_id }}">

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Your Rating</label>
                    <select name="rating" required class="px-3 py-2 border border-gray-200 rounded-xl text-xs text-amber-500 font-bold focus:ring-[#6D28D9]">
                        <option value="5">★★★★★ — 5 Stars (Exceptional)</option>
                        <option value="4">★★★★☆ — 4 Stars (Very Good)</option>
                        <option value="3">★★★☆☆ — 3 Stars (Satisfactory)</option>
                        <option value="2">★★☆☆☆ — 2 Stars (Needs Improvement)</option>
                        <option value="1">★☆☆☆☆ — 1 Star (Unsatisfactory)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Your Review / Comments</label>
                    <textarea name="comment" rows="3" required placeholder="Describe your experience with the specialist and skin results..."
                              class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-xs focus:ring-[#6D28D9] focus:border-[#6D28D9]"></textarea>
                </div>

                <button type="submit" class="px-5 py-2.5 bg-[#6D28D9] hover:bg-[#4C1D95] text-white text-xs font-semibold uppercase tracking-wider rounded-xl shadow-sm transition-all">
                    Submit Review
                </button>
            </form>
        </div>
    @endif
</div>
@endsection

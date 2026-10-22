@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 py-16">
    <div class="bg-white rounded-3xl border border-gray-100 p-8 sm:p-10 shadow-xl shadow-purple-900/5 text-center space-y-6">
        <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto text-2xl font-bold">
            ✓
        </div>

        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-[#6D28D9]">Reservation Confirmed</span>
            <h1 class="text-3xl font-serif font-bold text-[#27213A] mt-2">Appointment Scheduled</h1>
            <p class="text-xs text-[#777184] mt-1">We look forward to welcoming you at Glow & Charm Beauty Clinic.</p>
        </div>

        <!-- Booking Reference Box -->
        <div class="p-4 rounded-2xl bg-[#FAF9FC] border border-purple-100 inline-block mx-auto">
            <span class="text-[10px] uppercase font-bold text-gray-400 block tracking-wider">Booking Reference</span>
            <span class="text-xl font-mono font-bold text-[#6D28D9] tracking-wider">{{ $appointment->booking_reference }}</span>
        </div>

        <!-- Appointment Details Table -->
        <div class="border-t border-b border-gray-100 py-4 text-xs text-left space-y-3">
            <div class="flex justify-between">
                <span class="text-gray-400">Treatment:</span>
                <span class="font-bold text-[#27213A]">{{ $appointment->service->name }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-400">Practitioner:</span>
                <span class="font-bold text-[#27213A]">{{ $appointment->staffProfile->name }} ({{ $appointment->staffProfile->title }})</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-400">Date & Time:</span>
                <span class="font-bold text-[#27213A]">
                    {{ $appointment->appointment_date->format('M d, Y') }} at {{ \Carbon\Carbon::parse($appointment->start_time)->format('h:i A') }}
                </span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-400">Duration:</span>
                <span class="font-bold text-[#27213A]">{{ $appointment->duration_minutes }} Minutes</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-400">Total Fee:</span>
                <span class="font-bold text-[#6D28D9] font-serif text-sm">${{ number_format($appointment->price, 2) }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-400">Current Status:</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $appointment->status_badge_class }}">
                    {{ ucfirst(str_replace('_', ' ', $appointment->status)) }}
                </span>
            </div>
        </div>

        <div class="p-4 rounded-2xl bg-purple-50 text-[11px] text-[#4C1D95] text-left leading-relaxed">
            <strong>Clinic Visit Information:</strong> Please arrive 10 minutes early to complete initial skin profiling. If you need to reschedule or cancel, please do so at least 12 hours prior via your client dashboard.
        </div>

        <div class="pt-2 flex flex-col sm:flex-row justify-center gap-3">
            <a href="{{ route('customer.appointments.show', $appointment->id) }}" class="px-6 py-3 rounded-xl bg-[#6D28D9] hover:bg-[#4C1D95] text-white font-semibold text-xs uppercase tracking-wider shadow-sm transition-all">
                View in Client Dashboard
            </a>
            <a href="{{ route('home') }}" class="px-6 py-3 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold text-xs uppercase tracking-wider transition-all">
                Return Home
            </a>
        </div>
    </div>
</div>
@endsection

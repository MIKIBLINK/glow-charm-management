@extends('layouts.admin')

@section('header_title', 'Clinic Business Settings')

@section('content')
<div class="max-w-4xl bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-sm space-y-6">
    <div class="pb-4 border-b border-gray-100">
        <h2 class="text-xl font-serif font-bold text-[#27213A]">Clinic Configuration & Policies</h2>
        <p class="text-xs text-[#777184]">Configure clinic contact information, operational hours, booking parameters, and banking details.</p>
    </div>

    <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6 text-xs">
        @csrf
        @method('PUT')

        <!-- General Info -->
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Maximum POS discount (%)</label>
            <input type="number" name="pos_max_discount_percent" min="0" max="100" step="0.01" value="{{ old('pos_max_discount_percent', $settings['pos_max_discount_percent'] ?? 0) }}" required class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm">
            <p class="mt-1 text-xs text-gray-500">Shared cap for line and order discounts. Set to 0 to disable discounts.</p>
        </div>
        <div>
            <h3 class="font-bold text-gray-800 uppercase tracking-wider text-[11px] mb-3">1. Business Profile</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold uppercase text-gray-600 mb-1">Clinic Name</label>
                    <input type="text" name="clinic_name" value="{{ $settings['clinic_name'] ?? 'Glow & Charm Beauty Clinic' }}" required
                           class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
                </div>

                <div>
                    <label class="block font-semibold uppercase text-gray-600 mb-1">Clinic Phone</label>
                    <input type="text" name="clinic_phone" value="{{ $settings['clinic_phone'] ?? '' }}"
                           class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
                </div>

                <div>
                    <label class="block font-semibold uppercase text-gray-600 mb-1">Public Email</label>
                    <input type="email" name="clinic_email" value="{{ $settings['clinic_email'] ?? '' }}"
                           class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
                </div>

                <div>
                    <label class="block font-semibold uppercase text-gray-600 mb-1">Physical Address</label>
                    <input type="text" name="clinic_address" value="{{ $settings['clinic_address'] ?? '' }}"
                           class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
                </div>
            </div>
        </div>

        <!-- Hours & Rules -->
        <div class="pt-4 border-t border-gray-100">
            <h3 class="font-bold text-gray-800 uppercase tracking-wider text-[11px] mb-3">2. Hours & Booking Rules</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-4">
                <div>
                    <label class="block font-semibold uppercase text-gray-600 mb-1">Opening Time</label>
                    <input type="time" name="opening_time" value="{{ $settings['opening_time'] ?? '09:00' }}" required
                           class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
                </div>

                <div>
                    <label class="block font-semibold uppercase text-gray-600 mb-1">Closing Time</label>
                    <input type="time" name="closing_time" value="{{ $settings['closing_time'] ?? '18:00' }}" required
                           class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
                </div>

                <div>
                    <label class="block font-semibold uppercase text-gray-600 mb-1">Min Lead Time (Hrs)</label>
                    <input type="number" name="min_lead_time_hours" value="{{ $settings['min_lead_time_hours'] ?? 2 }}" min="1" max="48" required
                           class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
                </div>

                <div>
                    <label class="block font-semibold uppercase text-gray-600 mb-1">Cancellation Cutoff (Hrs)</label>
                    <input type="number" name="cancellation_cutoff_hours" value="{{ $settings['cancellation_cutoff_hours'] ?? 12 }}" min="1" max="72" required
                           class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
                </div>
                <div>
                    <label class="block font-semibold uppercase text-gray-600 mb-1">Booking Horizon (Days)</label>
                    <input type="number" name="max_booking_ahead_days" value="{{ $settings['max_booking_ahead_days'] ?? 60 }}" min="1" max="365" required
                           class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
                </div>
            </div>
            <div class="mt-4 max-w-xs">
                <label class="block font-semibold uppercase text-gray-600 mb-1">Delivery Fee</label>
                <input type="number" name="delivery_fee" value="{{ $settings['delivery_fee'] ?? '0.00' }}" min="0" step="0.01" required
                       class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
            </div>
        </div>

        <!-- Bank Transfer Details -->
        <div class="pt-4 border-t border-gray-100">
            <h3 class="font-bold text-gray-800 uppercase tracking-wider text-[11px] mb-3">3. Bank Transfer Details (Manual Orders)</h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block font-semibold uppercase text-gray-600 mb-1">Bank Name</label>
                    <input type="text" name="bank_name" value="{{ $settings['bank_name'] ?? '' }}"
                           class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
                </div>

                <div>
                    <label class="block font-semibold uppercase text-gray-600 mb-1">Account Name</label>
                    <input type="text" name="bank_account_name" value="{{ $settings['bank_account_name'] ?? '' }}"
                           class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
                </div>

                <div>
                    <label class="block font-semibold uppercase text-gray-600 mb-1">Account Number</label>
                    <input type="text" name="bank_account_number" value="{{ $settings['bank_account_number'] ?? '' }}"
                           class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
                </div>

                <div class="col-span-full">
                    <label class="block font-semibold uppercase text-gray-600 mb-1">Transfer Instructions for Clients</label>
                    <textarea name="bank_instructions" rows="2"
                              class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">{{ $settings['bank_instructions'] ?? '' }}</textarea>
                </div>
            </div>
        </div>

        <div class="pt-4 border-t border-gray-100 flex justify-end">
            <button type="submit" class="px-6 py-2.5 bg-[#6D28D9] hover:bg-[#4C1D95] text-white text-xs font-semibold uppercase tracking-wider rounded-xl shadow-sm transition-all">
                Save All Clinic Settings
            </button>
        </div>
    </form>
</div>
@endsection

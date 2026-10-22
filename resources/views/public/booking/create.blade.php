@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Header -->
    <div class="text-center mb-10">
        <span class="text-xs font-bold uppercase tracking-widest text-[#6D28D9]">Appointments & Consultations</span>
        <h1 class="text-3xl sm:text-4xl font-serif font-bold text-[#27213A] mt-2">Book a service</h1>
        <p class="text-sm text-[#777184] mt-2">Choose your preferred therapy, practitioner, and an available time slot.</p>
    </div>

    @guest
        <div class="mb-8 p-4 rounded-2xl bg-purple-50 border border-purple-200 text-purple-900 text-xs sm:text-sm flex flex-col sm:flex-row justify-between items-center gap-3">
            <div class="flex items-center space-x-2">
                <span>✨</span>
                <span>You will need to sign in or create an account to finalize your appointment reservation.</span>
            </div>
            <a href="{{ route('login') }}" class="px-4 py-2 bg-[#6D28D9] text-white font-semibold rounded-xl text-xs hover:bg-[#4C1D95] transition-all">
                Sign In Now
            </a>
        </div>
    @endguest

    <div class="bg-white rounded-3xl border border-gray-100 p-6 sm:p-10 shadow-sm">
        <form action="{{ route('booking.store') }}" method="POST" id="bookingForm" class="space-y-8">
            @csrf

            <!-- Step 1: Select Service -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-2">1. Select Service / Treatment</label>
                <select name="service_id" id="serviceSelect" required onchange="onServiceChanged()"
                        class="w-full px-4 py-3 rounded-2xl border border-gray-200 text-sm focus:ring-[#6D28D9] focus:border-[#6D28D9]">
                    <option value="">-- Choose a service --</option>
                    @foreach($services as $svc)
                        <option value="{{ $svc->id }}"
                                data-duration="{{ $svc->duration_minutes }}"
                                data-price="{{ $svc->price }}"
                                {{ ($selectedService && $selectedService->id == $svc->id) ? 'selected' : '' }}>
                            {{ $svc->name }} ({{ $svc->duration_minutes }} mins) — ${{ number_format($svc->price, 2) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Step 2: Select Practitioner -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-2">2. Select Practitioner</label>
                <select name="staff_id" id="staffSelect" required onchange="fetchTimeSlots()"
                        class="w-full px-4 py-3 rounded-2xl border border-gray-200 text-sm focus:ring-[#6D28D9] focus:border-[#6D28D9]">
                    <option value="">-- Choose a Practitioner --</option>
                    @foreach($staffMembers as $staff)
                        <option value="{{ $staff->id }}">{{ $staff->name }} — {{ $staff->title }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Step 3: Select Date -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-2">3. Select Date</label>
                <input type="date" name="date" id="dateInput" required min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}" onchange="fetchTimeSlots()"
                       class="w-full px-4 py-3 rounded-2xl border border-gray-200 text-sm focus:ring-[#6D28D9] focus:border-[#6D28D9]">
            </div>

            <!-- Step 4: Available Time Slots -->
            <div>
                <div class="flex justify-between items-center mb-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-700">4. Select Available Time</label>
                    <span id="slotsLoading" class="text-xs text-purple-600 hidden animate-pulse font-medium">Checking live schedule...</span>
                </div>

                <div id="slotsContainer" class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-3 pt-1">
                    <!-- Populated via JavaScript -->
                    <p class="col-span-full text-xs text-gray-400 py-4 text-center">Please select a service, practitioner, and date to view open time slots.</p>
                </div>
                <input type="hidden" name="time" id="selectedTime" required>
            </div>

            <!-- Step 5: Optional Customer Notes -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-2">5. Special Notes / Skin Concerns (Optional)</label>
                <textarea name="customer_notes" rows="3" placeholder="Tell us about specific skin conditions, allergies, or questions you have..."
                          class="w-full px-4 py-3 rounded-2xl border border-gray-200 text-sm focus:ring-[#6D28D9] focus:border-[#6D28D9]"></textarea>
            </div>

            <!-- Summary & Submit -->
            <div class="pt-6 border-t border-gray-100 flex flex-col sm:flex-row justify-between items-center gap-4">
                <div class="text-xs text-gray-500">
                    <span>Selected Fee: </span>
                    <span id="summaryFee" class="text-base font-bold text-[#6D28D9] font-serif">$0.00</span>
                    <span class="ml-2">Duration: </span>
                    <span id="summaryDuration" class="font-bold text-gray-700">-- mins</span>
                </div>

                <button type="submit" id="submitBtn" disabled
                        class="w-full sm:w-auto px-8 py-3.5 bg-[#6D28D9] hover:bg-[#4C1D95] disabled:bg-gray-300 disabled:cursor-not-allowed text-white font-semibold text-sm rounded-2xl shadow-lg shadow-purple-600/20 transition-all">
                    Confirm & Submit Booking
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function onServiceChanged() {
        const select = document.getElementById('serviceSelect');
        const opt = select.options[select.selectedIndex];
        if (opt && opt.value) {
            document.getElementById('summaryFee').textContent = '$' + parseFloat(opt.dataset.price).toFixed(2);
            document.getElementById('summaryDuration').textContent = opt.dataset.duration + ' mins';
        } else {
            document.getElementById('summaryFee').textContent = '$0.00';
            document.getElementById('summaryDuration').textContent = '-- mins';
        }
        fetchTimeSlots();
    }

    async function fetchTimeSlots() {
        const serviceId = document.getElementById('serviceSelect').value;
        const staffId = document.getElementById('staffSelect').value;
        const date = document.getElementById('dateInput').value;
        const container = document.getElementById('slotsContainer');
        const loading = document.getElementById('slotsLoading');
        const submitBtn = document.getElementById('submitBtn');

        document.getElementById('selectedTime').value = '';
        submitBtn.disabled = true;

        if (!serviceId || !date) {
            container.innerHTML = '<p class="col-span-full text-xs text-gray-400 py-4 text-center">Select service and date to load slots.</p>';
            return;
        }

        loading.classList.remove('hidden');

        try {
            const url = `{{ route('booking.slots') }}?service_id=${serviceId}&staff_id=${staffId}&date=${date}`;
            const res = await fetch(url);
            const data = await res.json();

            loading.classList.add('hidden');

            if (!data.slots || data.slots.length === 0) {
                container.innerHTML = '<p class="col-span-full text-xs text-rose-500 py-4 text-center font-medium">No available slots on this date. Please choose another date or practitioner.</p>';
                return;
            }

            container.innerHTML = '';
            data.slots.forEach(slot => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'slot-btn py-2.5 px-3 rounded-xl border border-gray-200 text-xs font-semibold text-gray-700 hover:border-[#6D28D9] hover:bg-purple-50 transition-all text-center';
                btn.textContent = slot.formatted_time;
                btn.onclick = () => selectSlot(slot.time, btn);
                container.appendChild(btn);
            });
        } catch (e) {
            loading.classList.add('hidden');
            container.innerHTML = '<p class="col-span-full text-xs text-rose-500 py-4 text-center">Unable to load time slots. Please try again.</p>';
        }
    }

    function selectSlot(timeStr, btnElement) {
        document.querySelectorAll('.slot-btn').forEach(b => {
            b.classList.remove('bg-[#6D28D9]', 'text-white', 'border-[#6D28D9]');
            b.classList.add('text-gray-700', 'border-gray-200');
        });

        btnElement.classList.remove('text-gray-700', 'border-gray-200');
        btnElement.classList.add('bg-[#6D28D9]', 'text-white', 'border-[#6D28D9]');

        document.getElementById('selectedTime').value = timeStr;
        document.getElementById('submitBtn').disabled = false;
    }

    // Auto-trigger on page load if service pre-selected
    document.addEventListener('DOMContentLoaded', () => {
        if (document.getElementById('serviceSelect').value) {
            onServiceChanged();
        }
    });
</script>
@endpush
@endsection

@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <h1 class="text-3xl font-serif font-bold text-[#27213A]">Complete Your Order</h1>
        <p class="text-xs text-[#777184] mt-1">Select your preferred fulfillment method and payment options.</p>
    </div>

    <form action="{{ route('checkout.process') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        @csrf

        <!-- Checkout Form Details -->
        <div class="lg:col-span-7 space-y-6">
            <!-- 1. Fulfillment -->
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-sm space-y-4">
                <h3 class="font-serif font-bold text-base text-[#27213A]">1. Fulfillment Option</h3>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <label class="relative flex items-center p-4 border rounded-2xl cursor-pointer border-purple-200 bg-purple-50/50 has-[:checked]:border-[#6D28D9] has-[:checked]:bg-purple-50">
                        <input type="radio" name="fulfillment_type" value="pickup" checked onchange="toggleShipping(false)"
                               class="text-[#6D28D9] focus:ring-[#6D28D9]">
                        <div class="ml-3">
                            <span class="block text-xs font-bold text-[#27213A]">Clinic Pickup (Free)</span>
                            <span class="block text-[11px] text-gray-500">{{ $clinicSettings['clinic_address'] ?? 'Pickup details will be provided when your order is ready.' }}</span>
                        </div>
                    </label>

                    <label class="relative flex items-center p-4 border rounded-2xl cursor-pointer border-gray-200 hover:border-purple-200 has-[:checked]:border-[#6D28D9] has-[:checked]:bg-purple-50">
                        <input type="radio" name="fulfillment_type" value="delivery" onchange="toggleShipping(true)"
                               class="text-[#6D28D9] focus:ring-[#6D28D9]">
                        <div class="ml-3">
                            <span class="block text-xs font-bold text-[#27213A]">Delivery (${{ number_format($deliveryCalculation['delivery_fee'], 2) }})</span>
                            <span class="block text-[11px] text-gray-500">Delivery details and address are required at checkout.</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- 2. Recipient Information -->
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-sm space-y-4">
                <h3 class="font-serif font-bold text-base text-[#27213A]">2. Recipient Contact</h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Recipient Name</label>
                        <input type="text" name="shipping_name" value="{{ old('shipping_name', $user->name) }}" required
                               class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-[#6D28D9] focus:border-[#6D28D9]">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Phone Number</label>
                        <input type="tel" name="shipping_phone" value="{{ old('shipping_phone', $user->phone) }}" required
                               class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-[#6D28D9] focus:border-[#6D28D9]">
                    </div>

                    <div id="addressField" class="col-span-full hidden">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Delivery Address</label>
                        <textarea name="shipping_address" rows="2" placeholder="Street number, house, Sangkat, Khan..."
                                  class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-[#6D28D9] focus:border-[#6D28D9]"></textarea>
                    </div>
                </div>
            </div>

            <!-- 3. Payment Method -->
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-sm space-y-4">
                <h3 class="font-serif font-bold text-base text-[#27213A]">3. Payment Method</h3>

                <div class="space-y-3">
                    <label class="flex items-center p-4 border rounded-2xl cursor-pointer border-purple-200 bg-purple-50/50 has-[:checked]:border-[#6D28D9] has-[:checked]:bg-purple-50">
                        <input type="radio" name="payment_method" value="cash" checked onchange="toggleBankTransfer(false)"
                               class="text-[#6D28D9] focus:ring-[#6D28D9]">
                        <div class="ml-3">
                            <span class="block text-xs font-bold text-[#27213A]">Cash at Clinic / Cash on Delivery</span>
                            <span class="block text-[11px] text-gray-500">Pay upon collecting your order</span>
                        </div>
                    </label>

                    @if($bankTransferEnabled)
                    <label class="flex items-center p-4 border rounded-2xl cursor-pointer border-gray-200 hover:border-purple-200 has-[:checked]:border-[#6D28D9] has-[:checked]:bg-purple-50">
                        <input type="radio" name="payment_method" value="bank_transfer" onchange="toggleBankTransfer(true)"
                               class="text-[#6D28D9] focus:ring-[#6D28D9]">
                        <div class="ml-3">
                            <span class="block text-xs font-bold text-[#27213A]">Bank Transfer</span>
                            <span class="block text-[11px] text-gray-500">Transfer directly and upload payment slip</span>
                        </div>
                    </label>
                    @else
                    <p class="rounded-xl bg-purple-50 p-3 text-xs text-[#4C1D95]">Bank transfer will be available after clinic payment details are configured.</p>
                    @endif
                </div>

                <!-- Bank Transfer Details box -->
                <div id="bankDetailsBox" class="hidden p-5 rounded-2xl bg-[#FAF9FC] border border-purple-100 space-y-4">
                    <div class="text-xs space-y-1 text-gray-700">
                        <p><strong>Bank:</strong> {{ $clinicSettings['bank_name'] }}</p>
                        <p><strong>Account Name:</strong> {{ $clinicSettings['bank_account_name'] }}</p>
                        <p><strong>Account Number:</strong> <code class="bg-white px-2 py-0.5 rounded border border-gray-200 font-bold text-[#6D28D9]">{{ $clinicSettings['bank_account_number'] }}</code></p>
                        @if(!empty($clinicSettings['bank_instructions']))<p>{{ $clinicSettings['bank_instructions'] }}</p>@endif
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-gray-200">
                        <div>
                            <label class="block text-[11px] font-semibold uppercase text-gray-600 mb-1">Transaction Ref #</label>
                            <input type="text" name="payment_reference" placeholder="e.g. ABA-19283921"
                                   class="w-full px-3 py-2 border border-gray-200 rounded-xl text-xs focus:ring-[#6D28D9] focus:border-[#6D28D9]">
                        </div>

                        <div>
                            <label class="block text-[11px] font-semibold uppercase text-gray-600 mb-1">Attach Transfer Slip</label>
                            <input type="file" name="payment_proof" accept="image/*,application/pdf"
                                   class="w-full text-xs text-gray-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-purple-100 file:text-[#6D28D9]">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Authoritative Summary (Right Column) -->
        <div class="lg:col-span-5">
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-sm space-y-5 sticky top-28">
                <h3 class="font-serif font-bold text-base text-[#27213A] pb-3 border-b border-gray-100">Review Items</h3>

                <div class="space-y-3 max-h-64 overflow-y-auto divide-y divide-gray-50 pr-1 text-xs">
                    @foreach($calculation['items'] as $item)
                        <div class="pt-2 flex justify-between items-center">
                            <div>
                                <span class="font-bold text-[#27213A]">{{ $item['product']->name }}</span>
                                <span class="text-gray-400 block text-[11px]">Qty: {{ $item['quantity'] }} × ${{ number_format($item['unit_price'], 2) }}</span>
                            </div>
                            <span class="font-serif font-bold text-gray-700">${{ number_format($item['subtotal'], 2) }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="pt-4 border-t border-gray-100 space-y-2.5 text-xs text-gray-600">
                    <div class="flex justify-between">
                        <span>Items Subtotal:</span>
                        <span class="font-semibold text-gray-800">${{ number_format($calculation['subtotal'], 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Fulfillment:</span>
                        <span id="deliverySummaryText" class="font-semibold text-emerald-600">FREE (Pickup)</span>
                    </div>
                </div>

                <div class="pt-3 border-t border-gray-100 flex justify-between items-baseline">
                    <span class="font-bold text-sm text-[#27213A]">Grand Total:</span>
                    <span id="grandTotal" class="text-2xl font-serif font-bold text-[#6D28D9]">
                        ${{ number_format($calculation['subtotal'], 2) }}
                    </span>
                </div>

                <div class="pt-3">
                    <button type="submit" class="w-full py-3.5 bg-[#6D28D9] hover:bg-[#4C1D95] text-white font-semibold text-xs uppercase tracking-wider rounded-2xl shadow-lg shadow-purple-600/20 transition-all">
                        Confirm & Place Order
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
    const subtotal = {{ $calculation['subtotal'] }};
    const deliveryFee = {{ $deliveryCalculation['delivery_fee'] }};

    function toggleShipping(isDelivery) {
        const address = document.getElementById('addressField');
        const deliveryText = document.getElementById('deliverySummaryText');
        const grandTotal = document.getElementById('grandTotal');

        if (isDelivery) {
            address.classList.remove('hidden');
            deliveryText.textContent = '$' + deliveryFee.toFixed(2);
            deliveryText.classList.remove('text-emerald-600');
            grandTotal.textContent = '$' + (subtotal + deliveryFee).toFixed(2);
        } else {
            address.classList.add('hidden');
            deliveryText.textContent = 'FREE (Pickup)';
            deliveryText.classList.add('text-emerald-600');
            grandTotal.textContent = '$' + subtotal.toFixed(2);
        }
    }

    function toggleBankTransfer(isBank) {
        const box = document.getElementById('bankDetailsBox');
        if (isBank) {
            box.classList.remove('hidden');
        } else {
            box.classList.add('hidden');
        }
    }
</script>
@endpush
@endsection

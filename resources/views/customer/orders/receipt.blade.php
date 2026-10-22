<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Receipt #{{ $order->order_number }} — Glow & Charm Beauty Clinic</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none; }
            body { padding: 0; background: white; }
        }
    </style>
</head>
<body class="bg-gray-50 text-[#27213A] p-6 sm:p-12 text-xs">

    <div class="max-w-2xl mx-auto bg-white p-8 rounded-2xl border border-gray-200 shadow-sm space-y-6">
        <!-- Print Action -->
        <div class="flex justify-between items-center no-print pb-4 border-b border-gray-100">
            <span class="text-xs text-gray-500">Official Clinic Receipt</span>
            <button onclick="window.print()" class="px-4 py-2 bg-[#6D28D9] text-white rounded-lg text-xs font-semibold">
                Print / Save PDF
            </button>
        </div>

        <!-- Header -->
        <div class="flex justify-between items-start">
            <div>
                <h1 class="font-serif text-2xl font-bold text-[#27213A]">Glow & Charm</h1>
                <p class="text-[11px] text-gray-500">Aesthetic & Skincare Clinic</p>
                @if(!empty($clinicSettings['clinic_address']))<p class="text-[11px] text-gray-500 mt-1">{{ $clinicSettings['clinic_address'] }}</p>@endif
                @if(!empty($clinicSettings['clinic_phone']))<p class="text-[11px] text-gray-500">Phone: {{ $clinicSettings['clinic_phone'] }}</p>@endif
            </div>
            <div class="text-right">
                <span class="font-mono text-sm font-bold text-[#6D28D9]">RECEIPT</span>
                <p class="text-[11px] text-gray-600 font-mono mt-0.5">#{{ $order->order_number }}</p>
                <p class="text-[11px] text-gray-400">{{ $order->created_at->format('M d, Y h:i A') }}</p>
            </div>
        </div>

        <!-- Customer info -->
        <div class="border-t border-b border-gray-100 py-3 grid grid-cols-2 gap-4">
            <div>
                <span class="text-[10px] uppercase font-bold text-gray-400">Billed To:</span>
                <p class="font-bold text-gray-800">{{ $order->customer->name }}</p>
                <p class="text-gray-500">{{ $order->customer->email }}</p>
                <p class="text-gray-500">{{ $order->shipping_phone }}</p>
            </div>
            <div class="text-right">
                <span class="text-[10px] uppercase font-bold text-gray-400">Fulfillment:</span>
                <p class="font-bold text-gray-800">{{ ucfirst($order->fulfillment_type) }}</p>
                <p class="text-gray-500">Payment: {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</p>
                <p class="font-semibold text-emerald-600 uppercase text-[10px]">Status: {{ $order->payment_status }}</p>
            </div>
        </div>

        <!-- Line items -->
        <table class="w-full text-left">
            <thead class="border-b border-gray-200 text-gray-400 uppercase text-[10px]">
                <tr>
                    <th class="py-2">Item Description</th>
                    <th class="py-2 text-center">Qty</th>
                    <th class="py-2 text-right">Unit Price</th>
                    <th class="py-2 text-right">Amount</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($order->items as $item)
                    <tr>
                        <td class="py-2.5 font-medium">{{ $item->product_name }}</td>
                        <td class="py-2.5 text-center">{{ $item->quantity }}</td>
                        <td class="py-2.5 text-right font-mono">${{ number_format($item->unit_price, 2) }}</td>
                        <td class="py-2.5 text-right font-mono font-bold">${{ number_format($item->subtotal, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Totals -->
        <div class="border-t border-gray-200 pt-3 space-y-1.5 text-right text-xs">
            <div class="flex justify-between text-gray-600">
                <span>Subtotal:</span>
                <span class="font-mono">${{ number_format($order->subtotal, 2) }}</span>
            </div>
            <div class="flex justify-between text-gray-600">
                <span>Fulfillment Fee:</span>
                <span class="font-mono">${{ number_format($order->delivery_fee, 2) }}</span>
            </div>
            <div class="flex justify-between font-bold text-sm text-[#27213A] pt-2 border-t border-gray-100">
                <span>Total Amount Paid:</span>
                <span class="font-mono text-[#6D28D9]">${{ number_format($order->total, 2) }}</span>
            </div>
        </div>

        <div class="text-center pt-6 text-[10px] text-gray-400 border-t border-gray-100">
            Thank you for trusting Glow & Charm Beauty Clinic. Please retain this receipt for your records.
        </div>
    </div>

</body>
</html>

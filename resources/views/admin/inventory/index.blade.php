@extends('layouts.admin')

@section('header_title', 'Inventory & Stock Management')

@section('content')
<div class="space-y-8 max-w-7xl">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Stock Adjustment Form (Left Col) -->
        <div class="lg:col-span-5 bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-sm space-y-4 h-fit">
            <h3 class="font-serif font-bold text-base text-[#27213A]">Adjust Product Stock</h3>
            <p class="text-xs text-[#777184]">Record supplier deliveries, physical count corrections, or damaged stock.</p>

            <form action="{{ route('admin.inventory.adjust') }}" method="POST" class="space-y-4 text-xs">
                @csrf

                <div>
                    <label class="block font-semibold uppercase text-gray-700 tracking-wider mb-1">Select Product</label>
                    <select name="product_id" required class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
                        <option value="">-- Choose Product --</option>
                        @foreach($products as $prod)
                            <option value="{{ $prod->id }}">
                                {{ $prod->name }} (Current: {{ $prod->stock_quantity }} | SKU: {{ $prod->sku }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold uppercase text-gray-700 tracking-wider mb-1">Quantity Change</label>
                        <input type="number" name="quantity_change" required placeholder="e.g. +20 or -5"
                               class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
                        <span class="text-[10px] text-gray-400 block mt-0.5">Use positive (+) or negative (-)</span>
                    </div>

                    <div>
                        <label class="block font-semibold uppercase text-gray-700 tracking-wider mb-1">Movement Type</label>
                        <select name="type" required class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
                            <option value="received">Stock Received (+)</option>
                            <option value="adjustment">Count Adjustment</option>
                            <option value="damaged">Damaged / Expired (-)</option>
                            <option value="correction">Audit Correction</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-semibold uppercase text-gray-700 tracking-wider mb-1">Reason / Reference Notes</label>
                    <input type="text" name="notes" required placeholder="e.g. Supplier Invoice #INV-2910, Damaged seal"
                           class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-2.5 bg-[#6D28D9] hover:bg-[#4C1D95] text-white font-semibold uppercase tracking-wider rounded-xl shadow-sm transition-all text-xs">
                        Record Inventory Movement
                    </button>
                </div>
            </form>
        </div>

        <!-- Low Stock Alerts Box (Right Col) -->
        <div class="lg:col-span-7 bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-sm space-y-4">
            <h3 class="font-serif font-bold text-base text-[#27213A]">Low-Stock Alerts</h3>
            <div class="divide-y divide-gray-50 text-xs">
                @forelse($lowStockProducts as $low)
                    <div class="py-3 flex justify-between items-center">
                        <div>
                            <span class="font-bold text-gray-800 block">{{ $low->name }}</span>
                            <span class="text-[11px] text-gray-400 font-mono">{{ $low->sku }} • Threshold: {{ $low->low_stock_threshold }}</span>
                        </div>
                        <div class="text-right">
                            <span class="px-2.5 py-1 rounded-full text-xs font-mono font-bold bg-rose-100 text-rose-800">
                                {{ $low->stock_quantity }} units left
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="py-6 text-center text-gray-400">All product inventories are currently above minimum safety thresholds.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Inventory Movement Audit History -->
    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
            <h3 class="font-serif font-bold text-base text-[#27213A]">Inventory Movement Audit Ledger</h3>
            <span class="text-xs text-gray-400">Authoritative stock transaction logs</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#FAF9FC] border-b border-gray-100 text-gray-500 uppercase font-semibold">
                    <tr>
                        <th class="py-4 px-6">Timestamp</th>
                        <th class="py-4 px-6">Product</th>
                        <th class="py-4 px-6">Change</th>
                        <th class="py-4 px-6">Stock (Prev &rarr; New)</th>
                        <th class="py-4 px-6">Type</th>
                        <th class="py-4 px-6">Recorded By</th>
                        <th class="py-4 px-6">Notes / Order</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($movements as $m)
                        <tr class="hover:bg-purple-50/20 transition-colors">
                            <td class="py-4 px-6 text-gray-500 font-mono">{{ $m->created_at->format('M d, H:i') }}</td>
                            <td class="py-4 px-6 font-bold text-[#27213A]">{{ $m->product?->name ?? '—' }}</td>
                            <td class="py-4 px-6 font-mono font-bold {{ $m->quantity_change > 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ $m->quantity_change > 0 ? '+' . $m->quantity_change : $m->quantity_change }}
                            </td>
                            <td class="py-4 px-6 font-mono text-gray-700">
                                {{ $m->previous_quantity }} &rarr; <strong>{{ $m->new_quantity }}</strong>
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase
                                    {{ in_array($m->type, ['received', 'initial']) ? 'bg-emerald-100 text-emerald-800' : (in_array($m->type, ['sold']) ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-700') }}">
                                    {{ $m->type }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-gray-600">{{ $m->user?->name ?? 'System' }}</td>
                            <td class="py-4 px-6 text-gray-500 italic">{{ $m->notes ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-gray-400">No inventory movements recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-6 border-t border-gray-100">
            {{ $movements->links() }}
        </div>
    </div>
</div>
@endsection

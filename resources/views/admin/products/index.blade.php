@extends('layouts.admin')

@section('header_title', 'Products & Skincare Catalog')

@section('content')
<div class="space-y-6 max-w-7xl">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-xl font-serif font-bold text-[#27213A]">Skincare Products</h2>
            <p class="text-xs text-[#777184]">Manage product inventory, pricing, cost tracking, and stock thresholds.</p>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('admin.inventory.index') }}" class="px-4 py-2.5 bg-purple-50 text-[#6D28D9] hover:bg-purple-100 rounded-xl text-xs font-semibold uppercase tracking-wider transition-all">
                Stock Movements & Adjustment
            </a>
            <a href="{{ route('admin.products.create') }}" class="px-5 py-2.5 bg-[#6D28D9] hover:bg-[#4C1D95] text-white rounded-xl text-xs font-semibold uppercase tracking-wider shadow-sm transition-all flex items-center gap-2">
                <span>+ Add Product</span>
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white p-5 rounded-3xl border border-gray-100 shadow-sm">
        <form action="{{ route('admin.products.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center text-xs">
            <div class="md:col-span-5">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by SKU, product name..."
                       class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
            </div>

            <div class="md:col-span-3">
                <select name="category_id" class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-3">
                <select name="stock_status" class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
                    <option value="">All Stock Levels</option>
                    <option value="low" {{ request('stock_status') == 'low' ? 'selected' : '' }}>Low Stock Alerts</option>
                    <option value="out" {{ request('stock_status') == 'out' ? 'selected' : '' }}>Out of Stock</option>
                </select>
            </div>

            <div class="md:col-span-1">
                <button type="submit" class="w-full py-2.5 bg-[#27213A] text-white rounded-xl font-semibold uppercase text-[10px] tracking-wider hover:bg-black transition-colors">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#FAF9FC] border-b border-gray-100 text-gray-500 uppercase font-semibold">
                    <tr>
                        <th class="py-4 px-6">Product</th>
                        <th class="py-4 px-6">SKU</th>
                        <th class="py-4 px-6">Category</th>
                        <th class="py-4 px-6">Price</th>
                        <th class="py-4 px-6">Cost</th>
                        <th class="py-4 px-6">Current Stock</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($products as $prod)
                        <tr class="hover:bg-purple-50/20 transition-colors">
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 rounded-xl bg-purple-50 overflow-hidden flex-shrink-0 flex items-center justify-center">
                                        @if($prod->image_path)
                                            <img src="{{ asset('storage/' . $prod->image_path) }}" alt="{{ $prod->name }}" class="w-full h-full object-cover">
                                        @else
                                            <span class="font-serif font-bold text-[#6D28D9]">{{ substr($prod->name, 0, 1) }}</span>
                                        @endif
                                    </div>
                                    <span class="font-bold text-[#27213A] block text-sm">{{ $prod->name }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-6 font-mono text-gray-600 font-bold">{{ $prod->sku }}</td>
                            <td class="py-4 px-6 text-gray-600">{{ $prod->category?->name ?? '—' }}</td>
                            <td class="py-4 px-6 font-serif font-bold text-[#27213A]">${{ number_format($prod->price, 2) }}</td>
                            <td class="py-4 px-6 text-gray-500 font-mono">${{ number_format($prod->cost_price ?: 0, 2) }}</td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold font-mono {{ $prod->stock_quantity <= $prod->low_stock_threshold ? 'bg-rose-100 text-rose-800' : 'bg-emerald-100 text-emerald-800' }}">
                                    {{ $prod->stock_quantity }} units
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $prod->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-500' }}">
                                    {{ $prod->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right space-x-2">
                                <a href="{{ route('admin.products.edit', $prod->id) }}" class="text-[#6D28D9] hover:underline font-semibold text-xs">
                                    Edit
                                </a>
                                <form action="{{ route('admin.products.toggleStatus', $prod->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-xs {{ $prod->is_active ? 'text-gray-400 hover:text-gray-600' : 'text-emerald-600 hover:text-emerald-800' }} font-semibold ml-2">
                                        {{ $prod->is_active ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-gray-400">No products found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $products->links() }}
    </div>
</div>
@endsection

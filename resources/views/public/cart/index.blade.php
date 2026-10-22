@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <h1 class="text-3xl font-serif font-bold text-[#27213A]">Your Shopping Cart</h1>
        <p class="text-xs text-[#777184] mt-1">Review your selected skincare items before completing checkout.</p>
    </div>

    @if(empty($calculation['items']))
        <div class="bg-white rounded-3xl border border-gray-100 p-12 text-center shadow-sm">
            <div class="w-16 h-16 rounded-full bg-purple-50 text-[#6D28D9] flex items-center justify-center mx-auto mb-4 text-2xl">
                🛒
            </div>
            <h3 class="font-serif text-lg font-bold text-[#27213A]">Your Cart is Currently Empty</h3>
            <p class="text-xs text-[#777184] mt-1 max-w-sm mx-auto">Review your selected products and quantities before checkout.</p>
            <div class="mt-6">
                <a href="{{ route('products.index') }}" class="inline-flex items-center px-6 py-3 rounded-2xl bg-[#6D28D9] hover:bg-[#4C1D95] text-white text-xs font-semibold uppercase tracking-wider shadow-sm transition-all">
                    Browse Skincare Products
                </a>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Items Table -->
            <div class="lg:col-span-8 bg-white rounded-3xl border border-gray-100 p-6 shadow-sm">
                <div class="divide-y divide-gray-100">
                    @foreach($calculation['items'] as $item)
                        <div class="py-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                            <div class="flex items-center space-x-4">
                                <div class="w-16 h-16 rounded-2xl bg-purple-50 flex-shrink-0 flex items-center justify-center overflow-hidden">
                                    @if($item['product']->image_path)
                                        <img src="{{ asset('storage/' . $item['product']->image_path) }}" alt="{{ $item['product']->name }}" class="w-full h-full object-cover">
                                    @else
                                        <span class="font-serif font-bold text-[#6D28D9]">{{ substr($item['product']->name, 0, 1) }}</span>
                                    @endif
                                </div>
                                <div>
                                    <h4 class="font-serif font-bold text-sm text-[#27213A]">{{ $item['product']->name }}</h4>
                                    <span class="text-[11px] text-gray-400 font-mono">{{ $item['product']->sku }}</span>
                                    <div class="text-xs text-[#6D28D9] font-bold mt-0.5">${{ number_format($item['unit_price'], 2) }} each</div>
                                </div>
                            </div>

                            <div class="flex items-center space-x-4 w-full sm:w-auto justify-between sm:justify-end">
                                <!-- Update quantity -->
                                <form action="{{ route('cart.update') }}" method="POST" class="flex items-center space-x-2">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $item['product']->id }}">
                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ $item['product']->stock_quantity }}"
                                           class="w-16 px-2 py-1.5 border border-gray-200 rounded-lg text-xs text-center focus:ring-[#6D28D9] focus:border-[#6D28D9]">
                                    <button type="submit" class="text-[11px] text-[#6D28D9] font-semibold hover:underline">Update</button>
                                </form>

                                <span class="font-serif font-bold text-sm text-[#27213A] w-20 text-right">
                                    ${{ number_format($item['subtotal'], 2) }}
                                </span>

                                <!-- Remove button -->
                                <form action="{{ route('cart.remove') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $item['product']->id }}">
                                    <button type="submit" class="p-1.5 text-gray-400 hover:text-rose-600 transition-colors" title="Remove">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Order Summary Card -->
            <div class="lg:col-span-4 bg-white rounded-3xl border border-gray-100 p-6 shadow-sm space-y-5 h-fit">
                <h3 class="font-serif font-bold text-base text-[#27213A] pb-3 border-b border-gray-100">Order Summary</h3>

                <div class="space-y-3 text-xs text-gray-600">
                    <div class="flex justify-between">
                        <span>Items Subtotal:</span>
                        <span class="font-semibold text-gray-800">${{ number_format($calculation['subtotal'], 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Clinic Pickup:</span>
                        <span class="font-semibold text-emerald-600">FREE</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Estimated Delivery:</span>
                        <span class="text-gray-500">Calculated at checkout</span>
                    </div>
                </div>

                <div class="pt-3 border-t border-gray-100 flex justify-between items-baseline">
                    <span class="font-bold text-sm text-[#27213A]">Subtotal:</span>
                    <span class="text-2xl font-serif font-bold text-[#6D28D9]">${{ number_format($calculation['subtotal'], 2) }}</span>
                </div>

                <div class="pt-2 space-y-2">
                    <a href="{{ route('checkout.index') }}" class="w-full block py-3.5 text-center bg-[#6D28D9] hover:bg-[#4C1D95] text-white font-semibold text-xs uppercase tracking-wider rounded-2xl shadow-lg shadow-purple-600/20 transition-all">
                        Proceed to Checkout
                    </a>
                    <a href="{{ route('products.index') }}" class="w-full block py-2.5 text-center text-xs font-semibold text-gray-500 hover:text-[#6D28D9] transition-colors">
                        ← Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

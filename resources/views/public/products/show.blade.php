@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Breadcrumb -->
    <nav class="flex items-center space-x-2 text-xs text-gray-400 mb-8">
        <a href="{{ route('home') }}" class="hover:text-[#6D28D9]">Home</a>
        <span>/</span>
        <a href="{{ route('products.index') }}" class="hover:text-[#6D28D9]">Skincare Shop</a>
        <span>/</span>
        <span class="text-[#27213A] font-medium">{{ $product->name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
        <!-- Product Image -->
        <div class="lg:col-span-6">
            <div class="h-96 sm:h-[480px] bg-white rounded-3xl border border-gray-100 p-8 flex items-center justify-center relative shadow-sm overflow-hidden">
                @if($product->image_path)
                    <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="max-h-full max-w-full object-contain">
                @else
                    <div class="w-32 h-32 rounded-3xl bg-purple-100 text-[#6D28D9] flex items-center justify-center font-serif text-5xl font-bold">
                        {{ substr($product->name, 0, 1) }}
                    </div>
                @endif
                <span class="absolute top-6 left-6 bg-[#FAF9FC] border border-gray-200 text-gray-700 px-3 py-1 rounded-full text-xs font-mono">
                    SKU: {{ $product->sku }}
                </span>
            </div>
        </div>

        <!-- Product Actions & Info -->
        <div class="lg:col-span-6 space-y-6">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-[#6D28D9]">{{ $product->category?->name ?? 'Skincare' }}</span>
                <h1 class="text-3xl font-serif font-bold text-[#27213A] mt-2">{{ $product->name }}</h1>
                <div class="text-3xl font-bold text-[#6D28D9] mt-3 font-serif">
                    ${{ number_format($product->price, 2) }}
                </div>
            </div>

            <!-- Stock status -->
            <div class="flex items-center space-x-3 text-xs">
                @if($product->isInStock())
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                    <span class="text-emerald-700 font-semibold">In Stock</span>
                @else
                    <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                    <span class="text-rose-700 font-semibold">Currently Out of Stock</span>
                @endif
            </div>

            <p class="text-sm text-[#777184] leading-relaxed">
                {{ $product->description ?? 'Contact the clinic for more information about this product.' }}
            </p>

            @if($product->isInStock())
                <form action="{{ route('cart.add') }}" method="POST" class="pt-4 border-t border-gray-100 flex items-center space-x-4">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <div class="w-24">
                        <label class="block text-[11px] font-semibold uppercase text-gray-500 mb-1">Quantity</label>
                        <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock_quantity }}"
                               class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-[#6D28D9] focus:border-[#6D28D9]">
                    </div>

                    <div class="flex-grow pt-5">
                        <button type="submit" class="w-full py-3 px-6 bg-[#6D28D9] hover:bg-[#4C1D95] text-white font-semibold text-sm rounded-xl shadow-md shadow-purple-600/20 transition-all">
                            Add to Shopping Cart
                        </button>
                    </div>
                </form>
            @endif

            <!-- Product features list -->
            <div class="pt-6 border-t border-gray-100 space-y-2 text-xs text-gray-600">
                <div class="flex items-center space-x-2">
                    <span class="text-emerald-600 font-bold">✓</span>
                    <span>Product details are listed by the clinic.</span>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="text-emerald-600 font-bold">✓</span>
                    <span>Pickup and delivery options are shown at checkout.</span>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="text-emerald-600 font-bold">✓</span>
                    <span>Product information is provided by the clinic.</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

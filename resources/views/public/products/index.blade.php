@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Header -->
    <div class="mb-10 text-center max-w-2xl mx-auto">
        <span class="text-xs font-bold uppercase tracking-widest text-[#6D28D9]">Product catalog</span>
        <h1 class="text-4xl font-serif font-bold text-[#27213A] mt-2">Skincare Shop</h1>
        <p class="text-sm text-[#777184] mt-2">Browse the skincare products currently listed by the clinic.</p>
    </div>

    <!-- Filters & Search -->
    <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm mb-10">
        <form action="{{ route('products.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
            <div class="md:col-span-5">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search cleansers, serums, moisturisers..."
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-[#6D28D9] focus:border-[#6D28D9]">
            </div>

            <div class="md:col-span-4">
                <select name="category" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-[#6D28D9] focus:border-[#6D28D9]">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <select name="sort" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-[#6D28D9] focus:border-[#6D28D9]">
                    <option value="featured" {{ request('sort') == 'featured' ? 'selected' : '' }}>Featured</option>
                    <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                    <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Name</option>
                </select>
            </div>

            <div class="md:col-span-1">
                <button type="submit" class="w-full py-2.5 bg-[#6D28D9] hover:bg-[#4C1D95] text-white rounded-xl text-xs font-semibold uppercase tracking-wider transition-colors shadow-sm">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Products Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($products as $product)
            <div class="bg-white rounded-3xl border border-gray-100 p-5 shadow-sm hover:shadow-xl hover:border-purple-200 transition-all flex flex-col justify-between group">
                <div>
                    <div class="h-48 bg-purple-50 rounded-2xl relative overflow-hidden flex items-center justify-center mb-4">
                        @if($product->image_path)
                            <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="w-16 h-16 rounded-2xl bg-purple-100 text-[#6D28D9] flex items-center justify-center font-serif text-2xl font-bold">
                                {{ substr($product->name, 0, 1) }}
                            </div>
                        @endif

                        @if(!$product->isInStock())
                            <span class="absolute top-3 right-3 bg-rose-600 text-white text-[10px] font-bold px-2.5 py-1 rounded-full shadow-sm">
                                Out of Stock
                            </span>
                        @elseif($product->isLowStock())
                            <span class="absolute top-3 right-3 bg-amber-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow-sm">
                                Only {{ $product->stock_quantity }} Left
                            </span>
                        @endif
                    </div>

                    <span class="text-[10px] font-semibold uppercase tracking-wider text-purple-600">{{ $product->category?->name ?? 'Skincare' }}</span>
                    <h3 class="font-serif text-base font-bold text-[#27213A] mt-1 group-hover:text-[#6D28D9] transition-colors">
                        <a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
                    </h3>
                    <p class="text-xs text-[#777184] mt-1.5 line-clamp-2 leading-relaxed">{{ $product->description }}</p>
                </div>

                <div class="mt-5 pt-4 border-t border-gray-50 flex items-center justify-between">
                    <div>
                        <span class="text-xs text-gray-400 block -mb-0.5">Price</span>
                        <span class="text-base font-bold text-[#27213A] font-serif">${{ number_format($product->price, 2) }}</span>
                    </div>

                    @if($product->isInStock())
                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <button type="submit" class="px-4 py-2 bg-purple-50 hover:bg-[#6D28D9] text-[#6D28D9] hover:text-white rounded-xl text-xs font-semibold transition-all flex items-center space-x-1.5">
                                <span>Add to Cart</span>
                            </button>
                        </form>
                    @else
                        <span class="text-xs text-gray-400 font-medium">Sold Out</span>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-4 text-center py-16 bg-white rounded-3xl border border-gray-100">
                <p class="text-gray-500 text-sm">No products found matching your search.</p>
                <a href="{{ route('products.index') }}" class="mt-3 inline-block text-xs font-semibold text-[#6D28D9] hover:underline">Clear Filters</a>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-12">
        {{ $products->links() }}
    </div>
</div>
@endsection

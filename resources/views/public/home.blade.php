@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="relative overflow-hidden bg-gradient-to-b from-purple-100/60 via-purple-50/30 to-[#FAF9FC] py-20 lg:py-28">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center space-x-2 bg-white/80 backdrop-blur border border-purple-200/60 rounded-full px-4 py-1.5 shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-[#6D28D9] animate-ping"></span>
                    <span class="text-xs font-semibold uppercase tracking-wider text-[#6D28D9]">Beauty Services & Skincare</span>
                </div>
                
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-serif font-bold text-[#27213A] leading-[1.15] tracking-tight">
                    Reveal Your Radiant, <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#6D28D9] via-[#9333EA] to-[#C026D3]">Youthful Glow</span>
                </h1>

                <p class="text-base sm:text-lg text-[#777184] max-w-xl leading-relaxed">
                    Browse the services and skincare products offered by Glow & Charm, and manage appointments and orders online.
                </p>

                <div class="flex flex-col sm:flex-row gap-4 pt-2">
                    <a href="{{ route('booking.create') }}" class="inline-flex justify-center items-center px-7 py-3.5 rounded-2xl bg-[#6D28D9] hover:bg-[#4C1D95] text-white font-semibold text-sm shadow-lg shadow-purple-600/25 transition-all hover:shadow-xl hover:-translate-y-0.5">
                        <span>Book an Appointment</span>
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                    <a href="{{ route('services.index') }}" class="inline-flex justify-center items-center px-7 py-3.5 rounded-2xl bg-white hover:bg-purple-50 text-[#27213A] border border-gray-200 font-semibold text-sm transition-all shadow-sm">
                        Explore Treatments
                    </a>
                </div>

                <!-- Trust indicators -->
                <div class="pt-6 border-t border-purple-100 flex items-center space-x-8 text-xs text-gray-500">
                    <div class="flex items-center space-x-2">
                        <span class="text-emerald-600 font-bold">✓</span>
                        <span>Book Online</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="text-emerald-600 font-bold">✓</span>
                        <span>Browse Service Details</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="text-emerald-600 font-bold">✓</span>
                        <span>Shop Skincare Products</span>
                    </div>
                </div>
            </div>

            <!-- Hero Aesthetic Visual Card -->
            <div class="lg:col-span-5 relative">
                <div class="relative mx-auto max-w-md bg-white p-6 sm:p-8 rounded-3xl shadow-2xl shadow-purple-900/10 border border-purple-100/80">
                    <div class="flex items-center justify-between pb-4 border-b border-gray-100">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 rounded-2xl bg-purple-100 flex items-center justify-center text-[#6D28D9] font-serif font-bold text-lg">
                                G
                            </div>
                            <div>
                                <h4 class="font-serif font-bold text-sm text-[#27213A]">Glow & Charm</h4>
                                <p class="text-[11px] text-[#777184]">{{ $clinicSettings['clinic_address'] ?? 'Clinic details available soon' }}</p>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 text-[10px] font-bold uppercase rounded-full bg-purple-100 text-purple-800">Online Booking</span>
                    </div>

                    <div class="mt-6 space-y-3.5">
                        @forelse($featuredServices->take(2) as $service)
                            <a href="{{ route('services.show', $service->slug) }}" class="p-4 rounded-2xl bg-[#FAF9FC] border border-gray-100 flex justify-between items-center gap-3 hover:border-purple-200">
                                <div>
                                    <span class="text-xs text-gray-400 block uppercase tracking-wider font-semibold">Featured service</span>
                                    <span class="font-serif text-sm font-bold text-[#27213A]">{{ $service->name }}</span>
                                </div>
                                <span class="text-sm font-bold text-[#6D28D9]">${{ number_format($service->price, 2) }}</span>
                            </a>
                        @empty
                            <p class="rounded-2xl bg-[#FAF9FC] p-4 text-sm text-[#777184]">Services will appear here when the clinic lists them.</p>
                        @endforelse
                    </div>

                    <div class="mt-6 pt-4 border-t border-gray-100">
                        <a href="{{ route('booking.create') }}" class="block w-full py-3 text-center bg-[#27213A] hover:bg-black text-white text-xs font-semibold uppercase tracking-wider rounded-xl transition-all shadow-sm">
                            Schedule Your Visit Now
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Treatments Section -->
<section class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center max-w-2xl mx-auto mb-12">
        <span class="text-xs font-bold uppercase tracking-widest text-[#6D28D9]">Aesthetic Treatments</span>
        <h2 class="text-3xl font-serif font-bold text-[#27213A] mt-2">Featured Services</h2>
        <p class="text-sm text-[#777184] mt-3">Explore service descriptions, prices, duration, and practitioner availability.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($featuredServices as $service)
            <div class="bg-white rounded-3xl border border-gray-100 overflow-hidden shadow-sm hover:shadow-xl hover:border-purple-200 transition-all flex flex-col group">
                <div class="h-48 bg-purple-50 relative overflow-hidden flex items-center justify-center">
                    @if($service->image_path)
                        <img src="{{ asset('storage/' . $service->image_path) }}" alt="{{ $service->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    @else
                        <div class="w-16 h-16 rounded-full bg-purple-100 text-[#6D28D9] flex items-center justify-center font-serif text-2xl font-bold">
                            {{ substr($service->name, 0, 1) }}
                        </div>
                    @endif
                    <span class="absolute top-4 right-4 bg-white/90 backdrop-blur px-3 py-1 rounded-full text-xs font-bold text-[#6D28D9] shadow-sm">
                        ${{ number_format($service->price, 2) }}
                    </span>
                    @if($service->category)
                        <span class="absolute bottom-4 left-4 bg-[#27213A]/80 backdrop-blur text-white px-2.5 py-0.5 rounded-full text-[10px] font-medium tracking-wide">
                            {{ $service->category->name }}
                        </span>
                    @endif
                </div>

                <div class="p-6 flex-grow flex flex-col justify-between">
                    <div>
                        <div class="flex items-center space-x-2 text-xs text-[#777184] mb-2">
                            <span>⏱ {{ $service->duration_minutes }} minutes</span>
                        </div>
                        <h3 class="font-serif text-lg font-bold text-[#27213A] group-hover:text-[#6D28D9] transition-colors">
                            <a href="{{ route('services.show', $service->slug) }}">{{ $service->name }}</a>
                        </h3>
                        <p class="text-xs text-[#777184] mt-2 line-clamp-2 leading-relaxed">
                            {{ $service->description ?: 'Contact the clinic for more information about this service.' }}
                        </p>
                    </div>

                    <div class="mt-6 pt-4 border-t border-gray-50 flex items-center justify-between">
                        <a href="{{ route('services.show', $service->slug) }}" class="text-xs font-semibold text-gray-600 hover:text-[#6D28D9]">
                            Details &rarr;
                        </a>
                        <a href="{{ route('booking.create', ['service' => $service->slug]) }}" class="px-4 py-2 rounded-xl bg-purple-50 hover:bg-[#6D28D9] text-[#6D28D9] hover:text-white text-xs font-semibold transition-all">
                            Book Slot
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-12 text-sm text-gray-500">
                Services are currently being updated. Please check back shortly.
            </div>
        @endforelse
    </div>

    <div class="text-center mt-10">
        <a href="{{ route('services.index') }}" class="inline-flex items-center text-sm font-semibold text-[#6D28D9] hover:text-[#4C1D95]">
            <span>Explore all services ({{ \App\Models\Service::where('is_active', true)->count() }})</span>
            <svg class="w-4 h-4 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
        </a>
    </div>
</section>

<!-- Featured Products Section -->
<section class="py-16 bg-white border-y border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-[#6D28D9]">Skincare Products</span>
                <h2 class="text-3xl font-serif font-bold text-[#27213A] mt-2">Skincare Shop</h2>
                <p class="text-sm text-[#777184] mt-2">Explore the products currently listed by the clinic.</p>
            </div>
            <a href="{{ route('products.index') }}" class="mt-4 md:mt-0 text-sm font-semibold text-[#6D28D9] hover:text-[#4C1D95] flex items-center">
                <span>Browse Full Collection &rarr;</span>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($featuredProducts as $product)
                <div class="rounded-2xl border border-gray-100 p-4 hover:border-purple-200 hover:shadow-lg transition-all flex flex-col justify-between group">
                    <div>
                        <div class="h-44 bg-purple-50 rounded-xl relative overflow-hidden flex items-center justify-center mb-4">
                            @if($product->image_path)
                                <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            @else
                                <div class="w-12 h-12 rounded-xl bg-purple-100 text-[#6D28D9] flex items-center justify-center font-serif text-xl font-bold">
                                    {{ substr($product->name, 0, 1) }}
                                </div>
                            @endif

                            @if(!$product->isInStock())
                                <span class="absolute top-2 right-2 bg-rose-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">
                                    Out of Stock
                                </span>
                            @endif
                        </div>

                        <span class="text-[10px] font-semibold uppercase tracking-wider text-purple-600">{{ $product->category?->name ?? 'Skincare' }}</span>
                        <h4 class="font-serif text-sm font-bold text-[#27213A] mt-1 group-hover:text-[#6D28D9] transition-colors">
                            <a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
                        </h4>
                        <p class="text-xs text-gray-500 mt-1 line-clamp-2">{{ $product->description }}</p>
                    </div>

                    <div class="mt-4 pt-3 border-t border-gray-50 flex items-center justify-between">
                        <span class="text-sm font-bold text-[#27213A]">${{ number_format($product->price, 2) }}</span>
                        @if($product->isInStock())
                            <form action="{{ route('cart.add') }}" method="POST">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <button type="submit" class="p-2 rounded-xl bg-purple-50 hover:bg-[#6D28D9] text-[#6D28D9] hover:text-white transition-all" title="Add to cart">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                </button>
                            </form>
                        @else
                            <span class="text-[11px] text-gray-400">Sold Out</span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-4 text-center py-10 text-sm text-gray-400">
                    No products currently listed.
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Clinic Specialists -->
<section class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center max-w-2xl mx-auto mb-12">
        <span class="text-xs font-bold uppercase tracking-widest text-[#6D28D9]">Our Practitioners</span>
        <h2 class="text-3xl font-serif font-bold text-[#27213A] mt-2">Meet the Team</h2>
        <p class="text-sm text-[#777184] mt-2">Learn about the team members listed by the clinic.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($specialists as $specialist)
            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm text-center">
                <div class="w-20 h-20 rounded-full mx-auto bg-purple-100 text-[#6D28D9] flex items-center justify-center font-serif text-2xl font-bold shadow-inner">
                    {{ strtoupper(substr($specialist->name, 0, 1)) }}
                </div>
                <h4 class="font-serif font-bold text-base text-[#27213A] mt-4">{{ $specialist->name }}</h4>
                <p class="text-xs font-medium text-[#6D28D9] mt-0.5">{{ $specialist->title }}</p>
                <p class="text-xs text-[#777184] mt-2 line-clamp-3 leading-relaxed">{{ $specialist->bio }}</p>
            </div>
        @empty
            <div class="col-span-4 text-center py-6 text-sm text-gray-400">
                Practitioner profiles being updated.
            </div>
        @endforelse
    </div>
</section>

<!-- Real Testimonials -->
@if($reviews->count() > 0)
<section class="py-16 bg-purple-50/50 border-t border-purple-100/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-xl mx-auto mb-10">
            <span class="text-xs font-bold uppercase tracking-widest text-[#6D28D9]">Verified Reviews</span>
            <h2 class="text-3xl font-serif font-bold text-[#27213A] mt-2">Client Testimonials</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($reviews as $rev)
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex text-amber-400 text-sm mb-2">
                            @for($i = 0; $i < $rev->rating; $i++) ★ @endfor
                        </div>
                        <p class="text-xs text-[#27213A] leading-relaxed italic">"{{ $rev->comment }}"</p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-gray-50 flex justify-between items-center text-[11px] text-gray-400">
                        <span class="font-semibold text-gray-700">{{ $rev->customer?->name ?? 'Verified Client' }}</span>
                        <span>{{ $rev->service?->name ?? ($rev->product?->name ?? 'Clinic Treatment') }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Call To Action -->
<section class="py-16 bg-gradient-to-r from-[#4C1D95] to-[#6D28D9] text-white">
    <div class="max-w-5xl mx-auto px-4 text-center space-y-6">
        <h2 class="text-3xl sm:text-4xl font-serif font-bold">Ready to Experience Glowing Skin?</h2>
        <p class="text-purple-100 text-sm max-w-xl mx-auto leading-relaxed">
            Browse the services currently offered and request an appointment online.
        </p>
        <div>
            <a href="{{ route('booking.create') }}" class="inline-flex items-center px-8 py-3.5 rounded-2xl bg-white text-[#4C1D95] font-bold text-sm shadow-xl hover:bg-purple-50 transition-all hover:scale-105">
                Book Online Now
            </a>
        </div>
    </div>
</section>
@endsection

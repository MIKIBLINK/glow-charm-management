@extends('layouts.app')

@section('content')
<section class="bg-[#FAF9FC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        <div class="max-w-2xl mx-auto text-center mb-10">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#6D28D9]">Glow &amp; Charm</p>
            <h1 class="mt-3 text-4xl sm:text-5xl font-serif font-bold text-[#27213A]">Services &amp; appointments</h1>
            <p class="mt-4 text-sm sm:text-base leading-relaxed text-[#777184]">Browse active services, review their prices and durations, and choose an appointment that works for you.</p>
        </div>

        <form action="{{ route('services.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 p-4 sm:p-5 bg-white border border-gray-100 rounded-2xl shadow-sm mb-8">
            <label class="sr-only" for="service-search">Search services</label>
            <input id="service-search" name="search" value="{{ request('search') }}" type="search" placeholder="Search services" class="lg:col-span-5 w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:border-[#6D28D9] focus:ring-[#6D28D9]">
            <label class="sr-only" for="service-category">Service category</label>
            <select id="service-category" name="category" class="lg:col-span-3 w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:border-[#6D28D9] focus:ring-[#6D28D9]">
                <option value="">All categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
                @endforeach
            </select>
            <label class="sr-only" for="service-sort">Sort services</label>
            <select id="service-sort" name="sort" class="lg:col-span-2 w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:border-[#6D28D9] focus:ring-[#6D28D9]">
                <option value="popular" @selected(request('sort', 'popular') === 'popular')>Featured</option>
                <option value="price_asc" @selected(request('sort') === 'price_asc')>Price: low to high</option>
                <option value="price_desc" @selected(request('sort') === 'price_desc')>Price: high to low</option>
                <option value="duration" @selected(request('sort') === 'duration')>Duration</option>
            </select>
            <button class="lg:col-span-2 w-full px-5 py-3 bg-[#6D28D9] hover:bg-[#4C1D95] text-white rounded-xl font-semibold text-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#6D28D9]" type="submit">Apply filters</button>
        </form>

        @if($services->count())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
                @foreach($services as $service)
                    <article class="group flex flex-col bg-white border border-gray-100 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                        <a href="{{ route('services.show', $service->slug) }}" class="block h-52 bg-[#EDE9FE] overflow-hidden" aria-label="View {{ $service->name }}">
                            @if($service->image_path)
                                <img src="{{ asset('storage/' . $service->image_path) }}" alt="{{ $service->name }}" class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-[#6D28D9] text-5xl font-serif" aria-hidden="true">{{ strtoupper(substr($service->name, 0, 1)) }}</div>
                            @endif
                        </a>
                        <div class="flex flex-col flex-1 p-5">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    @if($service->category)<p class="text-xs font-medium text-[#6D28D9]">{{ $service->category->name }}</p>@endif
                                    <h2 class="mt-1 font-serif text-xl font-bold text-[#27213A]"><a class="hover:text-[#6D28D9]" href="{{ route('services.show', $service->slug) }}">{{ $service->name }}</a></h2>
                                </div>
                                @if($service->is_featured)<span class="shrink-0 rounded-full bg-[#FCE7F3] px-2.5 py-1 text-[11px] font-semibold text-[#9D174D]">Featured</span>@endif
                            </div>
                            <p class="mt-3 text-sm leading-relaxed text-[#777184] line-clamp-3">{{ $service->description ?: 'Contact the clinic for more information about this service.' }}</p>
                            <div class="mt-auto pt-5 flex items-end justify-between gap-3">
                                <div><p class="text-lg font-bold text-[#27213A]">${{ number_format((float) $service->price, 2) }}</p><p class="text-xs text-[#777184]">{{ $service->duration_minutes }} minutes</p></div>
                                <a href="{{ route('services.show', $service->slug) }}" class="inline-flex items-center justify-center min-h-11 px-4 rounded-xl bg-[#6D28D9] text-white text-sm font-semibold hover:bg-[#4C1D95] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#6D28D9]">View service</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
            <div class="mt-8">{{ $services->links() }}</div>
        @else
            <div class="rounded-2xl border border-dashed border-purple-200 bg-white px-6 py-14 text-center">
                <h2 class="font-serif text-xl font-bold text-[#27213A]">No services found</h2>
                <p class="mt-2 text-sm text-[#777184]">Try a different search or category.</p>
                <a href="{{ route('services.index') }}" class="inline-flex mt-5 px-4 py-2.5 rounded-xl border border-purple-200 text-sm font-semibold text-[#6D28D9] hover:bg-purple-50">Clear filters</a>
            </div>
        @endif
    </div>
</section>
@endsection

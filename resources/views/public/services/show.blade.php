@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Breadcrumb -->
    <nav class="flex items-center space-x-2 text-xs text-gray-400 mb-8">
        <a href="{{ route('home') }}" class="hover:text-[#6D28D9]">Home</a>
        <span>/</span>
        <a href="{{ route('services.index') }}" class="hover:text-[#6D28D9]">Services</a>
        <span>/</span>
        <span class="text-[#27213A] font-medium">{{ $service->name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
        <!-- Service Media & Overview -->
        <div class="lg:col-span-8 space-y-8">
            <div class="bg-white rounded-3xl border border-gray-100 overflow-hidden shadow-sm">
                <div class="h-80 sm:h-96 bg-purple-50 relative flex items-center justify-center">
                    @if($service->image_path)
                        <img src="{{ asset('storage/' . $service->image_path) }}" alt="{{ $service->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-24 h-24 rounded-full bg-purple-100 text-[#6D28D9] flex items-center justify-center font-serif text-4xl font-bold">
                            {{ substr($service->name, 0, 1) }}
                        </div>
                    @endif
                    <div class="absolute top-6 left-6">
                        <span class="bg-[#27213A]/90 backdrop-blur text-white px-3 py-1 rounded-full text-xs font-semibold">
                            {{ $service->category?->name ?? 'Beauty service' }}
                        </span>
                    </div>
                </div>

                <div class="p-8">
                    <h1 class="text-3xl font-serif font-bold text-[#27213A]">{{ $service->name }}</h1>
                    
                    <div class="flex items-center space-x-6 mt-4 pb-6 border-b border-gray-100 text-sm text-[#777184]">
                        <div class="flex items-center space-x-1.5">
                            <span>⏱</span>
                            <span class="font-medium text-gray-700">{{ $service->duration_minutes }} Minutes</span>
                        </div>
                        <div class="flex items-center space-x-1.5">
                            <span class="text-amber-500 font-bold">★</span>
                            <span class="font-medium text-gray-700">{{ number_format($service->average_rating, 1) }} ({{ $service->reviews->count() }} Reviews)</span>
                        </div>
                    </div>

                    <div class="mt-6 prose prose-purple max-w-none text-sm text-[#777184] leading-relaxed space-y-4">
                        <h3 class="font-serif text-base font-bold text-[#27213A]">About this service</h3>
                        <p>{{ $service->description ?? 'Contact the clinic for more information about this service.' }}</p>
                    </div>
                </div>
            </div>

            <!-- Qualified Practitioners for this service -->
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <h3 class="font-serif text-lg font-bold text-[#27213A] mb-4">Assigned Practitioners</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @forelse($service->staffProfiles as $staff)
                        <div class="p-4 rounded-2xl bg-[#FAF9FC] border border-gray-100 flex items-center space-x-4">
                            <div class="w-12 h-12 rounded-full bg-purple-100 text-[#6D28D9] flex items-center justify-center font-bold text-base">
                                {{ strtoupper(substr($staff->name, 0, 1)) }}
                            </div>
                            <div>
                                <h4 class="font-serif font-bold text-sm text-[#27213A]">{{ $staff->name }}</h4>
                                <p class="text-xs text-[#6D28D9] font-medium">{{ $staff->title }}</p>
                                @if($staff->qualification)<p class="text-[11px] text-gray-400">{{ $staff->qualification }}</p>@endif
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-gray-400">Contact the clinic if you need help choosing a practitioner.</p>
                    @endforelse
                </div>
            </div>

            <!-- Client Reviews -->
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <h3 class="font-serif text-lg font-bold text-[#27213A] mb-4">Client Feedback & Ratings</h3>
                <div class="space-y-4">
                    @forelse($service->reviews as $rev)
                        <div class="p-4 rounded-2xl bg-[#FAF9FC] border border-gray-50">
                            <div class="flex justify-between items-center mb-1">
                                <span class="font-semibold text-xs text-[#27213A]">{{ $rev->customer?->name ?? 'Customer' }}</span>
                                <div class="text-amber-400 text-xs">
                                    @for($i = 0; $i < $rev->rating; $i++) ★ @endfor
                                </div>
                            </div>
                            <p class="text-xs text-[#777184] leading-relaxed">{{ $rev->comment }}</p>
                        </div>
                    @empty
                        <p class="text-xs text-gray-400">No client reviews yet. Book this treatment and be the first to share your experience!</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Sticky Booking Card -->
        <div class="lg:col-span-4">
            <div class="sticky top-28 bg-white p-8 rounded-3xl border border-purple-100 shadow-xl shadow-purple-900/5 space-y-6">
                <div>
                    <span class="text-xs text-gray-400 uppercase tracking-wider font-semibold">Treatment Fee</span>
                    <div class="text-3xl font-bold text-[#6D28D9] mt-1 font-serif">
                        ${{ number_format($service->price, 2) }}
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Includes initial clinical consultation and aftercare regimen.</p>
                </div>

                <div class="space-y-3 pt-4 border-t border-gray-100 text-xs text-gray-600">
                    <div class="flex justify-between">
                        <span>Session Duration:</span>
                        <span class="font-bold text-[#27213A]">{{ $service->duration_minutes }} Mins</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Clinic Location:</span>
                        <span class="font-bold text-[#27213A]">Phnom Penh Main Suite</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Cancellation Policy:</span>
                        <span class="font-bold text-emerald-700">Up to 12h prior</span>
                    </div>
                </div>

                <div class="pt-4">
                    <a href="{{ route('booking.create', ['service' => $service->slug]) }}" class="w-full block py-3.5 text-center bg-[#6D28D9] hover:bg-[#4C1D95] text-white font-semibold text-sm rounded-2xl shadow-lg shadow-purple-600/25 transition-all">
                        Book This Treatment
                    </a>
                </div>

                <div class="p-3.5 rounded-xl bg-purple-50/60 text-[11px] text-[#4C1D95] flex items-center space-x-2">
                    <span>✨</span>
                    <span>Available payment methods are shown at checkout.</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

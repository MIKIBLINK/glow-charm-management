<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'Glow & Charm Beauty Clinic') }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (Play CDN for instant reliable rendering) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            deep: '#6D28D9',
                            dark: '#4C1D95',
                            lavender: '#EDE9FE',
                            pink: '#FCE7F3',
                            bg: '#FAF9FC',
                            text: '#27213A',
                            muted: '#777184',
                            success: '#15803D',
                            warning: '#D97706',
                            error: '#DC2626',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                        serif: ['Playfair Display', 'Georgia', 'serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body { background-color: #FAF9FC; color: #27213A; }
    </style>
    @stack('styles')
</head>
<body class="flex flex-col min-h-screen antialiased bg-[#FAF9FC] text-[#27213A]">

    <!-- Top Announcement Bar -->
    <div class="bg-[#4C1D95] text-white text-xs py-2 px-4">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-2">
            <div class="flex items-center space-x-4">
                @if(!empty($clinicSettings['clinic_address']))<span>{{ $clinicSettings['clinic_address'] }}</span>@endif
                <span class="hidden md:inline">|</span>
                @if(!empty($clinicSettings['opening_time']) && !empty($clinicSettings['closing_time']))<span class="hidden md:inline">Hours: {{ $clinicSettings['opening_time'] }} - {{ $clinicSettings['closing_time'] }}</span>@endif
            </div>
            <div class="flex items-center space-x-4">
                @if(!empty($clinicSettings['clinic_phone']))<span>{{ $clinicSettings['clinic_phone'] }}</span>@endif
                <span>✨ Premium Skincare & Aesthetic Treatments</span>
            </div>
        </div>
    </div>

    <!-- Main Navigation Bar -->
    <nav class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-gray-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Brand Logo -->
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
                        <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-[#6D28D9] to-[#9333EA] flex items-center justify-center text-white font-serif text-2xl font-bold shadow-md shadow-purple-500/20 group-hover:scale-105 transition-transform">
                            G
                        </div>
                        <div class="flex flex-col">
                            <span class="font-serif text-2xl font-bold tracking-tight text-[#27213A]">Glow <span class="text-[#6D28D9]">&</span> Charm</span>
                            <span class="text-[10px] tracking-widest uppercase text-[#777184] font-medium -mt-1">Aesthetic & Skincare Clinic</span>
                        </div>
                    </a>
                </div>

                <!-- Desktop Navigation Links -->
                <div class="hidden md:flex items-center space-x-8 text-sm font-medium">
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-[#6D28D9] font-semibold' : 'text-gray-700 hover:text-[#6D28D9]' }} transition-colors">Home</a>
                    <a href="{{ route('services.index') }}" class="{{ request()->routeIs('services.*') ? 'text-[#6D28D9] font-semibold' : 'text-gray-700 hover:text-[#6D28D9]' }} transition-colors">Treatments & Services</a>
                    <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'text-[#6D28D9] font-semibold' : 'text-gray-700 hover:text-[#6D28D9]' }} transition-colors">Skincare Products</a>
                    <a href="{{ route('booking.create') }}" class="text-[#6D28D9] font-semibold hover:text-[#4C1D95] transition-colors flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        Book Appointment
                    </a>
                </div>

                <!-- Right Actions: Cart & Auth -->
                <div class="flex items-center space-x-4">
                    <!-- Shopping Cart Icon -->
                    @php
                        $cartCount = count(session('cart', []));
                    @endphp
                    <a href="{{ route('cart.index') }}" class="relative p-2.5 text-gray-700 hover:text-[#6D28D9] transition-colors rounded-xl hover:bg-purple-50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                        @if($cartCount > 0)
                            <span class="absolute top-1 right-1 w-5 h-5 bg-[#6D28D9] text-white text-[11px] font-bold rounded-full flex items-center justify-center ring-2 ring-white animate-pulse">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>

                    <!-- Auth State -->
                    @auth
                        <div class="relative flex items-center space-x-3 pl-2 border-l border-gray-200">
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white bg-[#6D28D9] hover:bg-[#4C1D95] rounded-xl shadow-sm transition-all">
                                    Admin Portal
                                </a>
                            @elseif(auth()->user()->isStaff())
                                <a href="{{ route('staff.dashboard') }}" class="px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl shadow-sm transition-all">
                                    Staff Portal
                                </a>
                            @else
                                <a href="{{ route('customer.dashboard') }}" class="px-4 py-2 text-xs font-semibold uppercase tracking-wider text-[#6D28D9] bg-purple-50 hover:bg-purple-100 rounded-xl transition-all">
                                    My Account
                                </a>
                            @endif

                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="p-2 text-gray-400 hover:text-red-600 transition-colors" title="Logout">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-[#6D28D9] transition-colors">
                                Sign In
                            </a>
                            <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-semibold text-white bg-[#6D28D9] hover:bg-[#4C1D95] rounded-xl shadow-sm shadow-purple-500/20 transition-all">
                                Register
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Global Alert / Flash Messages -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
        @if(session('success'))
            <div class="p-4 mb-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between shadow-sm">
                <div class="flex items-center space-x-3">
                    <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">&times;</button>
            </div>
        @endif

        @if(session('warning'))
            <div class="p-4 mb-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 flex items-center justify-between shadow-sm">
                <div class="flex items-center space-x-3">
                    <svg class="w-5 h-5 text-amber-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                    <span class="text-sm font-medium">{{ session('warning') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-amber-500 hover:text-amber-700">&times;</button>
            </div>
        @endif

        @if(session('error') || $errors->any())
            <div class="p-4 mb-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 shadow-sm">
                <div class="flex items-center space-x-3">
                    <svg class="w-5 h-5 text-rose-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>
                    <div class="text-sm font-medium">
                        @if(session('error'))
                            <div>{{ session('error') }}</div>
                        @endif
                        @if($errors->any())
                            <ul class="list-disc pl-5 space-y-1 mt-1">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Main Content Slot -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Clinic Footer -->
    <footer class="bg-white border-t border-gray-100 mt-20 pt-16 pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
                <!-- Col 1: About Clinic -->
                <div class="space-y-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-[#6D28D9] to-[#9333EA] flex items-center justify-center text-white font-serif text-xl font-bold">
                            G
                        </div>
                        <span class="font-serif text-xl font-bold text-[#27213A]">Glow & Charm</span>
                    </div>
                    <p class="text-sm text-[#777184] leading-relaxed">
                Explore beauty services and skincare products, and manage appointments and orders in one place.
                    </p>
                </div>

                <!-- Col 2: Services -->
                <div>
                    <h4 class="font-serif text-base font-semibold text-[#27213A] mb-4">Treatments</h4>
                    <ul class="space-y-2.5 text-sm text-[#777184]">
                        <li><a href="{{ route('services.index') }}" class="hover:text-[#6D28D9] transition-colors">Browse all services</a></li>
                    </ul>
                </div>

                <!-- Col 3: Quick Links -->
                <div>
                    <h4 class="font-serif text-base font-semibold text-[#27213A] mb-4">Quick Links</h4>
                    <ul class="space-y-2.5 text-sm text-[#777184]">
                        <li><a href="{{ route('booking.create') }}" class="hover:text-[#6D28D9] transition-colors">Schedule Appointment</a></li>
                        <li><a href="{{ route('products.index') }}" class="hover:text-[#6D28D9] transition-colors">Skincare Shop</a></li>
                        <li><a href="{{ route('cart.index') }}" class="hover:text-[#6D28D9] transition-colors">Shopping Cart</a></li>
                        <li><a href="{{ route('customer.dashboard') }}" class="hover:text-[#6D28D9] transition-colors">Client Portal</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-[#6D28D9] transition-colors">Staff Login</a></li>
                    </ul>
                </div>

                <!-- Col 4: Contact & Hours -->
                <div>
                    <h4 class="font-serif text-base font-semibold text-[#27213A] mb-4">Clinic Hours & Contact</h4>
                    <div class="space-y-3 text-sm text-[#777184]">
                        <p class="flex items-start gap-2">
                            <span>📍</span>
                            <span>{{ $clinicSettings['clinic_address'] ?? 'Address not configured' }}</span>
                        </p>
                        <p class="flex items-center gap-2">
                            <span>📞</span>
                            <span>{{ $clinicSettings['clinic_phone'] ?? 'Phone not configured' }}</span>
                        </p>
                        <p class="flex items-center gap-2">
                            <span>✉️</span>
                            <span>{{ $clinicSettings['clinic_email'] ?? 'Email not configured' }}</span>
                        </p>
                        <div class="pt-2 border-t border-gray-100">
                            <span class="text-xs font-semibold text-[#4C1D95]">Hours:</span>
                            <span class="text-xs text-gray-600">{{ $clinicSettings['opening_time'] ?? 'Not configured' }} - {{ $clinicSettings['closing_time'] ?? 'Not configured' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-100 mt-12 pt-8 flex flex-col sm:flex-row justify-between items-center text-xs text-gray-400">
                <p>&copy; {{ date('Y') }} Glow & Charm Beauty Business Management System. All rights reserved.</p>
                <p class="mt-2 sm:mt-0">Premium Aesthetic Medicine & Skincare</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>

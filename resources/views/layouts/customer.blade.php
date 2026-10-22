<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Client Portal' }} — Glow & Charm Clinic</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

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
<body class="h-full flex antialiased bg-[#FAF9FC] text-[#27213A]">

    <!-- Sidebar -->
    <aside class="w-64 bg-white border-r border-gray-100 flex flex-col flex-shrink-0 min-h-screen">
        <div class="h-20 flex items-center px-6 border-b border-gray-100">
            <a href="{{ route('customer.dashboard') }}" class="flex items-center space-x-3">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-[#6D28D9] to-[#9333EA] flex items-center justify-center text-white font-serif text-lg font-bold">
                    G
                </div>
                <div class="flex flex-col">
                    <span class="font-serif text-lg font-bold text-[#27213A]">Glow & Charm</span>
                    <span class="text-[10px] text-[#6D28D9] uppercase tracking-widest font-semibold">Client Portal</span>
                </div>
            </a>
        </div>

        <nav class="flex-grow p-4 space-y-1.5 overflow-y-auto text-sm">
            <a href="{{ route('customer.dashboard') }}" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('customer.dashboard') ? 'bg-[#6D28D9] text-white font-medium shadow-sm shadow-purple-500/20' : 'text-gray-600 hover:bg-purple-50 hover:text-[#6D28D9]' }} transition-colors">
                <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('customer.appointments.index') }}" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('customer.appointments.*') ? 'bg-[#6D28D9] text-white font-medium shadow-sm shadow-purple-500/20' : 'text-gray-600 hover:bg-purple-50 hover:text-[#6D28D9]' }} transition-colors">
                <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                <span>My Appointments</span>
            </a>

            <a href="{{ route('customer.orders.index') }}" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('customer.orders.*') ? 'bg-[#6D28D9] text-white font-medium shadow-sm shadow-purple-500/20' : 'text-gray-600 hover:bg-purple-50 hover:text-[#6D28D9]' }} transition-colors">
                <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                <span>My Orders</span>
            </a>

            @php
                $unreadNoticeCount = auth()->user()->unreadNotifications()->count();
            @endphp
            <a href="{{ route('customer.notifications.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl {{ request()->routeIs('customer.notifications.*') ? 'bg-[#6D28D9] text-white font-medium shadow-sm shadow-purple-500/20' : 'text-gray-600 hover:bg-purple-50 hover:text-[#6D28D9]' }} transition-colors">
                <div class="flex items-center space-x-3">
                    <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    <span>Notifications</span>
                </div>
                @if($unreadNoticeCount > 0)
                    <span class="px-2 py-0.5 text-xs font-bold rounded-full {{ request()->routeIs('customer.notifications.*') ? 'bg-white text-[#6D28D9]' : 'bg-[#6D28D9] text-white' }}">
                        {{ $unreadNoticeCount }}
                    </span>
                @endif
            </a>

            <a href="{{ route('profile.edit') }}" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('profile.*') ? 'bg-[#6D28D9] text-white font-medium shadow-sm shadow-purple-500/20' : 'text-gray-600 hover:bg-purple-50 hover:text-[#6D28D9]' }} transition-colors">
                <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                <span>Profile & Security</span>
            </a>

            <div class="pt-6 pb-2 px-3 text-[11px] font-semibold tracking-wider text-gray-400 uppercase">Book & Shop</div>

            <a href="{{ route('booking.create') }}" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-[#6D28D9] bg-purple-50 hover:bg-purple-100 font-semibold transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                <span>Book Appointment</span>
            </a>

            <a href="{{ route('products.index') }}" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-gray-600 hover:bg-purple-50 hover:text-[#6D28D9] transition-colors">
                <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                <span>Shop Skincare</span>
            </a>
        </nav>

        <div class="p-4 border-t border-gray-100">
            <a href="{{ route('home') }}" class="flex items-center space-x-2 text-xs text-gray-500 hover:text-[#6D28D9] transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                <span>Back to Main Website</span>
            </a>
        </div>
    </aside>

    <!-- Main Container -->
    <div class="flex-grow flex flex-col min-h-screen overflow-x-hidden">
        <header class="h-20 bg-white border-b border-gray-100 flex items-center justify-between px-8 shadow-sm">
            <div>
                <h1 class="text-xl font-serif font-bold text-[#27213A]">@yield('header_title', 'My Account')</h1>
                <p class="text-xs text-[#777184]">Welcome back, {{ auth()->user()->name }}</p>
            </div>

            <div class="flex items-center space-x-4">
                <a href="{{ route('cart.index') }}" class="relative p-2 text-gray-500 hover:text-[#6D28D9] transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                </a>
                <div class="w-10 h-10 rounded-full bg-[#6D28D9] text-white flex items-center justify-center font-bold text-sm">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <form method="POST" action="{{ route('logout') }}" class="ml-2">
                    @csrf
                    <button type="submit" class="p-2 text-gray-400 hover:text-red-600 transition-colors" title="Logout">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    </button>
                </form>
            </div>
        </header>

        <div class="px-8 mt-6">
            @if(session('success'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between shadow-sm">
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                    <button onclick="this.parentElement.remove()" class="text-emerald-500">&times;</button>
                </div>
            @endif
            @if(session('error') || $errors->any())
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 shadow-sm">
                    <span class="text-sm font-medium">{{ session('error') ?? $errors->first() }}</span>
                </div>
            @endif
        </div>

        <main class="flex-grow p-8">
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>

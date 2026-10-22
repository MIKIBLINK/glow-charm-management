<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Staff Portal' }} — Glow & Charm Clinic</title>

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
        @media(max-width:767px){body{display:block!important}#portal-sidebar{position:fixed;inset:0 auto 0 0;z-index:60;width:16rem;transform:translateX(-100%);transition:transform .2s ease}#portal-sidebar.open{transform:translateX(0)}#portal-overlay.open{display:block}#portal-main{width:100%;min-height:100vh}#portal-main header{height:auto;min-height:4.5rem;padding:0 1rem}#portal-main main{padding:1rem}#portal-alerts{padding:0 1rem}}
    </style>
    @stack('styles')
</head>
<body class="h-full flex antialiased bg-[#FAF9FC] text-[#27213A]">

    <!-- Sidebar -->
    <aside id="portal-sidebar" class="w-64 bg-[#1E1B4B] text-white flex flex-col flex-shrink-0 min-h-screen">
        <div class="h-20 flex items-center px-6 border-b border-indigo-950 bg-[#161439]">
            <a href="{{ route('staff.dashboard') }}" class="flex items-center space-x-3">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-indigo-500 to-purple-500 flex items-center justify-center text-white font-serif text-lg font-bold">
                    G
                </div>
                <div class="flex flex-col">
                    <span class="font-serif text-lg font-bold text-white tracking-wide">Glow & Charm</span>
                    <span class="text-[10px] text-indigo-300 uppercase tracking-widest font-semibold">Practitioner Portal</span>
                </div>
            </a>
        </div>

        <nav class="flex-grow p-4 space-y-1.5 overflow-y-auto text-sm">
            @if(auth()->user()->can_access_pos)<a href="{{ route('pos.index') }}" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('pos.*') ? 'bg-indigo-600 text-white font-medium' : 'text-indigo-200 hover:bg-indigo-900/50 hover:text-white' }} transition-colors"><span>▣</span><span>Point of Sale</span></a>@endif
            <a href="{{ route('staff.dashboard') }}" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('staff.dashboard') ? 'bg-indigo-600 text-white font-medium' : 'text-indigo-200 hover:bg-indigo-900/50 hover:text-white' }} transition-colors">
                <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('staff.appointments.index') }}" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('staff.appointments.*') ? 'bg-indigo-600 text-white font-medium' : 'text-indigo-200 hover:bg-indigo-900/50 hover:text-white' }} transition-colors">
                <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                <span>My Appointments</span>
            </a>

            <a href="{{ route('staff.schedule.index') }}" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('staff.schedule.*') ? 'bg-indigo-600 text-white font-medium' : 'text-indigo-200 hover:bg-indigo-900/50 hover:text-white' }} transition-colors">
                <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span>Schedule & Time Off</span>
            </a>
        </nav>

        <div class="p-4 border-t border-indigo-950 bg-[#161439]">
            <a href="{{ route('home') }}" class="flex items-center space-x-2 text-xs text-indigo-300 hover:text-white transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                <span>Visit Public Site</span>
            </a>
        </div>
    </aside>
    <button id="portal-overlay" aria-label="Close navigation" class="hidden fixed inset-0 z-50 bg-black/40" onclick="togglePortalMenu(false)"></button>

    <!-- Main Container -->
    <div id="portal-main" class="flex-grow flex flex-col min-h-screen overflow-x-hidden">
        <header class="h-20 bg-white border-b border-gray-100 flex items-center justify-between px-8 shadow-sm">
            <div class="flex items-center gap-3">
                <button type="button" class="md:hidden rounded-lg border px-2.5 py-2" aria-label="Open navigation" onclick="togglePortalMenu(true)">☰</button>
                <div>
                <h1 class="text-xl font-serif font-bold text-[#27213A]">@yield('header_title', 'Staff Portal')</h1>
                <p class="text-xs text-[#777184]">Practitioner Workspace</p>
                </div>
            </div>

            <div class="flex items-center space-x-4">
                <div class="text-right">
                    <p class="text-sm font-semibold text-[#27213A]">{{ auth()->user()->name }}</p>
                    <span class="inline-block text-[10px] uppercase font-bold text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-full">
                        {{ auth()->user()->staffProfile?->title ?? 'Nurse / Therapist' }}
                    </span>
                </div>
                <div class="w-10 h-10 rounded-full bg-indigo-600 text-white flex items-center justify-center font-bold text-sm">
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

        <div id="portal-alerts" class="px-8 mt-6">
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
    <script>function togglePortalMenu(open){document.getElementById('portal-sidebar').classList.toggle('open',open);document.getElementById('portal-overlay').classList.toggle('open',open);document.getElementById('portal-overlay').setAttribute('aria-hidden',String(!open))}document.addEventListener('keydown',e=>{if(e.key==='Escape')togglePortalMenu(false)});</script>
</body>
</html>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Administrator Portal' }} — Glow & Charm Clinic</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (Play CDN for reliable rendering) -->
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

    <!-- Sidebar Navigation -->
    <aside id="portal-sidebar" class="w-64 bg-[#27213A] text-white flex flex-col flex-shrink-0 min-h-screen">
        <!-- Logo -->
        <div class="h-20 flex items-center px-6 border-b border-gray-800 bg-[#1F1A2F]">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-[#6D28D9] to-[#9333EA] flex items-center justify-center text-white font-serif text-lg font-bold">
                    G
                </div>
                <div class="flex flex-col">
                    <span class="font-serif text-lg font-bold text-white tracking-wide">Glow & Charm</span>
                    <span class="text-[10px] text-purple-300 uppercase tracking-widest font-semibold">Admin Portal</span>
                </div>
            </a>
        </div>

        <!-- Links -->
        <nav class="flex-grow p-4 space-y-1.5 overflow-y-auto text-sm">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'bg-[#6D28D9] text-white font-medium' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} transition-colors">
                <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                <span>Dashboard</span>
            </a>

            <div class="pt-3 pb-1 px-3 text-[11px] font-semibold tracking-wider text-gray-500 uppercase">Clinic Operations</div>

            <a href="{{ route('admin.appointments.index') }}" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.appointments.*') ? 'bg-[#6D28D9] text-white font-medium' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} transition-colors">
                <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                <span>Appointments</span>
            </a>

            <a href="{{ route('admin.services.index') }}" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.services.*') ? 'bg-[#6D28D9] text-white font-medium' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} transition-colors">
                <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                <span>Treatments & Services</span>
            </a>

            <a href="{{ route('admin.categories.index') }}" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.categories.*') ? 'bg-[#6D28D9] text-white font-medium' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} transition-colors">
                <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                <span>Categories</span>
            </a>

            <a href="{{ route('admin.staff.index') }}" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.staff.*') ? 'bg-[#6D28D9] text-white font-medium' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} transition-colors">
                <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                <span>Staff & Availability</span>
            </a>

            <div class="pt-3 pb-1 px-3 text-[11px] font-semibold tracking-wider text-gray-500 uppercase">Commerce & Sales</div>

            <a href="{{ route('pos.index') }}" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('pos.*') ? 'bg-[#6D28D9] text-white font-medium' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} transition-colors"><span>▣</span><span>Point of Sale</span></a>
            <a href="{{ route('admin.pos.report') }}" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.pos.*') ? 'bg-[#6D28D9] text-white font-medium' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} transition-colors"><span>◷</span><span>POS Daily Report</span></a>

            <a href="{{ route('admin.products.index') }}" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.products.*') ? 'bg-[#6D28D9] text-white font-medium' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} transition-colors">
                <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                <span>Products Catalog</span>
            </a>

            <a href="{{ route('admin.inventory.index') }}" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.inventory.*') ? 'bg-[#6D28D9] text-white font-medium' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} transition-colors">
                <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                <span>Inventory & Stock</span>
            </a>

            <a href="{{ route('admin.orders.index') }}" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.orders.*') ? 'bg-[#6D28D9] text-white font-medium' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} transition-colors">
                <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                <span>Orders & Payments</span>
            </a>

            <a href="{{ route('admin.reports.index') }}" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.reports.*') ? 'bg-[#6D28D9] text-white font-medium' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} transition-colors">
                <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                <span>Reports & Analytics</span>
            </a>

            <div class="pt-3 pb-1 px-3 text-[11px] font-semibold tracking-wider text-gray-500 uppercase">Administration</div>

            <a href="{{ route('admin.users.index') }}" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.users.*') ? 'bg-[#6D28D9] text-white font-medium' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} transition-colors">
                <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                <span>Users & Accounts</span>
            </a>

            <a href="{{ route('admin.reviews.index') }}" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.reviews.*') ? 'bg-[#6D28D9] text-white font-medium' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} transition-colors">
                <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.337 4.11a1 1 0 00.95.69h4.322c.969 0 1.371 1.24.588 1.81l-3.497 2.54a1 1 0 00-.364 1.118l1.336 4.11c.3.922-.755 1.688-1.539 1.118l-3.497-2.54a1 1 0 00-1.176 0l-3.497 2.54c-.783.57-1.838-.196-1.539-1.118l1.336-4.11a1 1 0 00-.364-1.118l-3.497-2.54c-.783-.57-.38-1.81.588-1.81h4.322a1 1 0 00.95-.69l1.337-4.11z"></path></svg>
                <span>Review Moderation</span>
            </a>

            <a href="{{ route('admin.settings.index') }}" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.settings.*') ? 'bg-[#6D28D9] text-white font-medium' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} transition-colors">
                <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                <span>Clinic Settings</span>
            </a>

            <a href="{{ route('admin.auditLogs.index') }}" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.auditLogs.*') ? 'bg-[#6D28D9] text-white font-medium' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} transition-colors">
                <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <span>Audit Logs</span>
            </a>
        </nav>

        <!-- Bottom Return to Website -->
        <div class="p-4 border-t border-gray-800 bg-[#1F1A2F]">
            <a href="{{ route('home') }}" class="flex items-center space-x-2 text-xs text-purple-300 hover:text-white transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                <span>Visit Public Website</span>
            </a>
        </div>
    </aside>
    <button id="portal-overlay" aria-label="Close navigation" class="hidden fixed inset-0 z-50 bg-black/40" onclick="togglePortalMenu(false)"></button>

    <!-- Main Container -->
    <div id="portal-main" class="flex-grow flex flex-col min-h-screen overflow-x-hidden">
        <!-- Topbar -->
        <header class="h-20 bg-white border-b border-gray-100 flex items-center justify-between px-8 shadow-sm">
            <div class="flex items-center gap-3">
                <button type="button" class="md:hidden rounded-lg border px-2.5 py-2" aria-label="Open navigation" onclick="togglePortalMenu(true)">☰</button>
                <div>
                <h1 class="text-xl font-serif font-bold text-[#27213A]">@yield('header_title', 'Clinic Administration')</h1>
                <p class="text-xs text-[#777184]">Glow & Charm Beauty Business Management System</p>
                </div>
            </div>

            <div class="flex items-center space-x-4">
                <div class="text-right">
                    <p class="text-sm font-semibold text-[#27213A]">{{ auth()->user()->name }}</p>
                    <span class="inline-block text-[10px] uppercase font-bold text-[#6D28D9] bg-purple-50 px-2 py-0.5 rounded-full">Administrator</span>
                </div>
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

        <!-- Flash alerts -->
        <div id="portal-alerts" class="px-8 mt-6">
            @if(session('success'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between shadow-sm">
                    <div class="flex items-center space-x-3">
                        <svg class="w-5 h-5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        <span class="text-sm font-medium">{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-emerald-500">&times;</button>
                </div>
            @endif

            @if(session('error') || $errors->any())
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 shadow-sm">
                    <div class="flex items-center space-x-3">
                        <svg class="w-5 h-5 text-rose-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>
                        <div class="text-sm font-medium">
                            @if(session('error')) <div>{{ session('error') }}</div> @endif
                            @if($errors->any())
                                <ul class="list-disc pl-5 mt-1">
                                    @foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Main Body -->
        <main class="flex-grow p-8">
            @yield('content')
        </main>
    </div>

    @stack('scripts')
    <script>function togglePortalMenu(open){document.getElementById('portal-sidebar').classList.toggle('open',open);document.getElementById('portal-overlay').classList.toggle('open',open);document.getElementById('portal-overlay').setAttribute('aria-hidden',String(!open))}document.addEventListener('keydown',e=>{if(e.key==='Escape')togglePortalMenu(false)});</script>
</body>
</html>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Sign In' }} — Glow & Charm Beauty Clinic</title>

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
</head>
<body class="min-h-full flex flex-col justify-center py-12 sm:px-6 lg:px-8 bg-gradient-to-b from-purple-50/50 to-[#FAF9FC]">

    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center">
        <a href="{{ route('home') }}" class="inline-flex items-center space-x-3 group">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-[#6D28D9] to-[#9333EA] flex items-center justify-center text-white font-serif text-2xl font-bold shadow-lg shadow-purple-500/25 group-hover:scale-105 transition-transform">
                G
            </div>
            <div class="text-left">
                <span class="block font-serif text-2xl font-bold text-[#27213A]">Glow <span class="text-[#6D28D9]">&</span> Charm</span>
                <span class="block text-[10px] tracking-widest uppercase text-[#777184] font-medium -mt-1">Aesthetic & Skincare Clinic</span>
            </div>
        </a>
        <h2 class="mt-6 text-2xl font-serif font-bold text-[#27213A]">@yield('auth_heading', 'Sign In to Your Account')</h2>
        <p class="mt-2 text-sm text-[#777184]">@yield('auth_subheading', 'Access your appointments, treatments, and orders')</p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white py-8 px-6 shadow-xl shadow-purple-900/5 sm:rounded-2xl border border-gray-100 sm:px-10">
            @if(session('success'))
                <div class="mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error') || $errors->any())
                <div class="mb-5 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                    @if(session('error')) <div>{{ session('error') }}</div> @endif
                    @if($errors->any())
                        <ul class="list-disc pl-5 mt-1">
                            @foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach
                        </ul>
                    @endif
                </div>
            @endif

            @yield('content')
        </div>
    </div>

</body>
</html>

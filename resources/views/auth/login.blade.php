@extends('layouts.auth')

@section('auth_heading', 'Sign In to Your Account')
@section('auth_subheading', 'Access your appointments, skincare orders, or staff portal')

@section('content')
<form class="space-y-5" action="{{ route('login') }}" method="POST">
    @csrf

    <div>
        <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-gray-700">Email Address</label>
        <div class="mt-1.5">
            <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}"
                   class="appearance-none block w-full px-3.5 py-2.5 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-[#6D28D9] focus:border-[#6D28D9] text-sm">
        </div>
    </div>

    <div>
        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-gray-700">Password</label>
        <div class="mt-1.5">
            <input id="password" name="password" type="password" autocomplete="current-password" required
                   class="appearance-none block w-full px-3.5 py-2.5 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-[#6D28D9] focus:border-[#6D28D9] text-sm">
        </div>
    </div>

    <div class="flex items-center justify-between">
        <div class="flex items-center">
            <input id="remember" name="remember" type="checkbox" class="h-4 w-4 text-[#6D28D9] focus:ring-[#6D28D9] border-gray-300 rounded">
            <label for="remember" class="ml-2 block text-xs text-gray-700">Remember me</label>
        </div>
        <a href="{{ route('password.request') }}" class="text-xs font-semibold text-[#6D28D9] hover:text-[#4C1D95]">Forgot password?</a>
    </div>

    <div>
        <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-md shadow-purple-500/20 text-sm font-semibold text-white bg-[#6D28D9] hover:bg-[#4C1D95] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#6D28D9] transition-all">
            Sign In
        </button>
    </div>
</form>

<div class="mt-6 pt-6 border-t border-gray-100 text-center">
    <p class="text-xs text-gray-600">
        New to Glow & Charm?
        <a href="{{ route('register') }}" class="font-semibold text-[#6D28D9] hover:text-[#4C1D95]">Create client account</a>
    </p>
</div>

@endsection

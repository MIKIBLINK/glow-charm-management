@extends('layouts.auth')

@section('auth_heading', 'Create Your Account')
@section('auth_subheading', 'Join Glow & Charm to book luxury appointments and order clinic skincare')

@section('content')
<form class="space-y-4" action="{{ route('register') }}" method="POST">
    @csrf

    <div>
        <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-gray-700">Full Name</label>
        <div class="mt-1">
            <input id="name" name="name" type="text" required value="{{ old('name') }}"
                   class="appearance-none block w-full px-3.5 py-2.5 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-[#6D28D9] focus:border-[#6D28D9] text-sm">
        </div>
    </div>

    <div>
        <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-gray-700">Email Address</label>
        <div class="mt-1">
            <input id="email" name="email" type="email" required value="{{ old('email') }}"
                   class="appearance-none block w-full px-3.5 py-2.5 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-[#6D28D9] focus:border-[#6D28D9] text-sm">
        </div>
    </div>

    <div>
        <label for="phone" class="block text-xs font-semibold uppercase tracking-wider text-gray-700">Phone Number (Optional)</label>
        <div class="mt-1">
            <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" placeholder="+855 ..."
                   class="appearance-none block w-full px-3.5 py-2.5 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-[#6D28D9] focus:border-[#6D28D9] text-sm">
        </div>
    </div>

    <div>
        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-gray-700">Password</label>
        <div class="mt-1">
            <input id="password" name="password" type="password" required
                   class="appearance-none block w-full px-3.5 py-2.5 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-[#6D28D9] focus:border-[#6D28D9] text-sm">
        </div>
    </div>

    <div>
        <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-gray-700">Confirm Password</label>
        <div class="mt-1">
            <input id="password_confirmation" name="password_confirmation" type="password" required
                   class="appearance-none block w-full px-3.5 py-2.5 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-[#6D28D9] focus:border-[#6D28D9] text-sm">
        </div>
    </div>

    <div class="pt-2">
        <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-md shadow-purple-500/20 text-sm font-semibold text-white bg-[#6D28D9] hover:bg-[#4C1D95] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#6D28D9] transition-all">
            Create Account
        </button>
    </div>
</form>

<div class="mt-6 pt-6 border-t border-gray-100 text-center">
    <p class="text-xs text-gray-600">
        Already have an account?
        <a href="{{ route('login') }}" class="font-semibold text-[#6D28D9] hover:text-[#4C1D95]">Sign in here</a>
    </p>
</div>
@endsection

@extends('layouts.auth')

@section('content')
<div class="mx-auto max-w-md rounded-3xl border border-gray-100 bg-white p-7 shadow-sm sm:p-9">
    <h1 class="font-serif text-2xl font-bold text-[#27213A]">Reset your password</h1>
    <p class="mt-2 text-sm text-[#777184]">Enter your account email. A reset link can be sent when mail delivery is configured.</p>

    @if(session('status'))<p class="mt-4 rounded-xl bg-green-50 p-3 text-sm text-green-700">{{ session('status') }}</p>@endif
    @if($errors->any())<div class="mt-4 rounded-xl bg-red-50 p-3 text-sm text-red-700">{{ $errors->first() }}</div>@endif

    <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
        @csrf
        <div>
            <label for="email" class="mb-1 block text-sm font-medium text-[#27213A]">Email address</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="w-full rounded-xl border-gray-200 focus:border-[#6D28D9] focus:ring-[#6D28D9]">
        </div>
        <button class="w-full rounded-xl bg-[#6D28D9] px-4 py-3 text-sm font-semibold text-white hover:bg-[#4C1D95]">Send reset link</button>
        <a href="{{ route('login') }}" class="block text-center text-sm text-[#6D28D9]">Back to sign in</a>
    </form>
</div>
@endsection

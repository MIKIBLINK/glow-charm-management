@extends('layouts.auth')

@section('content')
<div class="mx-auto max-w-md rounded-3xl border border-gray-100 bg-white p-7 shadow-sm sm:p-9">
    <h1 class="font-serif text-2xl font-bold text-[#27213A]">Choose a new password</h1>
    @if($errors->any())<div class="mt-4 rounded-xl bg-red-50 p-3 text-sm text-red-700">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('password.store') }}" class="mt-6 space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div>
            <label for="email" class="mb-1 block text-sm font-medium text-[#27213A]">Email address</label>
            <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required autocomplete="email" class="w-full rounded-xl border-gray-200 focus:border-[#6D28D9] focus:ring-[#6D28D9]">
        </div>
        <div>
            <label for="password" class="mb-1 block text-sm font-medium text-[#27213A]">New password</label>
            <input id="password" name="password" type="password" required autocomplete="new-password" class="w-full rounded-xl border-gray-200 focus:border-[#6D28D9] focus:ring-[#6D28D9]">
        </div>
        <div>
            <label for="password_confirmation" class="mb-1 block text-sm font-medium text-[#27213A]">Confirm password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="w-full rounded-xl border-gray-200 focus:border-[#6D28D9] focus:ring-[#6D28D9]">
        </div>
        <button class="w-full rounded-xl bg-[#6D28D9] px-4 py-3 text-sm font-semibold text-white hover:bg-[#4C1D95]">Update password</button>
    </form>
</div>
@endsection

@extends(auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->user()->isStaff() ? 'layouts.staff' : 'layouts.customer'))

@section('header_title', 'Profile & Account Settings')

@section('content')
<div class="max-w-4xl space-y-8">
    <!-- Profile Info Form -->
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-gray-100 shadow-sm">
        <h3 class="text-lg font-serif font-bold text-[#27213A] mb-1">Personal Details</h3>
        <p class="text-xs text-[#777184] mb-6">Update your account information and contact number.</p>

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="mt-1.5 block w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-[#6D28D9] focus:border-[#6D28D9]">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="mt-1.5 block w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-[#6D28D9] focus:border-[#6D28D9]">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700">Phone Number</label>
                    <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}"
                           class="mt-1.5 block w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-[#6D28D9] focus:border-[#6D28D9]">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700">Profile Photo</label>
                    <input type="file" name="avatar" accept="image/*"
                           class="mt-1.5 block w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-purple-50 file:text-[#6D28D9] hover:file:bg-purple-100">
                </div>
            </div>

            <div class="flex justify-end pt-3">
                <button type="submit" class="px-5 py-2.5 bg-[#6D28D9] hover:bg-[#4C1D95] text-white text-xs font-semibold uppercase tracking-wider rounded-xl shadow-sm transition-all">
                    Save Changes
                </button>
            </div>
        </form>
    </div>

    <!-- Password Change Form -->
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-gray-100 shadow-sm">
        <h3 class="text-lg font-serif font-bold text-[#27213A] mb-1">Change Password</h3>
        <p class="text-xs text-[#777184] mb-6">Ensure your account is protected with a secure password.</p>

        <form action="{{ route('profile.password') }}" method="POST" class="space-y-5 max-w-xl">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700">Current Password</label>
                <input type="password" name="current_password" required
                       class="mt-1.5 block w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-[#6D28D9] focus:border-[#6D28D9]">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700">New Password</label>
                <input type="password" name="password" required
                       class="mt-1.5 block w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-[#6D28D9] focus:border-[#6D28D9]">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700">Confirm New Password</label>
                <input type="password" name="password_confirmation" required
                       class="mt-1.5 block w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-[#6D28D9] focus:border-[#6D28D9]">
            </div>

            <div class="flex justify-end pt-3">
                <button type="submit" class="px-5 py-2.5 bg-[#27213A] hover:bg-black text-white text-xs font-semibold uppercase tracking-wider rounded-xl shadow-sm transition-all">
                    Update Password
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

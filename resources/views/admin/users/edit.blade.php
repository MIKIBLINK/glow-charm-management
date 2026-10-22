@extends('layouts.admin')

@section('header_title', 'Edit User Account')

@section('content')
<div class="max-w-2xl bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-sm space-y-6">
    <div class="pb-4 border-b border-gray-100">
        <h2 class="text-xl font-serif font-bold text-[#27213A]">Edit Account: {{ $user->name }}</h2>
        <p class="text-xs text-[#777184]">Modify user permissions, profile credentials, or status.</p>
    </div>

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Full Name</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                   class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-[#6D28D9]">
        </div>

        <label id="pos-access-row" @if($user->role !== 'staff') hidden @endif class="flex items-start gap-3 rounded-xl bg-purple-50 p-4 text-sm text-purple-950">
            <input type="checkbox" name="can_access_pos" value="1" @checked(old('can_access_pos', $user->can_access_pos)) class="mt-1 rounded border-purple-300 text-purple-700">
            <span><strong>Cashier access</strong><span class="block text-xs text-purple-700">Allows this staff account to use the internal POS.</span></span>
        </label>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Email Address</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                   class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-[#6D28D9]">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Phone Number</label>
            <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}"
                   class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-[#6D28D9]">
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Role</label>
                <select name="role" id="account-role" required class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-[#6D28D9]">
                    <option value="customer" {{ $user->role === 'customer' ? 'selected' : '' }}>Client (Customer)</option>
                    <option value="staff" {{ $user->role === 'staff' ? 'selected' : '' }}>Staff / Specialist</option>
                    <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Administrator</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Status</label>
                <select name="status" required class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-[#6D28D9]">
                    <option value="active" {{ $user->status === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ $user->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">New Password (Leave blank to keep unchanged)</label>
            <input type="password" name="password"
                   class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-[#6D28D9]">
        </div>

        <div class="pt-4 flex items-center justify-end space-x-3">
            <a href="{{ route('admin.users.index') }}" class="px-5 py-2.5 text-xs font-semibold text-gray-500 hover:text-gray-800">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2.5 bg-[#6D28D9] hover:bg-[#4C1D95] text-white text-xs font-semibold uppercase tracking-wider rounded-xl shadow-sm transition-all">
                Save Changes
            </button>
        </div>
    </form>
</div>
<script>const role=document.getElementById('account-role'),access=document.getElementById('pos-access-row');function togglePosAccess(){access.hidden=role.value!=='staff'}role.addEventListener('change',togglePosAccess);togglePosAccess();</script>
@endsection

@extends('layouts.admin')

@section('header_title', 'User & Account Management')

@section('content')
<div class="space-y-6 max-w-7xl">
    <!-- Action Bar -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-xl font-serif font-bold text-[#27213A]">User Directory</h2>
            <p class="text-xs text-[#777184]">Manage administrator, staff, and customer accounts.</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="px-5 py-2.5 bg-[#6D28D9] hover:bg-[#4C1D95] text-white rounded-xl text-xs font-semibold uppercase tracking-wider shadow-sm transition-all flex items-center gap-2">
            <span>+ Add New User</span>
        </a>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-5 rounded-3xl border border-gray-100 shadow-sm">
        <form action="{{ route('admin.users.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center text-xs">
            <div class="md:col-span-5">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, email, or phone..."
                       class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
            </div>

            <div class="md:col-span-3">
                <select name="role" class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
                    <option value="">All Roles</option>
                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Administrator</option>
                    <option value="staff" {{ request('role') == 'staff' ? 'selected' : '' }}>Staff / Specialist</option>
                    <option value="customer" {{ request('role') == 'customer' ? 'selected' : '' }}>Client</option>
                </select>
            </div>

            <div class="md:col-span-3">
                <select name="status" class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <div class="md:col-span-1">
                <button type="submit" class="w-full py-2.5 bg-[#27213A] text-white rounded-xl font-semibold uppercase text-[10px] tracking-wider hover:bg-black transition-colors">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#FAF9FC] border-b border-gray-100 text-gray-500 uppercase font-semibold">
                    <tr>
                        <th class="py-4 px-6">User</th>
                        <th class="py-4 px-6">Email Address</th>
                        <th class="py-4 px-6">Phone</th>
                        <th class="py-4 px-6">Role</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($users as $user)
                        <tr class="hover:bg-purple-50/20 transition-colors">
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 rounded-full bg-purple-100 text-[#6D28D9] flex items-center justify-center font-bold text-xs">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <span class="font-bold text-[#27213A]">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-6 text-gray-600 font-mono">{{ $user->email }}</td>
                            <td class="py-4 px-6 text-gray-600">{{ $user->phone ?? '—' }}</td>
                            <td class="py-4 px-6">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase
                                    {{ $user->isAdmin() ? 'bg-purple-100 text-[#6D28D9]' : ($user->isStaff() ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-700') }}">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $user->status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                    {{ $user->status }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right space-x-2">
                                <a href="{{ route('admin.users.edit', $user->id) }}" class="text-[#6D28D9] hover:underline font-semibold">
                                    Edit
                                </a>
                                @if($user->id !== auth()->id())
                                    <form action="{{ route('admin.users.toggleStatus', $user->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="text-xs {{ $user->status === 'active' ? 'text-rose-600 hover:text-rose-800' : 'text-emerald-600 hover:text-emerald-800' }} font-semibold ml-2">
                                            {{ $user->status === 'active' ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-gray-400">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $users->links() }}
    </div>
</div>
@endsection

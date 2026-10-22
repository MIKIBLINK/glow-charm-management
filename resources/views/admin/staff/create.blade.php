@extends('layouts.admin')

@section('header_title', 'Create Staff Profile')

@section('content')
<div class="max-w-2xl bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-sm space-y-6">
    <div class="pb-4 border-b border-gray-100">
        <h2 class="text-xl font-serif font-bold text-[#27213A]">New Practitioner Profile</h2>
        <p class="text-xs text-[#777184]">Link an existing user account to a specialist profile and assign eligible treatments.</p>
    </div>

    <form action="{{ route('admin.staff.store') }}" method="POST" class="space-y-5">
        @csrf

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Select User Account (Role: Staff)</label>
            <select name="user_id" required class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-[#6D28D9]">
                <option value="">-- Choose Staff User --</option>
                @foreach($availableUsers as $u)
                    <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Professional Title</label>
            <input type="text" name="title" value="{{ old('title', 'Senior Aesthetic Specialist') }}" required
                   class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-[#6D28D9]">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Qualifications & Certifications</label>
            <input type="text" name="qualification" value="{{ old('qualification') }}" placeholder="Enter a verified qualification (optional)"
                   class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-[#6D28D9]">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Bio / Profile Summary</label>
            <textarea name="bio" rows="3" placeholder="Brief summary of clinical expertise..."
                      class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-[#6D28D9]"></textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-2">Assign Eligible Services / Treatments</label>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-48 overflow-y-auto p-3 border border-gray-200 rounded-xl text-xs">
                @foreach($services as $svc)
                    <label class="flex items-center space-x-2 p-1.5 hover:bg-purple-50 rounded-lg cursor-pointer">
                        <input type="checkbox" name="services[]" value="{{ $svc->id }}" class="text-[#6D28D9] focus:ring-[#6D28D9] rounded">
                        <span>{{ $svc->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="flex items-center">
            <input type="checkbox" name="is_available" id="is_available" value="1" checked
                   class="h-4 w-4 text-[#6D28D9] focus:ring-[#6D28D9] border-gray-300 rounded">
            <label for="is_available" class="ml-2 block text-xs text-gray-700">Available for online appointment bookings</label>
        </div>

        <div class="pt-4 flex items-center justify-end space-x-3">
            <a href="{{ route('admin.staff.index') }}" class="px-5 py-2.5 text-xs font-semibold text-gray-500 hover:text-gray-800">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2.5 bg-[#6D28D9] hover:bg-[#4C1D95] text-white text-xs font-semibold uppercase tracking-wider rounded-xl shadow-sm transition-all">
                Save Staff Profile
            </button>
        </div>
    </form>
</div>
@endsection

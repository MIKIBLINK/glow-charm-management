@extends('layouts.admin')

@section('header_title', 'Edit Staff Profile')

@section('content')
<div class="max-w-2xl bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-sm space-y-6">
    <div class="pb-4 border-b border-gray-100">
        <h2 class="text-xl font-serif font-bold text-[#27213A]">Edit Profile: {{ $staff->name }}</h2>
        <p class="text-xs text-[#777184]">Update professional title, qualification, and assigned treatments.</p>
    </div>

    <form action="{{ route('admin.staff.update', $staff->id) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Professional Title</label>
            <input type="text" name="title" value="{{ old('title', $staff->title) }}" required
                   class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-[#6D28D9]">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Qualifications & Certifications</label>
            <input type="text" name="qualification" value="{{ old('qualification', $staff->qualification) }}"
                   class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-[#6D28D9]">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Bio / Profile Summary</label>
            <textarea name="bio" rows="3"
                      class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-[#6D28D9]">{{ old('bio', $staff->bio) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-2">Assign Eligible Services / Treatments</label>
            @php $assignedIds = $staff->services->pluck('id')->toArray(); @endphp
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-48 overflow-y-auto p-3 border border-gray-200 rounded-xl text-xs">
                @foreach($services as $svc)
                    <label class="flex items-center space-x-2 p-1.5 hover:bg-purple-50 rounded-lg cursor-pointer">
                        <input type="checkbox" name="services[]" value="{{ $svc->id }}" {{ in_array($svc->id, $assignedIds) ? 'checked' : '' }}
                               class="text-[#6D28D9] focus:ring-[#6D28D9] rounded">
                        <span>{{ $svc->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="flex items-center">
            <input type="checkbox" name="is_available" id="is_available" value="1" {{ $staff->is_available ? 'checked' : '' }}
                   class="h-4 w-4 text-[#6D28D9] focus:ring-[#6D28D9] border-gray-300 rounded">
            <label for="is_available" class="ml-2 block text-xs text-gray-700">Available for online appointment bookings</label>
        </div>

        <div class="pt-4 flex items-center justify-end space-x-3">
            <a href="{{ route('admin.staff.index') }}" class="px-5 py-2.5 text-xs font-semibold text-gray-500 hover:text-gray-800">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2.5 bg-[#6D28D9] hover:bg-[#4C1D95] text-white text-xs font-semibold uppercase tracking-wider rounded-xl shadow-sm transition-all">
                Save Changes
            </button>
        </div>
    </form>
</div>
@endsection

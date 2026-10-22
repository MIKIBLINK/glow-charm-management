@extends('layouts.admin')

@section('header_title', 'Edit Clinical Treatment')

@section('content')
<div class="max-w-3xl bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-sm space-y-6">
    <div class="pb-4 border-b border-gray-100">
        <h2 class="text-xl font-serif font-bold text-[#27213A]">Edit Protocol: {{ $service->name }}</h2>
        <p class="text-xs text-[#777184]">Modify pricing, service duration, description, and assigned practitioners.</p>
    </div>

    <form action="{{ route('admin.services.update', $service->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="col-span-full sm:col-span-1">
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Service Category</label>
                <select name="category_id" required class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-[#6D28D9]">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $service->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-span-full sm:col-span-1">
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Treatment Name</label>
                <input type="text" name="name" value="{{ old('name', $service->name) }}" required
                       class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-[#6D28D9]">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Duration (Minutes)</label>
                <input type="number" name="duration_minutes" value="{{ old('duration_minutes', $service->duration_minutes) }}" min="15" max="480" step="15" required
                       class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-[#6D28D9]">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Price ($ USD)</label>
                <input type="number" name="price" value="{{ old('price', $service->price) }}" min="0" step="0.01" required
                       class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-[#6D28D9]">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Full Clinical Description</label>
            <textarea name="description" rows="4"
                      class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-[#6D28D9]">{{ old('description', $service->description) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Replace Cover Image</label>
            @if($service->image_path)
                <div class="mb-2 w-20 h-20 rounded-xl overflow-hidden border border-gray-200">
                    <img src="{{ asset('storage/' . $service->image_path) }}" alt="{{ $service->name }}" class="w-full h-full object-cover">
                </div>
            @endif
            <input type="file" name="image" accept="image/*"
                   class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-purple-50 file:text-[#6D28D9]">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-2">Assign Authorized Specialists</label>
            @php $assignedStaff = $service->staffProfiles->pluck('id')->toArray(); @endphp
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-48 overflow-y-auto p-3 border border-gray-200 rounded-xl text-xs">
                @foreach($staffMembers as $staff)
                    <label class="flex items-center space-x-2 p-1.5 hover:bg-purple-50 rounded-lg cursor-pointer">
                        <input type="checkbox" name="staff[]" value="{{ $staff->id }}" {{ in_array($staff->id, $assignedStaff) ? 'checked' : '' }}
                               class="text-[#6D28D9] focus:ring-[#6D28D9] rounded">
                        <span>{{ $staff->name }} ({{ $staff->title }})</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="flex items-center space-x-6 text-xs">
            <label class="flex items-center cursor-pointer">
                <input type="checkbox" name="is_active" value="1" {{ $service->is_active ? 'checked' : '' }} class="text-[#6D28D9] focus:ring-[#6D28D9] rounded">
                <span class="ml-2 font-medium text-gray-700">Active (Publicly Bookable)</span>
            </label>

            <label class="flex items-center cursor-pointer">
                <input type="checkbox" name="is_featured" value="1" {{ $service->is_featured ? 'checked' : '' }} class="text-[#6D28D9] focus:ring-[#6D28D9] rounded">
                <span class="ml-2 font-medium text-gray-700">Feature on Homepage</span>
            </label>
        </div>

        <div class="pt-4 flex items-center justify-end space-x-3">
            <a href="{{ route('admin.services.index') }}" class="px-5 py-2.5 text-xs font-semibold text-gray-500 hover:text-gray-800">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2.5 bg-[#6D28D9] hover:bg-[#4C1D95] text-white text-xs font-semibold uppercase tracking-wider rounded-xl shadow-sm transition-all">
                Update Treatment
            </button>
        </div>
    </form>
</div>
@endsection

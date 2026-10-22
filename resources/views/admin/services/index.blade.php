@extends('layouts.admin')

@section('header_title', 'Services & Clinical Treatments')

@section('content')
<div class="space-y-6 max-w-7xl">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-xl font-serif font-bold text-[#27213A]">Treatment Catalog</h2>
            <p class="text-xs text-[#777184]">Create and manage service details, pricing, and practitioner assignments.</p>
        </div>
        <a href="{{ route('admin.services.create') }}" class="px-5 py-2.5 bg-[#6D28D9] hover:bg-[#4C1D95] text-white rounded-xl text-xs font-semibold uppercase tracking-wider shadow-sm transition-all flex items-center gap-2">
            <span>+ Create New Treatment</span>
        </a>
    </div>

    <!-- Filters -->
    <div class="bg-white p-5 rounded-3xl border border-gray-100 shadow-sm">
        <form action="{{ route('admin.services.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center text-xs">
            <div class="md:col-span-5">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search treatments..."
                       class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
            </div>

            <div class="md:col-span-4">
                <select name="category_id" class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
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

    <!-- Table -->
    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#FAF9FC] border-b border-gray-100 text-gray-500 uppercase font-semibold">
                    <tr>
                        <th class="py-4 px-6">Treatment</th>
                        <th class="py-4 px-6">Category</th>
                        <th class="py-4 px-6">Duration</th>
                        <th class="py-4 px-6">Price</th>
                        <th class="py-4 px-6">Specialists</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($services as $svc)
                        <tr class="hover:bg-purple-50/20 transition-colors">
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 rounded-xl bg-purple-50 overflow-hidden flex-shrink-0 flex items-center justify-center">
                                        @if($svc->image_path)
                                            <img src="{{ asset('storage/' . $svc->image_path) }}" alt="{{ $svc->name }}" class="w-full h-full object-cover">
                                        @else
                                            <span class="font-serif font-bold text-[#6D28D9]">{{ substr($svc->name, 0, 1) }}</span>
                                        @endif
                                    </div>
                                    <div>
                                        <span class="font-bold text-[#27213A] block text-sm">{{ $svc->name }}</span>
                                        @if($svc->is_featured)
                                            <span class="text-[9px] uppercase font-bold text-amber-600 bg-amber-50 px-1.5 py-0.5 rounded">Featured</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6 text-gray-600">{{ $svc->category?->name ?? '—' }}</td>
                            <td class="py-4 px-6 text-gray-700 font-medium">{{ $svc->duration_minutes }} mins</td>
                            <td class="py-4 px-6 font-serif font-bold text-[#6D28D9] text-sm">${{ number_format($svc->price, 2) }}</td>
                            <td class="py-4 px-6 text-gray-600">{{ $svc->staffProfiles->count() }} practitioner(s)</td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $svc->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-500' }}">
                                    {{ $svc->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right space-x-2">
                                <a href="{{ route('admin.services.edit', $svc->id) }}" class="text-[#6D28D9] hover:underline font-semibold text-xs">
                                    Edit
                                </a>
                                <form action="{{ route('admin.services.toggleStatus', $svc->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-xs {{ $svc->is_active ? 'text-gray-400 hover:text-gray-600' : 'text-emerald-600 hover:text-emerald-800' }} font-semibold ml-2">
                                        {{ $svc->is_active ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-gray-400">No services found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $services->links() }}
    </div>
</div>
@endsection

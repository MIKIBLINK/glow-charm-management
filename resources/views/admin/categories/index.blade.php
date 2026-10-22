@extends('layouts.admin')

@section('header_title', 'Category Management')

@section('content')
<div class="space-y-8 max-w-7xl">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Create Category Form (Left Col) -->
        <div class="lg:col-span-4 bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-sm space-y-4 h-fit">
            <h3 class="font-serif font-bold text-base text-[#27213A]">New Category</h3>
            <p class="text-xs text-[#777184]">Add a category for treatments or skincare products.</p>

            <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4 text-xs">
                @csrf

                <div>
                    <label class="block font-semibold uppercase text-gray-700 tracking-wider mb-1">Category Name</label>
                    <input type="text" name="name" required placeholder="e.g. Clinical Facials, Hydrating Serums"
                           class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
                </div>

                <div>
                    <label class="block font-semibold uppercase text-gray-700 tracking-wider mb-1">Category Type</label>
                    <select name="type" required class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]">
                        <option value="service">Service (Treatments)</option>
                        <option value="product">Product (Skincare Shop)</option>
                    </select>
                </div>

                <div>
                    <label class="block font-semibold uppercase text-gray-700 tracking-wider mb-1">Description (Optional)</label>
                    <textarea name="description" rows="2" placeholder="Brief description..."
                              class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-[#6D28D9]"></textarea>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-2.5 bg-[#6D28D9] hover:bg-[#4C1D95] text-white font-semibold uppercase tracking-wider rounded-xl shadow-sm transition-all text-xs">
                        Create Category
                    </button>
                </div>
            </form>
        </div>

        <!-- Categories Table (Right Col) -->
        <div class="lg:col-span-8 bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <h3 class="font-serif font-bold text-base text-[#27213A]">Configured Categories</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-[#FAF9FC] border-b border-gray-100 text-gray-500 uppercase font-semibold">
                        <tr>
                            <th class="py-4 px-6">Name</th>
                            <th class="py-4 px-6">Type</th>
                            <th class="py-4 px-6">Linked Items</th>
                            <th class="py-4 px-6">Status</th>
                            <th class="py-4 px-6 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($categories as $cat)
                            <tr class="hover:bg-purple-50/20 transition-colors">
                                <td class="py-4 px-6 font-bold text-[#27213A]">{{ $cat->name }}</td>
                                <td class="py-4 px-6">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $cat->type === 'service' ? 'bg-purple-100 text-[#6D28D9]' : 'bg-blue-100 text-blue-700' }}">
                                        {{ ucfirst($cat->type) }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-gray-600 font-medium">
                                    {{ $cat->type === 'service' ? $cat->services_count . ' services' : $cat->products_count . ' products' }}
                                </td>
                                <td class="py-4 px-6">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $cat->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-500' }}">
                                        {{ $cat->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-right space-x-2">
                                    <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this category?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:text-rose-800 font-semibold text-xs">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 text-center text-gray-400">No categories found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-6 border-t border-gray-100">
                {{ $categories->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

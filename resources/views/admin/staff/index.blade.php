@extends('layouts.admin')

@section('header_title', 'Staff Specialists & Practitioners')

@section('content')
<div class="space-y-6 max-w-7xl">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-xl font-serif font-bold text-[#27213A]">Practitioner Directory</h2>
            <p class="text-xs text-[#777184]">Manage staff profiles, assigned services, and working schedules.</p>
        </div>
        <a href="{{ route('admin.staff.create') }}" class="px-5 py-2.5 bg-[#6D28D9] hover:bg-[#4C1D95] text-white rounded-xl text-xs font-semibold uppercase tracking-wider shadow-sm transition-all flex items-center gap-2">
            <span>+ Create Staff Profile</span>
        </a>
    </div>

    <!-- Staff Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($staffMembers as $staff)
            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm flex flex-col justify-between space-y-4">
                <div>
                    <div class="flex items-center space-x-4">
                        <div class="w-14 h-14 rounded-2xl bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-lg font-serif">
                            {{ strtoupper(substr($staff->name, 0, 1)) }}
                        </div>
                        <div>
                            <h3 class="font-serif font-bold text-base text-[#27213A]">{{ $staff->name }}</h3>
                            <span class="text-xs font-semibold text-[#6D28D9] block">{{ $staff->title }}</span>
                            @if($staff->qualification)<span class="text-[11px] text-gray-400">{{ $staff->qualification }}</span>@endif
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t border-gray-50 space-y-2 text-xs">
                        <div>
                            <span class="text-gray-400 text-[10px] uppercase font-bold tracking-wider block">Assigned Treatments ({{ $staff->services->count() }}):</span>
                            <div class="flex flex-wrap gap-1 mt-1">
                                @forelse($staff->services as $svc)
                                    <span class="px-2 py-0.5 rounded-md bg-purple-50 text-[#6D28D9] text-[10px] font-medium">
                                        {{ $svc->name }}
                                    </span>
                                @empty
                                    <span class="text-gray-400 italic text-[11px]">No treatments assigned yet.</span>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-gray-100 flex items-center justify-between text-xs">
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $staff->is_available ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-500' }}">
                        {{ $staff->is_available ? 'Available' : 'Unavailable' }}
                    </span>

                    <div class="space-x-2">
                        <a href="{{ route('admin.staff.schedule', $staff->id) }}" class="text-indigo-600 hover:underline font-semibold text-xs">
                            Hours & Shifts
                        </a>
                        <a href="{{ route('admin.staff.edit', $staff->id) }}" class="text-[#6D28D9] hover:underline font-semibold text-xs">
                            Edit Profile
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-12 bg-white rounded-3xl border border-gray-100 text-gray-400 text-xs">
                No staff profiles created yet.
            </div>
        @endforelse
    </div>

    <div>
        {{ $staffMembers->links() }}
    </div>
</div>
@endsection

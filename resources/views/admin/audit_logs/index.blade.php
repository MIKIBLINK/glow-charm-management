@extends('layouts.admin')

@section('header_title', 'System Audit Logs')

@section('content')
<div class="space-y-6 max-w-7xl">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-xl font-serif font-bold text-[#27213A]">Privileged Audit Trail</h2>
            <p class="text-xs text-[#777184]">Authoritative security log tracking administrative and clinical operations.</p>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#FAF9FC] border-b border-gray-100 text-gray-500 uppercase font-semibold">
                    <tr>
                        <th class="py-4 px-6">Timestamp</th>
                        <th class="py-4 px-6">Actor</th>
                        <th class="py-4 px-6">Action</th>
                        <th class="py-4 px-6">Target Entity</th>
                        <th class="py-4 px-6">IP Address</th>
                        <th class="py-4 px-6">Audit Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($logs as $log)
                        <tr class="hover:bg-purple-50/20 transition-colors">
                            <td class="py-4 px-6 font-mono text-gray-500">{{ $log->created_at->format('M d, Y H:i:s') }}</td>
                            <td class="py-4 px-6 font-bold text-[#27213A]">{{ $log->user?->name ?? 'System' }}</td>
                            <td class="py-4 px-6">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-purple-50 text-[#6D28D9]">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-gray-600 font-mono text-[11px]">
                                {{ class_basename($log->target_type) }} #{{ $log->target_id }}
                            </td>
                            <td class="py-4 px-6 font-mono text-gray-400">{{ $log->ip_address }}</td>
                            <td class="py-4 px-6 text-gray-500 text-[11px]">
                                @if($log->details)
                                    <code class="bg-gray-50 px-2 py-1 rounded block max-w-xs truncate">{{ json_encode($log->details) }}</code>
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-gray-400">No audit logs recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $logs->links() }}
    </div>
</div>
@endsection

@extends('layouts.customer')

@section('header_title', 'In-App Notifications')

@section('content')
<div class="max-w-4xl space-y-6">
    <div class="flex justify-between items-center pb-2">
        <p class="text-xs text-[#777184]">Updates on your appointments, orders, and clinic confirmations.</p>

        @if($notifications->count() > 0)
            <form action="{{ route('customer.notifications.markAllRead') }}" method="POST">
                @csrf
                <button type="submit" class="text-xs font-semibold text-[#6D28D9] hover:underline">
                    Mark All as Read
                </button>
            </form>
        @endif
    </div>

    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm divide-y divide-gray-50 overflow-hidden">
        @forelse($notifications as $notice)
            <div class="p-5 flex items-start justify-between gap-4 {{ $notice->is_read ? 'bg-white' : 'bg-purple-50/40' }} transition-colors">
                <div class="space-y-1">
                    <div class="flex items-center space-x-2">
                        @if(!$notice->is_read)
                            <span class="w-2 h-2 rounded-full bg-[#6D28D9]"></span>
                        @endif
                        <h4 class="font-serif font-bold text-sm text-[#27213A]">{{ $notice->title }}</h4>
                        <span class="text-[10px] text-gray-400 font-medium">• {{ $notice->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-xs text-[#777184] leading-relaxed">{{ $notice->message }}</p>
                </div>

                <div class="flex-shrink-0 flex items-center space-x-2">
                    @if($notice->link)
                        <a href="{{ $notice->link }}" class="px-3 py-1.5 rounded-xl bg-purple-50 text-[#6D28D9] hover:bg-[#6D28D9] hover:text-white text-xs font-semibold transition-all">
                            View
                        </a>
                    @endif
                    @if(!$notice->is_read)
                        <form action="{{ route('customer.notifications.read', $notice->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="p-1.5 text-gray-400 hover:text-gray-700 text-xs" title="Mark read">
                                ✓
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="p-12 text-center text-gray-400 text-xs">
                No notifications right now.
            </div>
        @endforelse
    </div>

    <div>
        {{ $notifications->links() }}
    </div>
</div>
@endsection

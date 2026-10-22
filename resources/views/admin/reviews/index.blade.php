@extends('layouts.admin')

@section('header_title', 'Customer Reviews')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-serif font-bold text-[#27213A]">Customer Reviews</h1>
            <p class="text-sm text-[#777184] mt-1">Review submissions before they appear publicly.</p>
        </div>
        <form method="GET" class="flex gap-2">
            <label for="review-status" class="sr-only">Filter reviews</label>
            <select id="review-status" name="status" class="rounded-xl border-gray-200 text-sm">
                <option value="">All reviews</option>
                <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                <option value="approved" @selected(request('status') === 'approved')>Approved</option>
            </select>
            <button class="rounded-xl bg-[#6D28D9] px-4 py-2 text-sm font-semibold text-white">Filter</button>
        </form>
    </div>

    <div class="space-y-3">
        @forelse($reviews as $review)
            <article class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <strong class="text-sm text-[#27213A]">{{ $review->customer?->name ?? 'Deleted customer' }}</strong>
                            <span class="text-amber-600" aria-label="{{ $review->rating }} out of 5 stars">{{ $review->rating }}/5</span>
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $review->is_approved ? 'bg-green-50 text-green-700' : 'bg-amber-50 text-amber-700' }}">{{ $review->is_approved ? 'Approved' : 'Pending' }}</span>
                        </div>
                        <p class="mt-1 text-xs text-[#777184]">{{ $review->service?->name ?? $review->product?->name ?? 'Unavailable item' }} · {{ $review->created_at->format('M j, Y') }}</p>
                        <p class="mt-3 whitespace-pre-line text-sm text-[#27213A]">{{ $review->comment }}</p>
                    </div>
                    <form method="POST" action="{{ route('admin.reviews.moderate', $review->id) }}">
                        @csrf
                        <input type="hidden" name="is_approved" value="{{ $review->is_approved ? 0 : 1 }}">
                        <button class="rounded-xl border border-purple-200 px-4 py-2 text-xs font-semibold text-[#4C1D95] hover:bg-purple-50">
                            {{ $review->is_approved ? 'Hide review' : 'Approve review' }}
                        </button>
                    </form>
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-gray-200 bg-white p-10 text-center text-sm text-[#777184]">No reviews match this filter.</div>
        @endforelse
    </div>

    {{ $reviews->links() }}
</div>
@endsection

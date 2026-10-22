<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CustomerReviewController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'nullable|exists:services,id',
            'product_id' => 'nullable|exists:products,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:5|max:1000',
        ]);

        if ((empty($validated['service_id']) && empty($validated['product_id']))
            || (!empty($validated['service_id']) && !empty($validated['product_id']))) {
            throw ValidationException::withMessages(['service_id' => 'Choose exactly one item to review.']);
        }

        // Verify eligibility: for service, user must have a completed appointment
        $targetColumn = !empty($validated['service_id']) ? 'service_id' : 'product_id';
        $targetId = $validated[$targetColumn];

        if ($targetColumn === 'service_id') {
            $hasCompleted = Appointment::where('customer_id', Auth::id())
                ->where('service_id', $validated['service_id'])
                ->where('status', 'completed')
                ->exists();

            if (!$hasCompleted && !Auth::user()->isAdmin()) {
                return back()->with('error', 'You can only review services you have received and completed.');
            }
        } else {
            $eligible = Order::where('customer_id', Auth::id())
                ->where('order_status', 'completed')
                ->whereHas('items', fn ($query) => $query->where('product_id', $targetId))
                ->exists();
            if (!$eligible) {
                return back()->with('error', 'You can only review products from completed orders.');
            }
        }

        DB::transaction(function () use ($validated, $targetColumn, $targetId) {
            $lockModel = $targetColumn === 'service_id'
                ? \App\Models\Service::class
                : Product::class;
            $lockModel::whereKey($targetId)->lockForUpdate()->firstOrFail();

            if (Review::where('customer_id', Auth::id())->where($targetColumn, $targetId)->exists()) {
                throw ValidationException::withMessages(['comment' => 'You have already reviewed this item.']);
            }

            Review::create([
                'customer_id' => Auth::id(),
                'service_id' => $validated['service_id'] ?? null,
                'product_id' => $validated['product_id'] ?? null,
                'rating' => $validated['rating'],
                'comment' => $validated['comment'],
                'is_approved' => false,
            ]);
        });

        return back()->with('success', 'Thank you. Your review has been submitted for moderation.');
    }
}

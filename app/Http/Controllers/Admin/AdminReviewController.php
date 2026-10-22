<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminReviewController extends Controller
{
    public function index(Request $request)
    {
        $query = Review::with(['customer', 'service', 'product']);
        if ($request->filled('status')) {
            $query->where('is_approved', $request->status === 'approved');
        }

        $reviews = $query->latest()->paginate(20)->withQueryString();
        return view('admin.reviews.index', compact('reviews'));
    }

    public function moderate(Request $request, int $id)
    {
        $validated = $request->validate(['is_approved' => 'required|boolean']);
        $review = Review::findOrFail($id);
        $review->is_approved = $validated['is_approved'];
        $review->save();

        AuditService::log(Auth::user(), $review->is_approved ? 'approve_review' : 'hide_review', Review::class, $review->id);
        return back()->with('success', $review->is_approved ? 'Review approved.' : 'Review hidden.');
    }
}

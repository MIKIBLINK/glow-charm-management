<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceCatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Service::with('category')->where('is_active', true);

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $sort = $request->get('sort', 'popular');
        switch ($sort) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'duration':
                $query->orderBy('duration_minutes', 'asc');
                break;
            default:
                $query->orderBy('is_featured', 'desc')->orderBy('name', 'asc');
                break;
        }

        $services = $query->paginate(9)->withQueryString();
        $categories = Category::ofType('service')->active()->get();

        return view('public.services.index', compact('services', 'categories'));
    }

    public function show(string $slug)
    {
        $service = Service::with([
            'category',
            'staffProfiles' => fn ($query) => $query->where('is_available', true)
                ->whereHas('user', fn ($userQuery) => $userQuery->where('status', 'active')->where('role', 'staff')),
            'staffProfiles.user',
            'reviews.customer',
        ])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $relatedServices = Service::where('category_id', $service->category_id)
            ->where('id', '!=', $service->id)
            ->where('is_active', true)
            ->take(3)
            ->get();

        return view('public.services.show', compact('service', 'relatedServices'));
    }
}

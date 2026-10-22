<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use App\Models\Service;
use App\Models\StaffProfile;

class HomeController extends Controller
{
    public function index()
    {
        $featuredServices = Service::with('category')
            ->where('is_active', true)
            ->where('is_featured', true)
            ->take(6)
            ->get();

        if ($featuredServices->isEmpty()) {
            $featuredServices = Service::with('category')
                ->where('is_active', true)
                ->take(6)
                ->get();
        }

        $featuredProducts = Product::with('category')
            ->where('is_active', true)
            ->where('is_featured', true)
            ->take(4)
            ->get();

        if ($featuredProducts->isEmpty()) {
            $featuredProducts = Product::with('category')
                ->where('is_active', true)
                ->take(4)
                ->get();
        }

        $serviceCategories = Category::ofType('service')
            ->active()
            ->withCount(['services' => function ($query) {
                $query->where('is_active', true);
            }])
            ->get();

        $specialists = StaffProfile::with('user', 'services')
            ->where('is_available', true)
            ->whereHas('user', fn ($query) => $query->where('status', 'active')->where('role', 'staff'))
            ->take(4)
            ->get();

        $reviews = Review::with(['customer', 'service', 'product'])
            ->where('is_approved', true)
            ->latest()
            ->take(6)
            ->get();

        return view('public.home', compact(
            'featuredServices',
            'featuredProducts',
            'serviceCategories',
            'specialists',
            'reviews'
        ));
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Order;
use App\Models\Product;
use App\Models\Service;
use App\Models\StaffProfile;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today()->toDateString();
        $startOfMonth = Carbon::now()->startOfMonth()->toDateTimeString();

        $stats = [
            'total_customers' => User::where('role', 'customer')->count(),
            'active_staff' => StaffProfile::where('is_available', true)
                ->whereHas('user', fn ($query) => $query->where('status', 'active')->where('role', 'staff'))
                ->count(),
            'active_services' => Service::where('is_active', true)->count(),
            'active_products' => Product::where('is_active', true)->count(),
            
            // Today's appointments
            'today_appointments' => Appointment::where('appointment_date', $today)->count(),
            'pending_appointments' => Appointment::where('status', 'pending')->count(),
            'confirmed_appointments' => Appointment::where('status', 'confirmed')->count(),
            'completed_appointments' => Appointment::where('status', 'completed')->count(),
            'cancelled_appointments' => Appointment::whereIn('status', ['cancelled', 'rejected'])->count(),

            // Financial stats
            'today_sales' => (float) Order::where('payment_status', 'paid')
                ->whereDate('created_at', $today)
                ->sum('total'),
            'month_sales' => (float) Order::where('payment_status', 'paid')
                ->where('created_at', '>=', $startOfMonth)
                ->sum('total'),
            
            // Low stock count
            'low_stock_count' => Product::where('is_active', true)
                ->whereColumn('stock_quantity', '<=', 'low_stock_threshold')
                ->count(),
        ];

        $recentAppointments = Appointment::with(['customer', 'service', 'staffProfile.user'])
            ->latest()
            ->take(6)
            ->get();

        $recentOrders = Order::with(['customer', 'items'])
            ->latest()
            ->take(6)
            ->get();

        $lowStockProducts = Product::with('category')
            ->where('is_active', true)
            ->whereColumn('stock_quantity', '<=', 'low_stock_threshold')
            ->orderBy('stock_quantity', 'asc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentAppointments', 'recentOrders', 'lowStockProducts'));
    }
}

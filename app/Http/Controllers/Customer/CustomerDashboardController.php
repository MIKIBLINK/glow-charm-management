<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class CustomerDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $upcomingAppointment = Appointment::with(['service', 'staffProfile.user'])
            ->where('customer_id', $user->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('appointment_date', '>=', now()->toDateString())
            ->orderBy('appointment_date', 'asc')
            ->orderBy('start_time', 'asc')
            ->first();

        $recentAppointments = Appointment::with(['service', 'staffProfile.user'])
            ->where('customer_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        $recentOrders = Order::with('items')
            ->where('customer_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        $stats = [
            'total_appointments' => Appointment::where('customer_id', $user->id)->count(),
            'completed_treatments' => Appointment::where('customer_id', $user->id)->where('status', 'completed')->count(),
            'total_orders' => Order::where('customer_id', $user->id)->count(),
        ];

        return view('customer.dashboard', compact('user', 'upcomingAppointment', 'recentAppointments', 'recentOrders', 'stats'));
    }
}

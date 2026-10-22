<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class StaffDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $staffProfile = $user->staffProfile;

        if (!$staffProfile) {
            abort(403, 'No staff practitioner profile associated with this account.');
        }

        $today = Carbon::today()->toDateString();

        $todayAppointments = Appointment::with(['service', 'customer'])
            ->where('staff_profile_id', $staffProfile->id)
            ->where('appointment_date', $today)
            ->orderBy('start_time', 'asc')
            ->get();

        $upcomingAppointments = Appointment::with(['service', 'customer'])
            ->where('staff_profile_id', $staffProfile->id)
            ->where('appointment_date', '>', $today)
            ->whereIn('status', ['pending', 'confirmed'])
            ->orderBy('appointment_date', 'asc')
            ->orderBy('start_time', 'asc')
            ->take(5)
            ->get();

        $stats = [
            'today_count' => $todayAppointments->count(),
            'pending_count' => Appointment::where('staff_profile_id', $staffProfile->id)->where('status', 'pending')->count(),
            'completed_count' => Appointment::where('staff_profile_id', $staffProfile->id)->where('status', 'completed')->count(),
            'assigned_services_count' => $staffProfile->services()->count(),
        ];

        return view('staff.dashboard', compact('staffProfile', 'todayAppointments', 'upcomingAppointments', 'stats'));
    }
}

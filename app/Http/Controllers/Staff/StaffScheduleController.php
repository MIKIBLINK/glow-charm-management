<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\StaffAvailability;
use App\Models\StaffUnavailability;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffScheduleController extends Controller
{
    public function index()
    {
        $staffProfile = Auth::user()->staffProfile;
        if (!$staffProfile) abort(403);

        $availabilities = StaffAvailability::where('staff_profile_id', $staffProfile->id)
            ->orderBy('day_of_week')
            ->get();

        $unavailabilities = StaffUnavailability::where('staff_profile_id', $staffProfile->id)
            ->where('end_date', '>=', now()->toDateString())
            ->orderBy('start_date')
            ->get();

        return view('staff.schedule.index', compact('staffProfile', 'availabilities', 'unavailabilities'));
    }

    public function storeLeave(Request $request)
    {
        $staffProfile = Auth::user()->staffProfile;
        if (!$staffProfile) abort(403);

        $validated = $request->validate([
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:255',
        ]);

        StaffUnavailability::create([
            'staff_profile_id' => $staffProfile->id,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'reason' => $validated['reason'],
        ]);

        return back()->with('success', 'Leave request recorded successfully.');
    }
}

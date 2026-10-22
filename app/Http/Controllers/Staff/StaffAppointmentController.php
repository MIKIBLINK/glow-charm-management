<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Services\SchedulingService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffAppointmentController extends Controller
{
    public function __construct(
        protected SchedulingService $schedulingService
    ) {}

    public function index(Request $request)
    {
        $staffProfile = Auth::user()->staffProfile;
        if (!$staffProfile) abort(403);

        $query = Appointment::with(['service', 'customer'])
            ->where('staff_profile_id', $staffProfile->id);

        if ($request->filled('date')) {
            $query->where('appointment_date', $request->date);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $appointments = $query->orderBy('appointment_date', 'desc')
            ->orderBy('start_time', 'asc')
            ->paginate(15)
            ->withQueryString();

        return view('staff.appointments.index', compact('appointments'));
    }

    public function show(int $id)
    {
        $staffProfile = Auth::user()->staffProfile;
        if (!$staffProfile) abort(403);

        $appointment = Appointment::with([
            'service',
            'customer',
            'statusHistories.changedBy',
            'treatmentRecord'
        ])->where('staff_profile_id', $staffProfile->id)
          ->findOrFail($id);

        // Previous treatments of this customer for context
        $customerHistory = Appointment::where('customer_id', $appointment->customer_id)
            ->where('id', '!=', $appointment->id)
            ->where('status', 'completed')
            ->with('service')
            ->latest('appointment_date')
            ->take(3)
            ->get();

        return view('staff.appointments.show', compact('appointment', 'customerHistory'));
    }

    public function updateStatus(Request $request, int $id)
    {
        $staffProfile = Auth::user()->staffProfile;
        if (!$staffProfile) abort(403);

        $appointment = Appointment::where('staff_profile_id', $staffProfile->id)->findOrFail($id);

        $request->validate([
            'status' => 'required|in:checked_in,in_progress,completed,no_show',
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            $this->schedulingService->transitionStatus(
                $appointment,
                $request->status,
                Auth::user(),
                $request->notes
            );

            return back()->with('success', "Appointment status updated to " . ucfirst(str_replace('_', ' ', $request->status)) . ".");
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}

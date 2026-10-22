<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\StaffProfile;
use App\Services\SchedulingService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerAppointmentController extends Controller
{
    public function __construct(
        protected SchedulingService $schedulingService
    ) {}

    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Appointment::with(['service', 'staffProfile.user'])
            ->where('customer_id', $user->id);

        $status = $request->get('status', 'all');
        if ($status === 'upcoming') {
            $query->whereIn('status', ['pending', 'confirmed'])
                  ->where('appointment_date', '>=', now()->toDateString());
        } elseif ($status === 'completed') {
            $query->where('status', 'completed');
        } elseif ($status === 'cancelled') {
            $query->whereIn('status', ['cancelled', 'rejected']);
        }

        $appointments = $query->orderBy('appointment_date', 'desc')
            ->orderBy('start_time', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('customer.appointments.index', compact('appointments', 'status'));
    }

    public function show(int $id)
    {
        $appointment = Appointment::with([
            'service',
            'staffProfile.user',
            'statusHistories.changedBy',
            'treatmentRecord'
        ])->where('customer_id', Auth::id())
          ->findOrFail($id);

        $staffMembers = $appointment->service->staffProfiles()->where('is_available', true)->with('user')->get()
            ->filter(fn (StaffProfile $staff) => $staff->user?->isActive() && $staff->user?->isStaff());

        return view('customer.appointments.show', compact('appointment', 'staffMembers'));
    }

    public function cancel(Request $request, int $id)
    {
        $appointment = Appointment::where('customer_id', Auth::id())->findOrFail($id);

        if (!$appointment->canBeCancelled()) {
            return back()->with('error', 'This appointment cannot be cancelled within the clinic’s configured cancellation window.');
        }

        $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $this->schedulingService->transitionStatus(
            $appointment,
            'cancelled',
            Auth::user(),
            $request->reason
        );

        return back()->with('success', 'Your appointment has been cancelled.');
    }

    public function reschedule(Request $request, int $id)
    {
        $appointment = Appointment::where('customer_id', Auth::id())->findOrFail($id);
        if (!$appointment->canBeRescheduled()) {
            return back()->with('error', 'This appointment is outside the rescheduling window.');
        }

        $validated = $request->validate([
            'appointment_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'staff_profile_id' => 'required|exists:staff_profiles,id',
        ]);

        try {
            $this->schedulingService->rescheduleAppointment(
                $appointment,
                StaffProfile::findOrFail($validated['staff_profile_id']),
                Carbon::parse($validated['appointment_date']),
                $validated['start_time'],
                Auth::user()
            );
        } catch (\InvalidArgumentException $exception) {
            return back()->withErrors(['start_time' => $exception->getMessage()])->withInput();
        }

        return back()->with('success', 'Your appointment has been rescheduled.');
    }
}

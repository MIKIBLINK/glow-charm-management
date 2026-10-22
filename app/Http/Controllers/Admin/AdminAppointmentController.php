<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Service;
use App\Models\StaffProfile;
use App\Services\AuditService;
use App\Services\SchedulingService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAppointmentController extends Controller
{
    public function __construct(
        protected SchedulingService $schedulingService
    ) {}

    public function index(Request $request)
    {
        $query = Appointment::with(['customer', 'service', 'staffProfile.user']);

        if ($request->filled('date')) {
            $query->where('appointment_date', $request->date);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('staff_id')) {
            $query->where('staff_profile_id', $request->staff_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('booking_reference', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($userQ) use ($search) {
                      $userQ->where('name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $appointments = $query->orderBy('appointment_date', 'desc')
            ->orderBy('start_time', 'asc')
            ->paginate(15)
            ->withQueryString();

        $staffMembers = StaffProfile::with('user')->get();

        return view('admin.appointments.index', compact('appointments', 'staffMembers'));
    }

    public function show(int $id)
    {
        $appointment = Appointment::with([
            'customer',
            'service',
            'staffProfile.user',
            'statusHistories.changedBy',
            'treatmentRecord'
        ])->findOrFail($id);

        $staffMembers = StaffProfile::with('user')->where('is_available', true)->get();

        return view('admin.appointments.show', compact('appointment', 'staffMembers'));
    }

    public function updateStatus(Request $request, int $id)
    {
        $appointment = Appointment::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,checked_in,in_progress,completed,cancelled,rejected,no_show',
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            $this->schedulingService->transitionStatus(
                $appointment,
                $validated['status'],
                Auth::user(),
                $validated['notes'] ?? null
            );

            AuditService::log(Auth::user(), 'update_appointment_status', Appointment::class, $appointment->id, [
                'status' => $validated['status'],
                'notes' => $validated['notes'] ?? null,
            ]);

            return back()->with('success', "Appointment status updated to " . ucfirst(str_replace('_', ' ', $validated['status'])) . ".");
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function reschedule(Request $request, int $id)
    {
        $appointment = Appointment::findOrFail($id);

        $validated = $request->validate([
            'appointment_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'staff_profile_id' => 'required|exists:staff_profiles,id',
            'notes' => 'nullable|string|max:500',
        ]);

        $staff = StaffProfile::findOrFail($validated['staff_profile_id']);
        try {
            $appointment = $this->schedulingService->rescheduleAppointment(
                $appointment,
                $staff,
                Carbon::parse($validated['appointment_date']),
                $validated['start_time'],
                Auth::user()
            );
        } catch (\InvalidArgumentException $exception) {
            return back()->withErrors(['start_time' => $exception->getMessage()])->withInput();
        }

        AuditService::log(Auth::user(), 'reschedule_appointment', Appointment::class, $appointment->id, [
            'new_date' => $appointment->appointment_date->format('Y-m-d'),
            'new_time' => $appointment->start_time,
        ]);

        return back()->with('success', 'Appointment rescheduled successfully.');
    }
}

<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Service;
use App\Models\StaffProfile;
use App\Services\SchedulingService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function __construct(
        protected SchedulingService $schedulingService
    ) {}

    /**
     * Show the booking wizard.
     */
    public function create(Request $request)
    {
        $services = Service::where('is_active', true)->with([
            'category',
            'staffProfiles' => fn ($query) => $query->where('is_available', true)
                ->whereHas('user', fn ($userQuery) => $userQuery->where('status', 'active')->where('role', 'staff')),
            'staffProfiles.user',
        ])->get();
        $selectedService = null;

        if ($request->filled('service')) {
            $selectedService = Service::where('slug', $request->service)
                ->where('is_active', true)
                ->first();
        }

        $staffMembers = StaffProfile::with('user', 'services')
            ->where('is_available', true)
            ->whereHas('user', fn ($query) => $query->where('status', 'active')->where('role', 'staff'))
            ->get();

        return view('public.booking.create', compact('services', 'selectedService', 'staffMembers'));
    }

    /**
     * API to fetch available slots for a given date and service/staff.
     */
    public function getSlots(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'date' => 'required|date|after_or_equal:today',
            'staff_id' => 'nullable|exists:staff_profiles,id',
        ]);

        $service = Service::findOrFail($request->service_id);
        $staff = $request->filled('staff_id') ? StaffProfile::findOrFail($request->staff_id) : null;
        $date = Carbon::parse($request->date);

        $slots = $this->schedulingService->getAvailableSlots($service, $staff, $date);

        return response()->json([
            'slots' => $slots,
            'count' => count($slots)
        ]);
    }

    /**
     * Process booking submission.
     */
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('warning', 'Please sign in or create an account to finalize your booking.');
        }
        abort_unless(Auth::user()->isCustomer() && Auth::user()->isActive(), 403);

        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'staff_id' => 'required|exists:staff_profiles,id',
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required|string',
            'customer_notes' => 'nullable|string|max:1000',
        ]);

        $service = Service::where('id', $validated['service_id'])->where('is_active', true)->firstOrFail();
        $staff = StaffProfile::where('id', $validated['staff_id'])->where('is_available', true)->firstOrFail();
        $date = Carbon::parse($validated['date']);

        try {
            $appointment = $this->schedulingService->bookAppointment(
                customer: Auth::user(),
                service: $service,
                staff: $staff,
                appointmentDate: $date,
                startTime: $validated['time'],
                customerNotes: $validated['customer_notes'] ?? null
            );

            return redirect()->route('booking.confirmation', $appointment->booking_reference);
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['booking_error' => $e->getMessage()]);
        }
    }

    /**
     * Confirmation screen for the booked appointment.
     */
    public function confirmation(string $reference)
    {
        $appointment = Appointment::with(['service', 'staffProfile.user', 'customer'])
            ->where('booking_reference', $reference)
            ->firstOrFail();

        // Customer authorization: must be logged in and own the booking or be admin
        if (!Auth::check() || (Auth::id() !== $appointment->customer_id && !Auth::user()->isAdmin())) {
            abort(403);
        }

        return view('public.booking.confirmation', compact('appointment'));
    }
}

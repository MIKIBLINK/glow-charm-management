<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\TreatmentRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffTreatmentController extends Controller
{
    public function store(Request $request, int $appointmentId)
    {
        $staffProfile = Auth::user()->staffProfile;
        if (!$staffProfile) abort(403);

        $appointment = Appointment::where('staff_profile_id', $staffProfile->id)
            ->findOrFail($appointmentId);

        if (!in_array($appointment->status, ['checked_in', 'in_progress', 'completed'], true)) {
            abort(409, 'Treatment notes can only be recorded after check-in.');
        }

        $validated = $request->validate([
            'notes' => 'required|string|max:2000',
            'recommendations' => 'nullable|string|max:1000',
            'consent_obtained' => 'required|accepted',
        ]);

        TreatmentRecord::updateOrCreate(
            ['appointment_id' => $appointment->id],
            [
                'customer_id' => $appointment->customer_id,
                'staff_profile_id' => $staffProfile->id,
                'service_id' => $appointment->service_id,
                'treatment_date' => $appointment->appointment_date,
                'notes' => $validated['notes'],
                'recommendations' => $validated['recommendations'] ?? null,
                'consent_obtained' => $request->boolean('consent_obtained'),
            ]
        );

        return back()->with('success', 'Treatment record saved successfully.');
    }
}

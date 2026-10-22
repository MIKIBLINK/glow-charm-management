<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\AppointmentStatusHistory;
use App\Models\ClinicSetting;
use App\Models\Notification;
use App\Models\Service;
use App\Models\StaffAvailability;
use App\Models\StaffProfile;
use App\Models\StaffUnavailability;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class SchedulingService
{
    /**
     * Generate available time slots for a specific service, optional staff, and date.
     */
    public function getAvailableSlots(Service $service, ?StaffProfile $staff, Carbon $date, ?int $ignoreAppointmentId = null): array
    {
        $bookingHorizon = max(1, (int) ClinicSetting::get('max_booking_ahead_days', config('clinic.max_booking_ahead_days', 60)));
        if ($date->copy()->startOfDay()->gt(now()->copy()->addDays($bookingHorizon)->startOfDay())) {
            return [];
        }
        // Don't allow bookings in the past
        if ($date->copy()->endOfDay()->isPast()) {
            return [];
        }

        if (!$service->is_active || $service->duration_minutes < 1) {
            return [];
        }

        $qualifiedStaff = $staff
            ? collect([$staff->loadMissing('user')])
            : $service->staffProfiles()->where('is_available', true)->with('user')->get();

        if ($qualifiedStaff->isEmpty()) {
            return [];
        }

        $allSlots = [];

        foreach ($qualifiedStaff as $practitioner) {
            if (!$practitioner->is_available || !$practitioner->user || !$practitioner->user->isActive()
                || !$practitioner->user->isStaff() || !$service->staffProfiles()->whereKey($practitioner->id)->exists()) {
                continue;
            }

            $slots = $this->getPractitionerSlotsForDate($service, $practitioner, $date, $ignoreAppointmentId);
            foreach ($slots as $slot) {
                $timeKey = $slot['time'];
                if (!isset($allSlots[$timeKey])) {
                    $allSlots[$timeKey] = [
                        'time' => $timeKey,
                        'formatted_time' => Carbon::parse($timeKey)->format('h:i A'),
                        'available_staff' => []
                    ];
                }
                $allSlots[$timeKey]['available_staff'][] = [
                    'id' => $practitioner->id,
                    'name' => $practitioner->name,
                    'title' => $practitioner->title,
                ];
            }
        }

        ksort($allSlots);
        return array_values($allSlots);
    }

    /**
     * Get slots for a single practitioner on a given date.
     */
    protected function getPractitionerSlotsForDate(Service $service, StaffProfile $practitioner, Carbon $date, ?int $ignoreAppointmentId = null): array
    {
        // Check if on leave
        $isUnavailable = StaffUnavailability::where('staff_profile_id', $practitioner->id)
            ->where('start_date', '<=', $date->format('Y-m-d'))
            ->where('end_date', '>=', $date->format('Y-m-d'))
            ->exists();

        if ($isUnavailable) {
            return [];
        }

        $dayOfWeek = $date->dayOfWeek; // 0 (Sun) to 6 (Sat)
        $availability = StaffAvailability::where('staff_profile_id', $practitioner->id)
            ->where('day_of_week', $dayOfWeek)
            ->first();

        if (!$availability || !$availability->is_working) {
            return [];
        }

        $clinicOpen = ClinicSetting::get('opening_time', '09:00');
        $clinicClose = ClinicSetting::get('closing_time', '18:00');
        $slotStep = max(5, (int) ClinicSetting::get('slot_interval_minutes', 30));
        $durationMinutes = $service->duration_minutes;

        $workStart = max($availability->start_time, $clinicOpen);
        $workEnd = min($availability->end_time, $clinicClose);

        $startTime = Carbon::parse($date->format('Y-m-d') . ' ' . $workStart);
        $endTime = Carbon::parse($date->format('Y-m-d') . ' ' . $workEnd);

        // Fetch practitioner's existing appointments on this date
        $existingAppointments = Appointment::where('staff_profile_id', $practitioner->id)
            ->where('appointment_date', $date->format('Y-m-d'))
            ->when($ignoreAppointmentId, fn ($query) => $query->where('id', '!=', $ignoreAppointmentId))
            ->whereNotIn('status', ['cancelled', 'rejected'])
            ->get();

        $slots = [];
        $current = $startTime->copy();

        while ($current->copy()->addMinutes($durationMinutes)->lte($endTime)) {
            $slotStart = $current->copy();
            $slotEnd = $current->copy()->addMinutes($durationMinutes);

            // Cannot book in the past today with lead time
            $leadTimeHours = max(0, (int) ClinicSetting::get('min_lead_time_hours', 2));
            if ($slotStart->lte(now()->copy()->addHours($leadTimeHours))) {
                $current->addMinutes($slotStep);
                continue;
            }

            // Check staff break time if set
            if ($availability->break_start && $availability->break_end) {
                $breakStart = Carbon::parse($date->format('Y-m-d') . ' ' . $availability->break_start);
                $breakEnd = Carbon::parse($date->format('Y-m-d') . ' ' . $availability->break_end);
                if ($slotStart->lt($breakEnd) && $slotEnd->gt($breakStart)) {
                    $current->addMinutes($slotStep);
                    continue;
                }
            }

            // Check overlap with existing appointments: [start, end)
            $hasOverlap = false;
            foreach ($existingAppointments as $apt) {
                $aptStart = Carbon::parse($date->format('Y-m-d') . ' ' . $apt->start_time);
                $aptEnd = Carbon::parse($date->format('Y-m-d') . ' ' . $apt->end_time);

                if ($slotStart->lt($aptEnd) && $slotEnd->gt($aptStart)) {
                    $hasOverlap = true;
                    break;
                }
            }

            if (!$hasOverlap) {
                $slots[] = [
                    'time' => $slotStart->format('H:i'),
                ];
            }

            $current->addMinutes($slotStep);
        }

        return $slots;
    }

    public function rescheduleAppointment(Appointment $appointment, StaffProfile $staff, Carbon $date, string $startTime, User $actor): Appointment
    {
        return DB::transaction(function () use ($appointment, $staff, $date, $startTime, $actor) {
            $appointment = Appointment::whereKey($appointment->id)->lockForUpdate()->firstOrFail();
            if (!in_array($appointment->status, ['pending', 'confirmed'], true)) {
                throw new InvalidArgumentException('This appointment can no longer be rescheduled.');
            }

            $lockedStaff = StaffProfile::with('user')->lockForUpdate()->findOrFail($staff->id);
            $service = Service::lockForUpdate()->findOrFail($appointment->service_id);
            $date = $date->copy()->startOfDay();
            $time = Carbon::createFromFormat('!H:i', $startTime);
            if ($time->format('H:i') !== $startTime || !$service->is_active || !$lockedStaff->is_available
                || !$lockedStaff->user?->isActive() || !$lockedStaff->user?->isStaff()
                || !$service->staffProfiles()->whereKey($lockedStaff->id)->exists()
                || !collect($this->getAvailableSlots($service, $lockedStaff, $date, $appointment->id))->contains('time', $startTime)) {
                throw new InvalidArgumentException('The selected service, practitioner, date, or time is not available.');
            }

            $oldDate = $appointment->appointment_date->format('Y-m-d');
            $oldTime = $appointment->start_time;
            $appointment->staff_profile_id = $lockedStaff->id;
            $appointment->appointment_date = $date->format('Y-m-d');
            $appointment->start_time = $startTime;
            $appointment->end_time = Carbon::parse($date->format('Y-m-d') . ' ' . $startTime)->addMinutes($service->duration_minutes)->format('H:i:s');
            $appointment->duration_minutes = $service->duration_minutes;
            $appointment->price = $service->price;
            $appointment->save();

            AppointmentStatusHistory::create([
                'appointment_id' => $appointment->id,
                'from_status' => $appointment->status,
                'to_status' => $appointment->status,
                'changed_by_user_id' => $actor->id,
                'notes' => "Rescheduled from {$oldDate} {$oldTime} to {$date->format('Y-m-d')} {$startTime}.",
            ]);

            Notification::create([
                'user_id' => $appointment->customer_id,
                'title' => 'Appointment Rescheduled',
                'message' => "Your appointment {$appointment->booking_reference} is now scheduled for {$date->format('M d, Y')} at " . Carbon::parse($startTime)->format('h:i A') . '.',
                'link' => route('customer.appointments.show', $appointment->id, false),
            ]);

            return $appointment;
        });
    }

    /**
     * Book an appointment with concurrency check and transaction protection.
     */
    public function bookAppointment(
        User $customer,
        Service $service,
        StaffProfile $staff,
        Carbon $appointmentDate,
        string $startTime,
        ?string $customerNotes = null
    ): Appointment {
        return DB::transaction(function () use ($customer, $service, $staff, $appointmentDate, $startTime, $customerNotes) {
            // Lock the practitioner row so concurrent booking attempts serialize on databases with row locks.
            $lockedStaff = StaffProfile::with('user')->lockForUpdate()->findOrFail($staff->id);
            $lockedService = Service::lockForUpdate()->findOrFail($service->id);
            $date = $appointmentDate->copy()->startOfDay();
            $time = Carbon::createFromFormat('!H:i', $startTime);

            if ($time->format('H:i') !== $startTime || !$lockedService->is_active
                || $lockedService->duration_minutes < 1 || !$lockedStaff->is_available
                || !$lockedStaff->user?->isActive() || !$lockedStaff->user?->isStaff()
                || !$lockedService->staffProfiles()->whereKey($lockedStaff->id)->exists()) {
                throw new InvalidArgumentException('This service or practitioner is no longer available for booking.');
            }

            $slots = collect($this->getAvailableSlots($lockedService, $lockedStaff, $date));
            if (!$slots->contains('time', $startTime)) {
                throw new InvalidArgumentException('The requested appointment time slot is no longer available. Please select another time.');
            }

            $duration = $lockedService->duration_minutes;
            $endTime = Carbon::parse($date->format('Y-m-d') . ' ' . $startTime)->addMinutes($duration)->format('H:i:s');

            // Strictly check for overlapping appointments for this staff member
            $overlap = Appointment::where('staff_profile_id', $lockedStaff->id)
                ->where('appointment_date', $date->format('Y-m-d'))
                ->whereNotIn('status', ['cancelled', 'rejected'])
                ->where(function ($query) use ($startTime, $endTime) {
                    $query->where('start_time', '<', $endTime)
                          ->where('end_time', '>', $startTime);
                })
                ->lockForUpdate()
                ->exists();

            if ($overlap) {
                throw new InvalidArgumentException('The requested appointment time slot is no longer available. Please select another time.');
            }

            // Generate unique human-readable booking reference
            $bookingRef = 'GC-' . $date->format('ymd') . '-' . strtoupper(Str::random(4));
            while (Appointment::where('booking_reference', $bookingRef)->exists()) {
                $bookingRef = 'GC-' . $date->format('ymd') . '-' . strtoupper(Str::random(4));
            }

            $appointment = Appointment::create([
                'booking_reference' => $bookingRef,
                'customer_id' => $customer->id,
                'staff_profile_id' => $lockedStaff->id,
                'service_id' => $lockedService->id,
                'appointment_date' => $date->format('Y-m-d'),
                'start_time' => $startTime,
                'end_time' => $endTime,
                'duration_minutes' => $duration,
                'price' => $lockedService->price,
                'status' => 'pending',
                'customer_notes' => $customerNotes,
            ]);

            // Record status history
            AppointmentStatusHistory::create([
                'appointment_id' => $appointment->id,
                'from_status' => null,
                'to_status' => 'pending',
                'changed_by_user_id' => $customer->id,
                'notes' => 'Appointment request submitted by customer.',
            ]);

            // In-app notification for customer
            Notification::create([
                'user_id' => $customer->id,
                'title' => 'Appointment Booked',
                'message' => "Your appointment for {$lockedService->name} on {$date->format('M d, Y')} at " . Carbon::parse($startTime)->format('h:i A') . " has been submitted. Reference: {$bookingRef}.",
                'link' => route('customer.appointments.show', $appointment->id, false),
            ]);

            // Notify staff member if assigned
            if ($lockedStaff->user_id) {
                Notification::create([
                    'user_id' => $lockedStaff->user_id,
                    'title' => 'New Appointment Request',
                    'message' => "New appointment booked with you for {$lockedService->name} on {$date->format('M d, Y')} at " . Carbon::parse($startTime)->format('h:i A'),
                    'link' => route('staff.appointments.show', $appointment->id, false),
                ]);
            }

            return $appointment;
        });
    }

    /**
     * Transition appointment status safely according to business rules.
     */
    public function transitionStatus(Appointment $appointment, string $newStatus, User $actor, ?string $notes = null): Appointment
    {
        $allowedTransitions = [
            'pending' => ['confirmed', 'rejected', 'cancelled'],
            'confirmed' => ['checked_in', 'cancelled', 'no_show'],
            'checked_in' => ['in_progress', 'cancelled'],
            'in_progress' => ['completed'],
            'completed' => [],
            'cancelled' => [],
            'rejected' => [],
            'no_show' => [],
        ];

        $appointment = DB::transaction(function () use ($appointment, $newStatus, $actor, $notes, $allowedTransitions) {
            $appointment = Appointment::whereKey($appointment->id)->lockForUpdate()->firstOrFail();
            $currentStatus = $appointment->status;
            if (!in_array($newStatus, $allowedTransitions[$currentStatus] ?? [], true)) {
                throw new InvalidArgumentException("Invalid status transition from '{$currentStatus}' to '{$newStatus}'.");
            }

            $appointment->status = $newStatus;
            if ($newStatus === 'cancelled') {
                $appointment->cancelled_by = $actor->id;
                $appointment->cancellation_reason = $notes;
            }
            if ($notes && ($actor->isAdmin() || $actor->isStaff())) {
                $appointment->internal_notes = ($appointment->internal_notes ? $appointment->internal_notes . "\n" : "") . "[{$actor->name}]: " . $notes;
            }
            $appointment->save();

            AppointmentStatusHistory::create([
                'appointment_id' => $appointment->id,
                'from_status' => $currentStatus,
                'to_status' => $newStatus,
                'changed_by_user_id' => $actor->id,
                'notes' => $notes,
            ]);

            // Notify customer of status change
            Notification::create([
                'user_id' => $appointment->customer_id,
                'title' => 'Appointment Status Updated',
                'message' => "Your appointment {$appointment->booking_reference} status has changed to " . ucfirst(str_replace('_', ' ', $newStatus)) . ".",
                'link' => route('customer.appointments.show', $appointment->id, false),
            ]);

            return $appointment;
        });

        return $appointment;
    }
}

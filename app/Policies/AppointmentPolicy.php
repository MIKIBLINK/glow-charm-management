<?php

namespace App\Policies;

use App\Models\Appointment;
use App\Models\User;

class AppointmentPolicy
{
    public function view(User $user, Appointment $appointment): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isStaff()) {
            return $user->staffProfile && $appointment->staff_profile_id === $user->staffProfile->id;
        }

        return $appointment->customer_id === $user->id;
    }

    public function update(User $user, Appointment $appointment): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isStaff()) {
            return $user->staffProfile && $appointment->staff_profile_id === $user->staffProfile->id;
        }

        return false;
    }

    public function cancel(User $user, Appointment $appointment): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($appointment->customer_id === $user->id) {
            return $appointment->canBeCancelled();
        }

        return false;
    }

    public function reschedule(User $user, Appointment $appointment): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($appointment->customer_id === $user->id) {
            return $appointment->canBeRescheduled();
        }

        return false;
    }
}

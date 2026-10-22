<?php

namespace App\Policies;

use App\Models\TreatmentRecord;
use App\Models\User;

class TreatmentRecordPolicy
{
    public function view(User $user, TreatmentRecord $record): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isStaff()) {
            return $user->staffProfile && $record->staff_profile_id === $user->staffProfile->id;
        }

        // Treatment notes are restricted to clinic staff. Customer-facing aftercare is exposed separately.
        return false;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isStaff();
    }

    public function update(User $user, TreatmentRecord $record): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isStaff() && $user->staffProfile && $record->staff_profile_id === $user->staffProfile->id;
    }
}

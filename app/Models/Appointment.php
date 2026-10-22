<?php

namespace App\Models;

use App\Models\ClinicSetting;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Carbon\Carbon;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_reference',
        'customer_id',
        'staff_profile_id',
        'service_id',
        'appointment_date',
        'start_time',
        'end_time',
        'duration_minutes',
        'price',
        'status',
        'customer_notes',
        'internal_notes',
        'cancellation_reason',
        'cancelled_by',
    ];

    protected $casts = [
        'appointment_date' => 'date',
        'price' => 'decimal:2',
        'duration_minutes' => 'integer',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function staffProfile(): BelongsTo
    {
        return $this->belongsTo(StaffProfile::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(AppointmentStatusHistory::class);
    }

    public function treatmentRecord(): HasOne
    {
        return $this->hasOne(TreatmentRecord::class);
    }

    public function cancelledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function getStartDateTimeAttribute(): Carbon
    {
        return Carbon::parse($this->appointment_date->format('Y-m-d') . ' ' . $this->start_time);
    }

    public function getEndDateTimeAttribute(): Carbon
    {
        return Carbon::parse($this->appointment_date->format('Y-m-d') . ' ' . $this->end_time);
    }

    public function canBeCancelled(): bool
    {
        if (in_array($this->status, ['completed', 'cancelled', 'rejected', 'no_show'])) {
            return false;
        }

        // Must be at least 12 hours before appointment
        $start = $this->getStartDateTimeAttribute();
        return now()->diffInHours($start, false) >= (int) ClinicSetting::get('cancellation_cutoff_hours', 12);
    }

    public function canBeRescheduled(): bool
    {
        return in_array($this->status, ['pending', 'confirmed']) && $this->canBeCancelled();
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'confirmed' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            'pending' => 'bg-amber-100 text-amber-800 border-amber-200',
            'checked_in' => 'bg-blue-100 text-blue-800 border-blue-200',
            'in_progress' => 'bg-purple-100 text-purple-800 border-purple-200',
            'completed' => 'bg-green-100 text-green-800 border-green-200',
            'cancelled' => 'bg-rose-100 text-rose-800 border-rose-200',
            'rejected' => 'bg-gray-100 text-gray-800 border-gray-200',
            'no_show' => 'bg-red-100 text-red-800 border-red-200',
            default => 'bg-gray-100 text-gray-700',
        };
    }
}

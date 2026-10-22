<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\StaffAvailability;
use App\Models\StaffProfile;
use App\Models\StaffUnavailability;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminStaffController extends Controller
{
    public function index()
    {
        $staffMembers = StaffProfile::with(['user', 'services'])->latest()->paginate(15);
        return view('admin.staff.index', compact('staffMembers'));
    }

    public function create()
    {
        // Users with role 'staff' who don't already have a profile
        $availableUsers = User::where('role', 'staff')
            ->doesntHave('staffProfile')
            ->get();

        $services = Service::where('is_active', true)->get();

        return view('admin.staff.create', compact('availableUsers', 'services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'unique:staff_profiles,user_id', Rule::exists('users', 'id')->where('role', 'staff')->where('status', 'active')],
            'title' => 'required|string|max:255',
            'bio' => 'nullable|string|max:1000',
            'qualification' => 'nullable|string|max:255',
            'is_available' => 'boolean',
            'services' => 'nullable|array',
            'services.*' => ['integer', Rule::exists('services', 'id')->where('is_active', true)],
        ]);

        DB::transaction(function () use ($validated, $request) {
            $staff = StaffProfile::create([
                'user_id' => $validated['user_id'],
                'title' => $validated['title'],
                'bio' => $validated['bio'] ?? null,
                'qualification' => $validated['qualification'] ?? null,
                'is_available' => $request->boolean('is_available', true),
            ]);

            if (!empty($validated['services'])) {
                $staff->services()->sync($validated['services']);
            }

            // Create default weekly schedule (Monday-Saturday: 09:00 - 18:00)
            for ($day = 0; $day <= 6; $day++) {
                StaffAvailability::create([
                    'staff_profile_id' => $staff->id,
                    'day_of_week' => $day,
                    'start_time' => '09:00:00',
                    'end_time' => '18:00:00',
                    'break_start' => '12:00:00',
                    'break_end' => '13:00:00',
                    'is_working' => ($day !== 0), // Sunday off by default
                ]);
            }

            AuditService::log(Auth::user(), 'create_staff_profile', StaffProfile::class, $staff->id);
        });

        return redirect()->route('admin.staff.index')->with('success', 'Staff practitioner profile created with default working schedule.');
    }

    public function edit(int $id)
    {
        $staff = StaffProfile::with(['user', 'services', 'availabilities'])->findOrFail($id);
        $services = Service::where('is_active', true)->get();
        return view('admin.staff.edit', compact('staff', 'services'));
    }

    public function update(Request $request, int $id)
    {
        $staff = StaffProfile::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'bio' => 'nullable|string|max:1000',
            'qualification' => 'nullable|string|max:255',
            'is_available' => 'boolean',
            'services' => 'nullable|array',
            'services.*' => ['integer', Rule::exists('services', 'id')->where('is_active', true)],
        ]);

        $staff->update([
            'title' => $validated['title'],
            'bio' => $validated['bio'] ?? null,
            'qualification' => $validated['qualification'] ?? null,
            'is_available' => $request->boolean('is_available', true),
        ]);

        $staff->services()->sync($validated['services'] ?? []);

        AuditService::log(Auth::user(), 'update_staff_profile', StaffProfile::class, $staff->id);

        return redirect()->route('admin.staff.index')->with('success', 'Staff profile updated successfully.');
    }

    public function schedule(int $id)
    {
        $staff = StaffProfile::with(['user', 'availabilities', 'unavailabilities'])->findOrFail($id);
        return view('admin.staff.schedule', compact('staff'));
    }

    public function updateSchedule(Request $request, int $id)
    {
        $staff = StaffProfile::findOrFail($id);
        $days = $request->input('days');
        if (!is_array($days) || array_diff(array_keys($days), range(0, 6))) {
            throw ValidationException::withMessages(['days' => 'Choose valid days of the week.']);
        }

        $rules = ['days' => 'required|array'];
        foreach ($days as $day => $values) {
            if (!is_array($values)) {
                throw ValidationException::withMessages(["days.{$day}" => 'Schedule data is invalid.']);
            }
            $rules["days.{$day}.is_working"] = 'nullable|boolean';
            $rules["days.{$day}.start_time"] = 'required_if:days.' . $day . '.is_working,1|date_format:H:i';
            $rules["days.{$day}.end_time"] = 'required_if:days.' . $day . '.is_working,1|date_format:H:i';
            $rules["days.{$day}.break_start"] = 'nullable|required_with:days.' . $day . '.break_end|date_format:H:i';
            $rules["days.{$day}.break_end"] = 'nullable|required_with:days.' . $day . '.break_start|date_format:H:i';
        }
        $validated = $request->validate($rules);
        $days = $validated['days'];

        foreach ($days as $day => $data) {
            $working = filter_var($data['is_working'] ?? false, FILTER_VALIDATE_BOOLEAN);
            if ($working && $data['end_time'] <= $data['start_time']) {
                throw ValidationException::withMessages(["days.{$day}.end_time" => 'End time must be after start time.']);
            }
            if (!empty($data['break_start']) && ($data['break_start'] < $data['start_time']
                || $data['break_end'] > $data['end_time'] || $data['break_start'] >= $data['break_end'])) {
                throw ValidationException::withMessages(["days.{$day}.break_start" => 'Break times must fall within working hours.']);
            }
        }

        DB::transaction(function () use ($days, $staff) {
            foreach ($days as $day => $data) {
                $working = filter_var($data['is_working'] ?? false, FILTER_VALIDATE_BOOLEAN);
            StaffAvailability::updateOrCreate(
                [
                    'staff_profile_id' => $staff->id,
                    'day_of_week' => (int) $day,
                ],
                [
                    'start_time' => $data['start_time'] ?? '09:00',
                    'end_time' => $data['end_time'] ?? '18:00',
                    'break_start' => $data['break_start'] ?? null,
                    'break_end' => $data['break_end'] ?? null,
                    'is_working' => $working,
                ]
            );
            }
        });

        return back()->with('success', 'Working schedule updated successfully.');
    }
}

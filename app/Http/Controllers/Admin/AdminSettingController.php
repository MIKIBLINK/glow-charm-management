<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClinicSetting;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminSettingController extends Controller
{
    public function index()
    {
        $settings = ClinicSetting::all()->pluck('value', 'key')->toArray();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'clinic_name' => 'required|string|max:255',
            'clinic_phone' => 'nullable|string|max:50',
            'clinic_email' => 'nullable|email|max:255',
            'clinic_address' => 'nullable|string|max:500',
            'opening_time' => 'required|date_format:H:i',
            'closing_time' => 'required|date_format:H:i|after:opening_time',
            'min_lead_time_hours' => 'required|integer|min:1|max:48',
            'cancellation_cutoff_hours' => 'required|integer|min:1|max:72',
            'max_booking_ahead_days' => 'required|integer|min:1|max:365',
            'delivery_fee' => 'required|numeric|min:0|max:10000',
            'pos_max_discount_percent' => 'required|numeric|min:0|max:100',
            'bank_name' => 'nullable|string|max:100',
            'bank_account_name' => 'nullable|string|max:150',
            'bank_account_number' => 'nullable|string|max:50',
            'bank_instructions' => 'nullable|string|max:500',
        ]);

        foreach ($validated as $key => $value) {
            ClinicSetting::set($key, $value);
        }

        AuditService::log(Auth::user(), 'update_settings', ClinicSetting::class, null, $validated);

        return back()->with('success', 'Clinic business settings saved successfully.');
    }
}

<?php

return [
    'name' => env('CLINIC_NAME', 'Glow & Charm Beauty Clinic'),
    'phone' => env('CLINIC_PHONE'),
    'email' => env('CLINIC_EMAIL'),
    'address' => env('CLINIC_ADDRESS'),
    'timezone' => env('APP_TIMEZONE', 'Asia/Phnom_Penh'),
    'currency' => env('CLINIC_CURRENCY', 'USD'),
    'currency_symbol' => env('CLINIC_CURRENCY_SYMBOL', '$'),
    
    // Default clinic working hours
    'opening_time' => '09:00',
    'closing_time' => '18:00',
    'slot_interval_minutes' => 30, // Slot stepping
    
    // Booking parameters
    'min_lead_time_hours' => 2,
    'max_booking_ahead_days' => 60,
    'cancellation_cutoff_hours' => 12,
    
    'delivery_fee' => 0,
    'max_booking_ahead_days' => 60,
];

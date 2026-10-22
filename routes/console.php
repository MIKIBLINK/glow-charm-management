<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Models\Appointment;
use App\Models\Notification;
use App\Services\InventoryService;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('clinic:send-reminders', function () {
    $tomorrow = now()->addDay()->toDateString();
    $appointments = Appointment::where('appointment_date', $tomorrow)
        ->whereIn('status', ['confirmed'])
        ->get();

    $count = 0;
    foreach ($appointments as $apt) {
        Notification::firstOrCreate(
            [
                'user_id' => $apt->customer_id,
                'title' => 'Appointment Reminder for Tomorrow',
            ],
            [
                'message' => "Friendly reminder: your {$apt->service->name} appointment is scheduled for tomorrow at " . \Carbon\Carbon::parse($apt->start_time)->format('h:i A') . ".",
                'link' => route('customer.appointments.show', $apt->id, false),
            ]
        );
        $count++;
    }

    $this->info("Dispatched reminders for {$count} appointments scheduled for tomorrow ({$tomorrow}).");
})->purpose('Send in-app reminder notifications for tomorrow appointments');

Artisan::command('clinic:check-low-stock', function (InventoryService $inventoryService) {
    $lowStockProducts = $inventoryService->getLowStockProducts();
    $this->info("Low stock count: {$lowStockProducts->count()}");
    foreach ($lowStockProducts as $p) {
        $this->line("- [{$p->sku}] {$p->name}: {$p->stock_quantity} remaining (Threshold: {$p->low_stock_threshold})");
    }
})->purpose('Check low stock products');

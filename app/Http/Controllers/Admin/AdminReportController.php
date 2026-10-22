<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Order;
use App\Models\Product;
use App\Models\Service;
use App\Models\StaffProfile;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminReportController extends Controller
{
    public function index(Request $request)
    {
        [$startDate, $endDate] = $this->dateRange($request, true);

        // Appointments by status
        $appointmentsByStatus = Appointment::whereBetween('appointment_date', [$startDate, $endDate])
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // Top services
        $popularServices = Service::withCount(['appointments' => function ($q) use ($startDate, $endDate) {
            $q->whereBetween('appointment_date', [$startDate, $endDate]);
        }])->orderBy('appointments_count', 'desc')->take(5)->get();

        // Staff workload
        $staffWorkload = StaffProfile::with(['user'])->withCount(['appointments' => function ($q) use ($startDate, $endDate) {
            $q->whereBetween('appointment_date', [$startDate, $endDate]);
        }])->get();

        // Sales totals in period
        $totalSales = (float) Order::where('payment_status', 'paid')
            ->whereBetween('created_at', [Carbon::parse($startDate)->startOfDay(), Carbon::parse($endDate)->endOfDay()])
            ->sum('total');

        $totalOrdersCount = Order::whereBetween('created_at', [Carbon::parse($startDate)->startOfDay(), Carbon::parse($endDate)->endOfDay()])->count();

        // Inventory status
        $lowStockCount = Product::where('is_active', true)->whereColumn('stock_quantity', '<=', 'low_stock_threshold')->count();

        return view('admin.reports.index', compact(
            'startDate',
            'endDate',
            'appointmentsByStatus',
            'popularServices',
            'staffWorkload',
            'totalSales',
            'totalOrdersCount',
            'lowStockCount'
        ));
    }

    public function exportAppointments(Request $request): StreamedResponse
    {
        [$startDate, $endDate] = $this->dateRange($request);

        $appointments = Appointment::with(['customer', 'service', 'staffProfile.user'])
            ->whereBetween('appointment_date', [$startDate, $endDate])
            ->orderBy('appointment_date', 'asc')
            ->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"appointments-{$startDate}-to-{$endDate}.csv\"",
        ];

        return response()->stream(function () use ($appointments) {
            $safe = fn ($value) => is_string($value) && preg_match('/^\s*[=+\-@]/', $value) ? "'" . $value : $value;
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Reference', 'Date', 'Start Time', 'Duration (min)', 'Customer', 'Specialist', 'Service', 'Price ($)', 'Status']);

            foreach ($appointments as $apt) {
                fputcsv($file, [
                    $safe($apt->booking_reference),
                    $apt->appointment_date->format('Y-m-d'),
                    $apt->start_time,
                    $apt->duration_minutes,
                    $safe($apt->customer?->name),
                    $safe($apt->staffProfile?->name),
                    $safe($apt->service?->name),
                    number_format($apt->price, 2),
                    $apt->status,
                ]);
            }
            fclose($file);
        }, 200, $headers);
    }

    public function exportSales(Request $request): StreamedResponse
    {
        [$startDate, $endDate] = $this->dateRange($request);

        $orders = Order::with('customer')
            ->whereBetween('created_at', [Carbon::parse($startDate)->startOfDay(), Carbon::parse($endDate)->endOfDay()])
            ->orderBy('created_at', 'desc')
            ->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"sales-{$startDate}-to-{$endDate}.csv\"",
        ];

        return response()->stream(function () use ($orders) {
            $safe = fn ($value) => is_string($value) && preg_match('/^\s*[=+\-@]/', $value) ? "'" . $value : $value;
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Order Number', 'Date', 'Customer', 'Subtotal ($)', 'Delivery ($)', 'Total ($)', 'Fulfillment', 'Payment Method', 'Payment Status', 'Order Status']);

            foreach ($orders as $order) {
                fputcsv($file, [
                    $safe($order->order_number),
                    $order->created_at->format('Y-m-d H:i'),
                    $safe($order->customer?->name),
                    number_format($order->subtotal, 2),
                    number_format($order->delivery_fee, 2),
                    number_format($order->total, 2),
                    $order->fulfillment_type,
                    $order->payment_method,
                    $order->payment_status,
                    $order->order_status,
                ]);
            }
            fclose($file);
        }, 200, $headers);
    }

    private function dateRange(Request $request, bool $currentMonth = false): array
    {
        $dates = $request->validate([
            'start_date' => 'nullable|date_format:Y-m-d',
            'end_date' => 'nullable|date_format:Y-m-d',
        ]);
        $startDate = $dates['start_date'] ?? ($currentMonth
            ? Carbon::now()->startOfMonth()->toDateString()
            : Carbon::now()->subMonths(1)->toDateString());
        $endDate = $dates['end_date'] ?? Carbon::now()->toDateString();

        if ($endDate < $startDate) {
            throw ValidationException::withMessages(['end_date' => 'The end date must be on or after the start date.']);
        }

        return [$startDate, $endDate];
    }
}

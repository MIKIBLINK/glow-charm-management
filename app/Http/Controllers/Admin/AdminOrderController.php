<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\AuditService;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminOrderController extends Controller
{
    public function __construct(
        protected OrderService $orderService
    ) {}

    public function index(Request $request)
    {
        $query = Order::with(['customer', 'items']);

        if ($request->filled('order_status')) {
            $query->where('order_status', $request->order_status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('shipping_name', 'like', "%{$search}%")
                  ->orWhere('shipping_phone', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $orders = $query->latest()->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(int $id)
    {
        $order = Order::with(['customer', 'items.product', 'verifiedBy'])->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, int $id)
    {
        $order = Order::findOrFail($id);

        $validated = $request->validate([
            'order_status' => 'required|in:pending,confirmed,processing,ready_for_pickup,shipped,completed,cancelled',
            'notes' => 'nullable|string|max:500',
        ]);

        try {
            if ($validated['order_status'] === 'cancelled') {
                $this->orderService->cancelOrder($order, Auth::user(), $validated['notes'] ?? 'Cancelled by Admin');
            } else {
                $this->orderService->transitionOrderStatus($order, $validated['order_status'], Auth::user(), $validated['notes'] ?? null);
            }
        } catch (\InvalidArgumentException $exception) {
            return back()->withErrors(['order_status' => $exception->getMessage()]);
        }

        AuditService::log(Auth::user(), 'update_order_status', Order::class, $order->id, [
            'status' => $validated['order_status']
        ]);

        return back()->with('success', "Order status updated to " . ucfirst(str_replace('_', ' ', $validated['order_status'])) . ".");
    }

    public function verifyPayment(Request $request, int $id)
    {
        $order = Order::findOrFail($id);

        $request->validate([
            'notes' => 'nullable|string|max:500',
        ]);

        try {
            $this->orderService->verifyPayment($order, Auth::user(), $request->notes);
        } catch (\InvalidArgumentException $exception) {
            return back()->withErrors(['payment' => $exception->getMessage()]);
        }

        AuditService::log(Auth::user(), 'verify_payment', Order::class, $order->id, [
            'total' => $order->total,
            'payment_reference' => $order->payment_reference,
        ]);

        return back()->with('success', "Payment for order #{$order->order_number} verified successfully.");
    }

    public function receipt(int $id)
    {
        $order = Order::findOrFail($id);
        if ($order->source === 'pos') return redirect()->route('pos.receipt', $order);
        $order = Order::with(['items.product', 'customer'])->findOrFail($id);
        return view('customer.orders.receipt', compact('order'));
    }

    public function paymentProof(int $id)
    {
        $order = Order::findOrFail($id);
        abort_unless($order->payment_method === 'bank_transfer' && $order->payment_proof_path, 404);
        abort_unless(Storage::disk('private')->exists($order->payment_proof_path), 404);

        return Storage::disk('private')->download($order->payment_proof_path, 'payment-proof-' . $order->order_number);
    }
}

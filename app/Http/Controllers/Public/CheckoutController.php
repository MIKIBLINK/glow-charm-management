<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ClinicSetting;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CheckoutController extends Controller
{
    public function __construct(
        protected OrderService $orderService
    ) {}

    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('warning', 'Please sign in or register to complete your order.');
        }
        abort_unless(Auth::user()->isCustomer() && Auth::user()->isActive(), 403);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('warning', 'Your cart is empty.');
        }

        try {
            $calculation = $this->orderService->calculateTotals($cart, 'pickup');
        } catch (\Exception $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }

        $user = Auth::user();
        $deliveryCalculation = $this->orderService->calculateTotals($cart, 'delivery');
        $bankTransferEnabled = filled(ClinicSetting::get('bank_name'))
            && filled(ClinicSetting::get('bank_account_name'))
            && filled(ClinicSetting::get('bank_account_number'));

        return view('public.checkout.index', compact('calculation', 'deliveryCalculation', 'user', 'bankTransferEnabled'));
    }

    public function process(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        abort_unless(Auth::user()->isCustomer() && Auth::user()->isActive(), 403);

        $bankTransferEnabled = filled(ClinicSetting::get('bank_name'))
            && filled(ClinicSetting::get('bank_account_name'))
            && filled(ClinicSetting::get('bank_account_number'));

        $validated = $request->validate([
            'fulfillment_type' => 'required|in:pickup,delivery',
            'shipping_name' => 'required|string|max:255',
            'shipping_phone' => 'required|string|max:30',
            'shipping_address' => 'required_if:fulfillment_type,delivery|nullable|string|max:500',
            'payment_method' => ['required', Rule::in($bankTransferEnabled ? ['cash', 'bank_transfer'] : ['cash'])],
            'payment_reference' => 'nullable|string|max:100',
            // Leave room for multipart overhead under Vercel's request-body limit.
            'payment_proof' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:4096',
            'notes' => 'nullable|string|max:1000',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $paymentProofPath = null;
        if ($request->hasFile('payment_proof')) {
            $paymentProofPath = $request->file('payment_proof')->store('payment_proofs', 'private');
        }

        try {
            $order = $this->orderService->createOrder(
                customer: Auth::user(),
                cartItems: $cart,
                fulfillmentType: $validated['fulfillment_type'],
                shippingData: [
                    'name' => $validated['shipping_name'],
                    'phone' => $validated['shipping_phone'],
                    'address' => $validated['shipping_address'] ?? null,
                ],
                paymentMethod: $validated['payment_method'],
                paymentReference: $validated['payment_reference'] ?? null,
                paymentProofPath: $paymentProofPath,
                notes: $validated['notes'] ?? null
            );

            // Empty cart upon successful order creation
            session()->forget('cart');

            return redirect()->route('customer.orders.show', $order->id)->with('success', "Order #{$order->order_number} has been placed successfully!");
        } catch (\Exception $e) {
            if ($paymentProofPath) {
                Storage::disk('private')->delete($paymentProofPath);
            }
            return back()->withInput()->withErrors(['checkout_error' => $e->getMessage()]);
        }
    }
}

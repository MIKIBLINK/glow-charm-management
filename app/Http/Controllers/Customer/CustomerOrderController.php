<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerOrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('items')
            ->where('customer_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('customer.orders.index', compact('orders'));
    }

    public function show(int $id)
    {
        $order = Order::with(['items.product', 'verifiedBy'])
            ->where('customer_id', Auth::id())
            ->findOrFail($id);

        return view('customer.orders.show', compact('order'));
    }

    public function receipt(int $id)
    {
        $order = Order::with(['items.product', 'customer'])
            ->where('customer_id', Auth::id())
            ->findOrFail($id);

        return view('customer.orders.receipt', compact('order'));
    }
}

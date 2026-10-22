<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\OrderService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(
        protected OrderService $orderService
    ) {}

    public function index()
    {
        $cart = session()->get('cart', []);
        
        try {
            $calculation = $this->orderService->calculateTotals($cart, 'pickup');
        } catch (\Exception $e) {
            $calculation = [
                'items' => [],
                'subtotal' => 0.00,
                'delivery_fee' => 0.00,
                'discount' => 0.00,
                'tax' => 0.00,
                'total' => 0.00,
            ];
            session()->flash('warning', $e->getMessage());
        }

        return view('public.cart.index', compact('calculation', 'cart'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1',
        ]);

        $product = Product::whereKey($request->product_id)->where('is_active', true)->firstOrFail();

        if (!$product->isInStock()) {
            return back()->with('error', 'Sorry, this product is currently out of stock.');
        }

        $cart = session()->get('cart', []);
        $quantity = (int) ($request->quantity ?: 1);

        $currentQty = $cart[$product->id] ?? 0;
        $newQty = $currentQty + $quantity;

        if ($newQty > $product->stock_quantity) {
            return back()->with('error', "Only {$product->stock_quantity} units available in stock.");
        }

        $cart[$product->id] = $newQty;
        session()->put('cart', $cart);

        return back()->with('success', "{$product->name} added to your cart.");
    }

    public function update(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:0',
        ]);

        $cart = session()->get('cart', []);
        $productId = $request->product_id;
        $quantity = (int) $request->quantity;

        if ($quantity <= 0) {
            unset($cart[$productId]);
        } else {
            $product = Product::whereKey($productId)->where('is_active', true)->firstOrFail();
            if ($quantity > $product->stock_quantity) {
                return back()->with('error', "Only {$product->stock_quantity} units available.");
            }
            $cart[$productId] = $quantity;
        }

        session()->put('cart', $cart);
        return back()->with('success', 'Cart updated successfully.');
    }

    public function remove(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
        ]);

        $cart = session()->get('cart', []);
        unset($cart[$request->product_id]);
        session()->put('cart', $cart);

        return back()->with('success', 'Item removed from your cart.');
    }
}

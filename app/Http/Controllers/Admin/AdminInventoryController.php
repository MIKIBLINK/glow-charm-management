<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Services\AuditService;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminInventoryController extends Controller
{
    public function __construct(
        protected InventoryService $inventoryService
    ) {}

    public function index(Request $request)
    {
        $query = InventoryMovement::with(['product', 'user']);

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $movements = $query->latest()->paginate(20)->withQueryString();
        $products = Product::where('is_active', true)->orderBy('name')->get();
        $lowStockProducts = $this->inventoryService->getLowStockProducts();

        return view('admin.inventory.index', compact('movements', 'products', 'lowStockProducts'));
    }

    public function adjust(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity_change' => 'required|integer',
            'type' => 'required|in:received,adjustment,damaged,correction',
            'notes' => 'required|string|max:255',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        try {
            $this->inventoryService->recordMovement(
                product: $product,
                quantityChange: $validated['quantity_change'],
                type: $validated['type'],
                actor: Auth::user(),
                notes: $validated['notes']
            );

            AuditService::log(Auth::user(), 'adjust_inventory', Product::class, $product->id, [
                'change' => $validated['quantity_change'],
                'type' => $validated['type'],
                'notes' => $validated['notes'],
            ]);

            return back()->with('success', "Inventory updated for '{$product->name}'. New stock: {$product->fresh()->stock_quantity}.");
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}

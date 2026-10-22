<?php

namespace App\Http\Controllers\Pos;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Service;
use App\Models\User;
use App\Services\PosSaleService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use InvalidArgumentException;
use Illuminate\Support\Str;

class PosController extends Controller
{
    public function index(Request $request)
    {
        $term = trim((string) $request->query('q', ''));
        $products = Product::active()->when($term, fn ($q) => $q->where(fn ($s) => $s->where('name', 'like', "%{$term}%")->orWhere('sku', 'like', "%{$term}%")))->orderBy('name')->limit(30)->get(['id','name','sku','price','stock_quantity','image_path']);
        $services = Service::active()->when($term, fn ($q) => $q->where('name', 'like', "%{$term}%"))->orderBy('name')->limit(30)->get(['id','name','price','duration_minutes','image_path']);
        $customers = User::where('role', 'customer')->where('status', 'active')
            ->when($request->filled('customer_id'), fn ($q) => $q->orderByRaw('id = ? desc', [(int) $request->query('customer_id')]))
            ->orderBy('name')->limit(200)->get(['id','name','phone','email']);
        return view('pos.index', compact('products', 'services', 'customers', 'term'));
    }

    public function storeCustomer(Request $request)
    {
        $data = $request->validate(['name'=>['required','string','max:255'],'email'=>['required','email','max:255','unique:users,email'],'phone'=>['nullable','string','max:30']]);
        $customer = User::create($data + ['role'=>'customer','status'=>'active','password'=>Str::random(48)]);
        \App\Services\AuditService::log($request->user(), 'pos_customer_created', User::class, $customer->id, ['email'=>$customer->email]);
        return redirect()->route('pos.index', ['customer_id'=>$customer->id])->with('success', 'Customer account created. They can use password reset when email is configured.');
    }

    public function checkout(Request $request, PosSaleService $sales)
    {
        $validated = $request->validate([
            'checkout_token' => ['required','string','size:36'],
            'items' => ['required','json'],
            'discount' => ['nullable','numeric','min:0','max:100000'],
            'customer_id' => ['nullable','integer', Rule::exists('users','id')->where('role','customer')->where('status','active')],
            'walk_in_name' => ['nullable','string','max:150'],
            'walk_in_phone' => ['nullable','string','max:30'],
            'payment_method' => ['required', Rule::in(['cash','bank_transfer'])],
            'cash_received' => ['nullable','numeric','min:0','max:10000000'],
            'payment_reference' => ['nullable','string','max:100'],
            'notes' => ['nullable','string','max:1000'],
        ]);
        $validated['items'] = json_decode($validated['items'], true);
        validator(['items' => $validated['items']], [
            'items' => ['required','array','min:1','max:50'],
            'items.*.type' => ['required', Rule::in(['product','service'])],
            'items.*.id' => ['required','integer','min:1'],
            'items.*.quantity' => ['required','integer','min:1','max:100'],
            'items.*.discount' => ['nullable','numeric','min:0','max:100000'],
        ])->validate();
        if ($validated['payment_method'] === 'cash' && !isset($validated['cash_received'])) return back()->withErrors(['cash_received' => 'Enter the amount received.'])->withInput();
        if ($validated['payment_method'] === 'bank_transfer' && empty($validated['payment_reference'])) return back()->withErrors(['payment_reference' => 'Enter the transfer reference.'])->withInput();
        try {
            $order = $sales->checkout($request->user(), $validated);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['checkout' => $e->getMessage()])->withInput();
        }
        return redirect()->route('pos.receipt', $order)->with('success', 'Sale recorded successfully.');
    }

    public function sales(Request $request)
    {
        $request->validate(['date' => ['nullable','date_format:Y-m-d']]);
        $query = Order::with(['customer','cashier'])->where('source', 'pos')->latest();
        if (!$request->user()->isAdmin()) $query->where('cashier_id', $request->user()->id);
        if ($request->filled('q')) $query->where(fn ($q) => $q->where('order_number','like','%'.$request->q.'%')->orWhere('shipping_name','like','%'.$request->q.'%'));
        if ($request->filled('status')) $query->where('payment_status', $request->string('status'));
        if ($request->filled('date')) $query->whereDate('created_at', $request->date);
        if ($request->user()->isAdmin() && $request->filled('cashier_id')) $query->where('cashier_id', $request->integer('cashier_id'));
        if ($request->filled('customer')) $query->where(fn ($q) => $q->where('shipping_name','like','%'.$request->customer.'%')->orWhereHas('customer',fn ($c) => $c->where('name','like','%'.$request->customer.'%')));
        $sales = $query->paginate(20)->withQueryString();
        $cashiers = $request->user()->isAdmin()
            ? User::whereIn('id', Order::where('source','pos')->whereNotNull('cashier_id')->select('cashier_id'))->orderBy('name')->get(['id','name'])
            : collect();
        return view('pos.sales', compact('sales','cashiers'));
    }

    public function receipt(Request $request, Order $order)
    {
        abort_unless($order->source === 'pos', 404);
        abort_unless($request->user()->isAdmin() || $order->cashier_id === $request->user()->id, 403);
        $order->load(['items','customer','cashier']);
        return view('pos.receipt', compact('order'));
    }

    public function refund(Request $request, Order $order, PosSaleService $sales)
    {
        abort_unless($request->user()->isAdmin(), 403);
        $data = $request->validate(['reason' => ['required','string','max:255']]);
        try { $sales->refund($order, $request->user(), $data['reason']); }
        catch (InvalidArgumentException $e) { return back()->withErrors(['refund' => $e->getMessage()]); }
        return back()->with('success', 'Refund recorded and inventory reconciled.');
    }

    public function report(Request $request)
    {
        abort_unless($request->user()->isAdmin(), 403);
        $request->validate(['date' => ['nullable','date_format:Y-m-d']]);
        $date = $request->input('date', now()->toDateString());
        $base = Order::where('orders.source','pos')->whereDate('orders.created_at',$date);
        $gross = (clone $base)->whereIn('payment_status',['paid','refunded'])->sum('total');
        $refunds = (clone $base)->where('payment_status','refunded')->sum('total');
        $discounts = (clone $base)->sum('discount');
        $net = $gross - $refunds;
        $count = (clone $base)->count();
        $methods = (clone $base)->selectRaw('payment_method, payment_status, COUNT(*) as transactions, SUM(total) as amount')->groupBy('payment_method','payment_status')->get();
        $cashiers = (clone $base)->leftJoin('users','orders.cashier_id','=','users.id')->selectRaw("users.name, COUNT(orders.id) as transactions, SUM(CASE WHEN orders.payment_status IN ('paid','refunded') THEN orders.total ELSE 0 END) as gross")->groupBy('orders.cashier_id','users.name')->get();
        return view('pos.report', compact('date','gross','refunds','net','discounts','count','methods','cashiers'));
    }
}

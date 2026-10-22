@extends(auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.staff')
@section('header_title', 'Point of Sale')
@section('content')
<div class="grid xl:grid-cols-[1fr_400px] gap-5 items-start">
 <section class="space-y-4">
  <form class="flex gap-2"><input name="q" value="{{ $term }}" placeholder="Search product, SKU or treatment" class="flex-1 rounded-xl border-gray-200"><button class="rounded-xl bg-purple-700 px-5 text-white">Search</button></form>
  <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3">
   @foreach($products as $product)
    <button type="button" onclick="addItem('product',{{ $product->id }})" class="text-left rounded-2xl border bg-white p-4 hover:border-purple-400 disabled:opacity-40" @disabled(!$product->stock_quantity)>
     @if($product->image_path)<img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}" class="mb-3 h-28 w-full rounded-xl object-cover">@endif
     <div class="font-semibold">{{ $product->name }}</div><div class="text-xs text-gray-500">{{ $product->sku }} · Stock {{ $product->stock_quantity }}</div><div class="mt-2 font-semibold text-purple-800">${{ number_format($product->price,2) }}</div>
    </button>
   @endforeach
   @foreach($services as $service)
    <button type="button" onclick="addItem('service',{{ $service->id }})" class="text-left rounded-2xl border bg-white p-4 hover:border-purple-400">
     @if($service->image_path)<img src="{{ asset('storage/'.$service->image_path) }}" alt="{{ $service->name }}" class="mb-3 h-28 w-full rounded-xl object-cover">@endif
     <div class="text-[10px] uppercase tracking-wider text-purple-700">Treatment · {{ $service->duration_minutes }} min</div><div class="font-semibold">{{ $service->name }}</div><div class="mt-2 font-semibold text-purple-800">${{ number_format($service->price,2) }}</div>
    </button>
   @endforeach
   @if($products->isEmpty() && $services->isEmpty())<p class="text-sm text-gray-500">No active products or treatments match your search.</p>@endif
  </div>
 </section>
 <section class="rounded-2xl border bg-white p-5 shadow-sm">
  <div class="flex justify-between items-center"><h2 class="text-lg font-semibold">Current sale</h2><a class="text-sm text-purple-700" href="{{ route('pos.sales') }}">Sales history</a></div>
  <details class="mt-3 rounded-xl border border-purple-100 bg-purple-50/50 p-3"><summary class="cursor-pointer text-sm font-medium text-purple-800">Add a customer</summary><form method="POST" action="{{ route('pos.customers.store') }}" class="mt-3 space-y-2">@csrf<input required name="name" placeholder="Customer name" class="w-full rounded-lg border-gray-200 text-sm"><input required type="email" name="email" placeholder="Email for account access" class="w-full rounded-lg border-gray-200 text-sm"><input name="phone" placeholder="Phone (optional)" class="w-full rounded-lg border-gray-200 text-sm"><button class="rounded-lg bg-white px-3 py-2 text-sm text-purple-800 border">Create customer account</button></form></details>
  <div id="cart" class="my-4 space-y-3 text-sm"><p class="text-gray-500">Select products or treatments to begin.</p></div>
  <div class="border-t pt-3 space-y-1 text-sm"><div class="flex justify-between"><span>Subtotal</span><strong id="subtotal">$0.00</strong></div><div class="flex justify-between text-gray-500"><span>Line discounts</span><strong id="line-discounts">− $0.00</strong></div>
   <label class="block pt-2 text-xs font-semibold">Order discount ($)<input id="discount" type="number" min="0" step="0.01" value="0" class="mt-1 w-full rounded-lg border-gray-200"></label>
   <div class="flex justify-between text-base pt-2"><span>Total due</span><strong id="total">$0.00</strong></div></div>
  <form method="POST" action="{{ route('pos.checkout') }}" class="mt-4 space-y-3" id="checkout">@csrf
   <input type="hidden" name="checkout_token" id="token"><input type="hidden" name="items" id="items-json"><input type="hidden" name="discount" id="discount-value">
   <label class="block text-xs font-semibold">Customer (optional)<select name="customer_id" class="mt-1 w-full rounded-lg border-gray-200"><option value="">Walk-in</option>@foreach($customers as $customer)<option value="{{ $customer->id }}" @selected((string)request('customer_id')===(string)$customer->id)>{{ $customer->name }} {{ $customer->phone ? '· '.$customer->phone : '' }}</option>@endforeach</select></label>
   <div class="grid grid-cols-2 gap-2"><input name="walk_in_name" placeholder="Walk-in name" class="rounded-lg border-gray-200 text-sm"><input name="walk_in_phone" placeholder="Phone" class="rounded-lg border-gray-200 text-sm"></div>
   <label class="block text-xs font-semibold">Payment method<select name="payment_method" id="method" class="mt-1 w-full rounded-lg border-gray-200"><option value="cash">Cash</option><option value="bank_transfer">Bank transfer · pending verification</option></select></label>
   <div id="cash-fields"><label class="block text-xs font-semibold">Cash received ($)<input name="cash_received" id="cash" type="number" min="0" step="0.01" class="mt-1 w-full rounded-lg border-gray-200"></label><p class="mt-1 text-sm">Change due: <strong id="change">$0.00</strong></p></div>
   <label id="reference-field" class="hidden block text-xs font-semibold">Transfer reference<input name="payment_reference" class="mt-1 w-full rounded-lg border-gray-200"></label>
   <textarea name="notes" rows="2" placeholder="Sale note (optional)" class="w-full rounded-lg border-gray-200 text-sm"></textarea>
   @if($errors->any())<div class="rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ $errors->first() }}</div>@endif
   <button id="submit" class="w-full rounded-xl bg-purple-700 px-4 py-3 font-semibold text-white disabled:opacity-40" disabled>Complete sale</button>
  </form>
 </section>
</div>
<script>
const catalog={product:@json($products->keyBy('id')->map(fn($x)=>['name'=>$x->name,'price'=>(float)$x->price,'stock'=>$x->stock_quantity])->all()),service:@json($services->keyBy('id')->map(fn($x)=>['name'=>$x->name,'price'=>(float)$x->price,'stock'=>999])->all())};
let cart=[];
function addItem(type,id){const item=catalog[type][id];if(!item)return;const found=cart.find(x=>x.type===type&&x.id===id);if(found){if(type==='product'&&found.quantity>=item.stock)return;found.quantity++}else cart.push({type,id,quantity:1,discount:0});render()}
function render(){const host=document.getElementById('cart');host.innerHTML='';let subtotal=0,lineDiscounts=0;cart.forEach((line,i)=>{const p=catalog[line.type][line.id];const gross=p.price*line.quantity;subtotal+=gross;lineDiscounts+=line.discount;host.insertAdjacentHTML('beforeend',`<div class="border-b pb-2"><div class="flex items-center justify-between gap-2"><div class="min-w-0"><div class="truncate font-medium">${escapeHtml(p.name)}</div><div class="text-xs text-gray-500">$${p.price.toFixed(2)} each</div></div><div class="flex items-center gap-1"><button type="button" onclick="qty(${i},-1)" class="rounded border px-2">−</button><span>${line.quantity}</span><button type="button" onclick="qty(${i},1)" class="rounded border px-2">+</button><button type="button" onclick="removeLine(${i})" class="ml-1 text-red-600">×</button></div></div><label class="mt-1 block text-[11px] text-gray-500">Line discount ($)<input type="number" min="0" max="${gross.toFixed(2)}" step="0.01" value="${line.discount.toFixed(2)}" onchange="lineDiscount(${i},this.value)" class="ml-2 w-24 rounded border-gray-200 px-2 py-1"></label></div>`)});const discount=Number(document.getElementById('discount').value)||0;document.getElementById('subtotal').textContent='$'+subtotal.toFixed(2);document.getElementById('line-discounts').textContent='− $'+lineDiscounts.toFixed(2);document.getElementById('total').textContent='$'+Math.max(0,subtotal-lineDiscounts-discount).toFixed(2);document.getElementById('items-json').value=JSON.stringify(cart);document.getElementById('discount-value').value=discount;document.getElementById('submit').disabled=!cart.length;change()}
function qty(i,d){const line=cart[i],item=catalog[line.type][line.id];line.quantity=Math.max(0,line.quantity+d);if(line.type==='product')line.quantity=Math.min(line.quantity,item.stock);if(!line.quantity)cart.splice(i,1);render()}function removeLine(i){cart.splice(i,1);render()}function lineDiscount(i,v){cart[i].discount=Math.max(0,Number(v)||0);render()}function escapeHtml(v){return String(v).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]))}function change(){const cash=Number(document.getElementById('cash').value)||0,total=Number(document.getElementById('total').textContent.replace('$',''))||0;document.getElementById('change').textContent='$'+Math.max(0,cash-total).toFixed(2)}
document.getElementById('discount').addEventListener('input',render);document.getElementById('cash').addEventListener('input',change);document.getElementById('method').addEventListener('change',e=>{document.getElementById('cash-fields').classList.toggle('hidden',e.target.value!=='cash');document.getElementById('reference-field').classList.toggle('hidden',e.target.value!=='bank_transfer')});document.getElementById('token').value=crypto.randomUUID();document.getElementById('checkout').addEventListener('submit',e=>{if(!cart.length){e.preventDefault();return}document.getElementById('items-json').value=JSON.stringify(cart);document.getElementById('submit').disabled=true});
</script>
@endsection

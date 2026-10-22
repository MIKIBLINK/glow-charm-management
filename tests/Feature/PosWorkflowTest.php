<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\ClinicSetting;
use App\Models\InventoryMovement;
use App\Models\Order;
use App\Models\Product;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PosWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_cashier_checkout_uses_database_price_calculates_change_and_deducts_stock(): void
    {
        [$admin, $product] = $this->saleFixture();
        $this->actingAs($admin)->post(route('pos.checkout'), $this->payload([
            'type' => 'product', 'id' => $product->id, 'quantity' => 2, 'discount' => 0,
        ], ['cash_received' => '30.00']))->assertRedirect();

        $sale = Order::where('source','pos')->firstOrFail();
        $this->assertSame('20.00', $sale->total);
        $this->assertSame('10.00', $sale->change_due);
        $this->assertSame(3, $product->fresh()->stock_quantity);
        $this->assertDatabaseHas('inventory_movements', ['order_id' => $sale->id, 'quantity_change' => -2, 'user_id' => $admin->id]);
        $this->assertDatabaseHas('order_items', ['order_id' => $sale->id, 'unit_price' => '10.00']);
    }

    public function test_cash_checkout_rejects_short_tender_and_rolls_back_stock(): void
    {
        [$admin, $product] = $this->saleFixture();
        $this->actingAs($admin)->post(route('pos.checkout'), $this->payload([
            'type'=>'product','id'=>$product->id,'quantity'=>2,'discount'=>0,
        ], ['cash_received'=>'19.99']))->assertSessionHasErrors();
        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(5, $product->fresh()->stock_quantity);
    }

    public function test_discount_cannot_exceed_administrator_configured_limit(): void
    {
        [$admin, $product] = $this->saleFixture();
        ClinicSetting::set('pos_max_discount_percent', '10');
        $payload = $this->payload(['type'=>'product','id'=>$product->id,'quantity'=>1,'discount'=>1.00], ['discount'=>0.01,'cash_received'=>'9.00']);
        $this->actingAs($admin)->post(route('pos.checkout'), $payload)->assertSessionHasErrors('checkout');
        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(5, $product->fresh()->stock_quantity);
    }

    public function test_service_sale_does_not_create_inventory_movement_and_transfer_is_unverified(): void
    {
        [$admin] = $this->saleFixture();
        $category = Category::create(['name'=>'Treatments','slug'=>'treatments','type'=>'service','is_active'=>true]);
        $service = Service::create(['category_id'=>$category->id,'name'=>'Glow Facial','slug'=>'glow-facial','price'=>35,'duration_minutes'=>45,'is_active'=>true]);
        $payload = $this->payload(['type'=>'service','id'=>$service->id,'quantity'=>1,'discount'=>0], ['payment_method'=>'bank_transfer','payment_reference'=>'BANK-REF-1']);
        unset($payload['cash_received']);
        $this->actingAs($admin)->post(route('pos.checkout'), $payload)->assertRedirect();
        $sale = Order::where('source','pos')->firstOrFail();
        $this->assertSame('pending_verification', $sale->payment_status);
        $this->assertSame('service', $sale->items()->first()->item_type);
        $this->assertSame(0, InventoryMovement::count());
    }

    public function test_bank_transfer_product_sale_is_pending_and_stock_is_recorded_once_for_retried_checkout(): void
    {
        [$admin, $product] = $this->saleFixture();
        $payload = $this->payload(['type'=>'product','id'=>$product->id,'quantity'=>1,'discount'=>0], ['payment_method'=>'bank_transfer','payment_reference'=>'WIRE-77']);
        unset($payload['cash_received']);
        $this->actingAs($admin)->post(route('pos.checkout'), $payload)->assertRedirect();
        $first = Order::where('source','pos')->firstOrFail();
        $this->actingAs($admin)->post(route('pos.checkout'), $payload)->assertRedirect(route('pos.receipt', $first));
        $this->assertSame('pending_verification', $first->fresh()->payment_status);
        $this->assertSame(4, $product->fresh()->stock_quantity);
        $this->assertSame(1, InventoryMovement::where('order_id',$first->id)->count());
        $this->actingAs($admin)->get(route('pos.receipt',$first))->assertOk()->assertSee('WIRE-77');
        $this->actingAs($admin)->post(route('admin.orders.verifyPayment',$first->id), ['notes'=>'Funds checked'])->assertRedirect();
        $this->assertSame('paid', $first->fresh()->payment_status);
        $this->actingAs($admin)->get(route('admin.pos.report'))->assertOk()->assertSee('Gross paid sales');
    }

    public function test_admin_refund_is_audited_and_restores_stock_once(): void
    {
        [$admin, $product] = $this->saleFixture();
        $this->actingAs($admin)->post(route('pos.checkout'), $this->payload(['type'=>'product','id'=>$product->id,'quantity'=>2,'discount'=>0]))->assertRedirect();
        $sale = Order::where('source','pos')->firstOrFail();
        $this->post(route('admin.pos.refund',$sale), ['reason'=>'Customer return'])->assertRedirect();
        $this->assertSame('refunded', $sale->fresh()->payment_status);
        $this->assertNotNull($sale->fresh()->refunded_at);
        $this->assertSame(5, $product->fresh()->stock_quantity);
        $this->assertDatabaseHas('inventory_movements',['order_id'=>$sale->id,'type'=>'returned','quantity_change'=>2]);
        $this->post(route('admin.pos.refund',$sale), ['reason'=>'Duplicate return'])->assertSessionHasErrors('refund');
    }

    public function test_customer_and_non_cashier_staff_cannot_open_pos(): void
    {
        $customer = $this->user('customer');
        $this->actingAs($customer)->get(route('pos.index'))->assertForbidden();
        $staff = $this->user('staff');
        $this->actingAs($staff)->get(route('pos.index'))->assertForbidden();
    }

    public function test_authorized_cashier_can_open_pos_and_role_flag_is_not_customer_editable(): void
    {
        $staff = $this->user('staff');
        $staff->update(['can_access_pos'=>true]);
        $this->actingAs($staff)->get(route('pos.index'))->assertOk();
        $customer = $this->user('customer');
        $customer->update(['can_access_pos'=>true]);
        $this->actingAs($customer)->get(route('pos.index'))->assertForbidden();
    }

    public function test_cashier_staff_can_record_a_sale_but_cannot_grant_themselves_admin_access(): void
    {
        [$admin, $product] = $this->saleFixture();
        $cashier = $this->user('staff');
        $cashier->update(['can_access_pos'=>true]);
        $this->actingAs($cashier)->post(route('pos.checkout'), $this->payload(['type'=>'product','id'=>$product->id,'quantity'=>1,'discount'=>0]))->assertRedirect();
        $sale = Order::where('source','pos')->firstOrFail();
        $this->assertSame($cashier->id, $sale->cashier_id);
        $this->actingAs($cashier)->get(route('admin.pos.report'))->assertForbidden();
        $this->assertSame('admin', $admin->fresh()->role);
    }

    private function saleFixture(): array
    {
        $admin = $this->user('admin');
        $category = Category::create(['name'=>'Skincare','slug'=>'skincare','type'=>'product','is_active'=>true]);
        $product = Product::create(['category_id'=>$category->id,'name'=>'Cleanser','slug'=>'cleanser','sku'=>'CLEAN-1','price'=>10,'stock_quantity'=>5,'low_stock_threshold'=>1,'is_active'=>true]);
        return [$admin,$product];
    }

    private function payload(array $item, array $overrides = []): array
    {
        return array_merge([
            'checkout_token' => (string) \Illuminate\Support\Str::uuid(),
            'items' => json_encode([$item]),
            'payment_method' => 'cash',
            'cash_received' => '20.00',
        ], $overrides);
    }

    private function user(string $role): User
    {
        return User::create(['name'=>ucfirst($role),'email'=>$role.'-'.uniqid().'@test.local','password'=>'StrongPass123!','role'=>$role,'status'=>'active']);
    }
}

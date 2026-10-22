<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Category;
use App\Models\ClinicSetting;
use App\Models\Product;
use App\Models\Service;
use App\Models\StaffAvailability;
use App\Models\StaffProfile;
use App\Models\User;
use App\Services\InventoryService;
use App\Services\OrderService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use Tests\TestCase;

class BeautyBusinessWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_administrator_can_create_accounts_for_each_role(): void
    {
        $administrator = $this->makeUser('administrator@example.test', 'admin');

        foreach (['admin', 'staff', 'customer'] as $role) {
            $email = $role . '-created@example.test';

            $this->actingAs($administrator)->post(route('admin.users.store'), [
                'name' => ucfirst($role) . ' Account',
                'email' => $email,
                'phone' => '555-0100',
                'role' => $role,
                'status' => 'active',
                'password' => 'StrongPass123!',
            ])->assertRedirect(route('admin.users.index'));

            $this->assertDatabaseHas('users', ['email' => $email, 'role' => $role, 'status' => 'active']);
        }
    }

    public function test_registration_cannot_escalate_a_customer_role(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'New Customer',
            'email' => 'customer@example.test',
            'password' => 'StrongPass123!',
            'password_confirmation' => 'StrongPass123!',
            'role' => 'admin',
        ]);

        $response->assertRedirect(route('customer.dashboard'));
        $this->assertDatabaseHas('users', ['email' => 'customer@example.test', 'role' => 'customer']);
    }

    public function test_customer_cannot_view_another_customers_appointment(): void
    {
        [$service, $staff] = $this->makeBookableService();
        $owner = $this->makeUser('owner@example.test', 'customer');
        $otherCustomer = $this->makeUser('other@example.test', 'customer');
        $appointment = Appointment::create([
            'booking_reference' => 'GC-TEST-001',
            'customer_id' => $owner->id,
            'staff_profile_id' => $staff->id,
            'service_id' => $service->id,
            'appointment_date' => now()->addDays(8)->toDateString(),
            'start_time' => '10:00:00',
            'end_time' => '11:00:00',
            'duration_minutes' => 60,
            'price' => 50,
            'status' => 'confirmed',
        ]);

        $this->actingAs($otherCustomer)
            ->get(route('customer.appointments.show', $appointment->id))
            ->assertNotFound();
    }

    public function test_booking_rechecks_staff_hours_and_rejects_forged_time(): void
    {
        [$service, $staff] = $this->makeBookableService();
        $customer = $this->makeUser('booking@example.test', 'customer');
        $date = now()->addDays(7)->toDateString();

        $response = $this->actingAs($customer)->post(route('booking.store'), [
            'service_id' => $service->id,
            'staff_id' => $staff->id,
            'date' => $date,
            'time' => '07:00',
        ]);
        $response->assertSessionHasErrors('booking_error');

        $this->assertDatabaseMissing('appointments', ['customer_id' => $customer->id]);
    }

    public function test_order_totals_are_recalculated_and_stock_is_deducted_transactionally(): void
    {
        $customer = $this->makeUser('shopper@example.test', 'customer');
        $category = Category::create(['name' => 'Skincare', 'slug' => 'skincare-products', 'type' => 'product', 'is_active' => true]);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Daily Cleanser',
            'slug' => 'daily-cleanser',
            'sku' => 'TEST-CLEAN-01',
            'price' => 12.50,
            'stock_quantity' => 3,
            'low_stock_threshold' => 1,
            'is_active' => true,
        ]);
        ClinicSetting::set('delivery_fee', '3.25');

        $order = app(OrderService::class)->createOrder(
            $customer,
            [$product->id => 2],
            'delivery',
            ['name' => 'Shopper', 'phone' => '123'],
            'cash'
        );

        $this->assertSame('28.25', $order->total);
        $this->assertSame(1, $product->fresh()->stock_quantity);
        $this->assertDatabaseHas('inventory_movements', [
            'product_id' => $product->id,
            'order_id' => $order->id,
            'quantity_change' => -2,
            'new_quantity' => 1,
        ]);
    }

    public function test_inventory_service_rejects_negative_stock(): void
    {
        $category = Category::create(['name' => 'Products', 'slug' => 'products', 'type' => 'product', 'is_active' => true]);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Limited Item',
            'slug' => 'limited-item',
            'sku' => 'TEST-LIMIT-01',
            'price' => 5,
            'stock_quantity' => 1,
            'low_stock_threshold' => 0,
            'is_active' => true,
        ]);

        $this->expectException(InvalidArgumentException::class);
        app(InventoryService::class)->recordMovement($product, -2, 'sold');
    }

    private function makeBookableService(): array
    {
        $customer = $this->makeUser('staff-' . uniqid() . '@example.test', 'staff');
        $staff = StaffProfile::create(['user_id' => $customer->id, 'title' => 'Staff', 'is_available' => true]);
        $category = Category::create(['name' => 'Services', 'slug' => 'services-' . $staff->id, 'type' => 'service', 'is_active' => true]);
        $service = Service::create([
            'category_id' => $category->id,
            'name' => 'Facial',
            'slug' => 'facial-' . $staff->id,
            'duration_minutes' => 60,
            'price' => 50,
            'is_active' => true,
        ]);
        $service->staffProfiles()->attach($staff->id);
        $weekday = Carbon::today()->addDays(7)->dayOfWeek;
        StaffAvailability::create([
            'staff_profile_id' => $staff->id,
            'day_of_week' => $weekday,
            'start_time' => '09:00:00',
            'end_time' => '18:00:00',
            'break_start' => '12:00:00',
            'break_end' => '13:00:00',
            'is_working' => true,
        ]);
        ClinicSetting::set('opening_time', '09:00');
        ClinicSetting::set('closing_time', '18:00');
        ClinicSetting::set('min_lead_time_hours', '2');

        return [$service, $staff];
    }

    private function makeUser(string $email, string $role): User
    {
        return User::create([
            'name' => ucfirst(strstr($email, '@', true)),
            'email' => $email,
            'password' => 'StrongPass123!',
            'role' => $role,
            'status' => 'active',
        ]);
    }
}

<?php

namespace Tests\Feature;

use App\Models\CakeProduct;
use App\Models\BakeryOrder;
use App\Models\OrderPayment;
use App\Models\User;
use App\Services\PickupSlotService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Database\Seeders\AdminUserSeeder;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $this->withoutVite();
        CakeProduct::create([
            'cake_flavor' => 'Chocolate Drip Cake',
            'cake_size' => '8 inches',
            'base_price' => 1000,
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('data-page="home"', false)
            ->assertSee('Artisan Bakery | Made for your sweetest moments')
            ->assertSee('"flavor":"Chocolate Drip Cake"', false)
            ->assertSee('"price":1000', false);
    }

    public function test_custom_cake_booking_form_is_available_from_the_homepage(): void
    {
        $this->withoutVite();
        $cake = CakeProduct::create([
            'cake_flavor' => 'Vanilla',
            'cake_size' => '8 inches',
            'base_price' => 1000,
        ]);

        $response = $this->get(route('bakery.order.create', [
            'cake_product_id' => $cake->getKey(),
        ]));

        $response->assertOk()
            ->assertSee('data-page="booking"', false)
            ->assertSee('"flavor":"Vanilla"', false)
            ->assertSee('"size":"8 inches"', false)
            ->assertSee('"selectedCakeId":'.$cake->getKey(), false)
            ->assertSee('"pickupSlots":[{', false)
            ->assertSee('id="page-props"', false);
    }

    public function test_cake_detail_page_provides_the_selected_cake_to_react(): void
    {
        $this->withoutVite();
        $cake = CakeProduct::create([
            'cake_flavor' => 'Vanilla',
            'cake_size' => '8 inches',
            'base_price' => 1000,
        ]);

        $this->get(route('cakes.show', $cake))
            ->assertOk()
            ->assertSee('data-page="cake"', false)
            ->assertSee('"flavor":"Vanilla"', false)
            ->assertSee('"price":1000', false);
    }

    public function test_the_dashboard_returns_database_backed_metrics(): void
    {
        $response = $this->actingAs($this->makeAdmin())->get('/dashboard');

        $response->assertOk()
            ->assertSee('data-page="dashboard"', false)
            ->assertSee('"totalOrders":0', false)
            ->assertSee('"pendingOrders":0', false)
            ->assertSee('"confirmedOrders":0', false)
            ->assertSee('"completedOrders":0', false)
            ->assertSee('"bookings":[]', false)
            ->assertSee('"upcomingPickups":[]', false);
    }

    public function test_guests_are_redirected_to_admin_login_from_the_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect(route('admin.login'));
    }

    public function test_authenticated_users_are_redirected_to_their_own_area_from_login(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/login')
            ->assertRedirect(route('bakery.order.create'));

        $this->actingAs($this->makeAdmin())
            ->get('/login')
            ->assertRedirect(route('dashboard'));
    }

    public function test_authentication_pages_render(): void
    {
        $this->get('/login')->assertOk()->assertSee('data-page="login"', false);
        $this->get('/admin/login')->assertOk()->assertSee('data-page="admin-login"', false);
        $this->get('/register')->assertOk()->assertSee('data-page="register"', false);
        $this->get('/forgot-password')->assertOk()->assertSee('data-page="forgot-password"', false);
        $this->get('/reset-password/test-token?email=owner%40example.com')
            ->assertOk()
            ->assertSee('data-page="reset-password"', false)
            ->assertSee('"resetToken":"test-token"', false)
            ->assertSee('"email":"owner@example.com"', false);
    }

    public function test_only_admins_can_access_the_dashboard(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/dashboard')
            ->assertForbidden();

        $this->actingAs($this->makeAdmin())
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('data-page="dashboard"', false);
    }

    public function test_admin_cake_catalog_and_forms_mount_react_pages(): void
    {
        $admin = $this->makeAdmin();
        $cake = CakeProduct::create([
            'cake_flavor' => 'Vanilla',
            'cake_size' => '8 inches',
            'base_price' => 1000,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.cakes.index'))
            ->assertOk()
            ->assertSee('data-page="admin-cakes"', false)
            ->assertSee('"bookingsCount":0', false);

        $this->get(route('admin.cakes.create'))
            ->assertOk()
            ->assertSee('data-page="admin-cake-form"', false)
            ->assertSee('"editing":false', false);

        $this->get(route('admin.cakes.edit', $cake))
            ->assertOk()
            ->assertSee('data-page="admin-cake-form"', false)
            ->assertSee('"editing":true', false)
            ->assertSee('"flavor":"Vanilla"', false);
    }

    public function test_admins_can_log_in(): void
    {
        $admin = $this->makeAdmin();

        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_customers_can_register_without_admin_privileges(): void
    {
        $this->post('/register', [
            'name' => 'New Customer',
            'email' => 'new-customer@example.test',
            'password' => 'customer-test-password',
            'password_confirmation' => 'customer-test-password',
            'is_admin' => true,
        ])->assertRedirect(route('bakery.order.create'));

        $customer = User::query()->where('email', 'new-customer@example.test')->firstOrFail();

        $this->assertFalse($customer->isAdmin());
        $this->assertAuthenticatedAs($customer);
    }

    public function test_admin_account_is_created_from_configured_credentials(): void
    {
        config([
            'admin.name' => 'admin',
            'admin.email' => 'admin@example.test',
            'admin.password' => 'secure-admin-test-password',
        ]);

        $this->seed(AdminUserSeeder::class);

        $admin = User::query()->where('email', 'admin@example.test')->firstOrFail();

        $this->assertTrue($admin->isAdmin());
        $this->assertTrue(Hash::check('secure-admin-test-password', $admin->password));
    }

    public function test_customer_and_admin_accounts_use_separate_login_routes(): void
    {
        $customer = User::factory()->create();
        $admin = $this->makeAdmin();

        $this->from('/login')->post('/login', [
            'email' => 'missing@example.test',
            'password' => 'password',
        ])->assertRedirect('/login')
            ->assertSessionHasErrors(['email']);
        $this->assertGuest();

        $this->from('/login')->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect('/login')
            ->assertSessionHasErrors(['email']);
        $this->assertGuest();

        $this->from('/admin/login')->post('/admin/login', [
            'email' => $customer->email,
            'password' => 'password',
        ])->assertRedirect('/admin/login')
            ->assertSessionHasErrors(['email']);
        $this->assertGuest();

        $this->post('/login', [
            'email' => $customer->email,
            'password' => 'password',
        ])->assertRedirect(route('bakery.order.create'));

        $this->assertAuthenticatedAs($customer);
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('data-page="admin-login"', false);
        $this->assertAuthenticatedAs($customer);

        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_bakery_order_requires_a_valid_request(): void
    {
        $response = $this->post('/order', [
            'customer_name' => '',
            'contact_phone' => 'invalid',
            'cake_product_id' => '',
            'pickup_datetime' => '',
            'total_deposit' => '',
        ]);

        $response->assertSessionHasErrors([
            'customer_name',
            'contact_phone',
            'cake_product_id',
            'pickup_datetime',
            'total_deposit',
        ]);
    }

    public function test_booking_text_is_sanitized_and_phone_format_is_normalized(): void
    {
        $cake = CakeProduct::create([
            'cake_flavor' => 'Test Chocolate Cake',
            'cake_size' => '8 inches',
            'base_price' => 1000,
        ]);

        $this->post('/order', [
            'customer_name' => '<strong>Test Customer</strong>',
            'contact_phone' => '09 (171) 23-45-67',
            'cake_product_id' => $cake->cake_product_id,
            'custom_inscription' => '<script>alert(1)</script>Happy Birthday',
            'add_on_decorations' => 'Flowers',
            'add_on_price' => '100.00',
            'total_deposit' => '550.00',
            'pickup_datetime' => $this->availablePickupSlot(),
        ])->assertRedirect(route('bakery.order.create'));

        $this->assertDatabaseHas('customers', [
            'customer_name' => 'Test Customer',
            'contact_phone' => '09171234567',
        ]);
        $this->assertDatabaseHas('customizations', [
            'custom_inscription' => 'alert(1)Happy Birthday',
            'add_on_decorations' => 'Flowers',
        ]);
    }

    public function test_contact_phone_requires_exactly_11_digits_starting_with_09(): void
    {
        $cake = CakeProduct::create([
            'cake_flavor' => 'Test Chocolate Cake',
            'cake_size' => '8 inches',
            'base_price' => 1000,
        ]);

        foreach (['0912345678', '091234567890'] as $phone) {
            $this->from(route('bakery.order.create'))
                ->post('/order', [
                    'customer_name' => 'Test Customer',
                    'contact_phone' => $phone,
                    'cake_product_id' => $cake->cake_product_id,
                    'total_deposit' => 500,
                    'pickup_datetime' => $this->availablePickupSlot(),
                ])
                ->assertSessionHasErrors(['contact_phone']);
        }

        $this->assertDatabaseCount('bakery_orders', 0);
    }

    public function test_quantity_must_be_a_whole_number_from_one_through_twenty(): void
    {
        $cake = CakeProduct::create([
            'cake_flavor' => 'Test Chocolate Cake',
            'cake_size' => '8 inches',
            'base_price' => 1000,
        ]);

        foreach ([0, 1.5, 21] as $quantity) {
            $this->from(route('bakery.order.create'))
                ->post('/order', [
                    'customer_name' => 'Test Customer',
                    'contact_phone' => '09123456789',
                    'cake_product_id' => $cake->cake_product_id,
                    'quantity' => $quantity,
                    'total_deposit' => 500,
                    'pickup_datetime' => $this->availablePickupSlot(),
                ])
                ->assertSessionHasErrors(['quantity']);
        }

        $this->assertDatabaseCount('bakery_orders', 0);
    }

    public function test_malformed_booking_fields_are_rejected_without_warnings(): void
    {
        $cake = CakeProduct::create([
            'cake_flavor' => 'Test Chocolate Cake',
            'cake_size' => '8 inches',
            'base_price' => 1000,
        ]);

        $this->post('/order', [
            'customer_name' => ['Test Customer'],
            'contact_phone' => '+-()',
            'cake_product_id' => $cake->cake_product_id,
            'add_on_decorations' => ['Flowers'],
            'add_on_price' => ['100'],
            'total_deposit' => '550.999',
            'quantity' => 21,
            'payment_method' => ['Cash'],
            'pickup_datetime' => $this->availablePickupSlot(),
        ])->assertSessionHasErrors([
            'customer_name',
            'contact_phone',
            'add_on_decorations',
            'add_on_price',
            'total_deposit',
            'payment_method',
            'quantity',
        ]);

        $this->assertDatabaseCount('bakery_orders', 0);
    }

    public function test_bakery_order_accepts_a_valid_request(): void
    {
        $cake = CakeProduct::create([
            'cake_flavor' => 'Test Chocolate Cake',
            'cake_size' => '8 inches',
            'base_price' => 1000,
        ]);

        $response = $this->post('/order', [
            'customer_name' => 'Test Customer',
            'contact_phone' => '09123456789',
            'cake_product_id' => $cake->cake_product_id,
            'custom_inscription' => 'Happy Birthday',
            'add_on_decorations' => 'Flowers',
            'add_on_price' => 100,
            'total_deposit' => 550,
            'pickup_datetime' => $this->availablePickupSlot(),
        ]);

        $response->assertRedirect(route('bakery.order.create'))
            ->assertSessionHas('success');
        $this->assertDatabaseHas('bakery_orders', [
            'user_id' => null,
            'customer_id' => 1,
            'cake_product_id' => $cake->cake_product_id,
        ]);
    }

    public function test_quantity_updates_order_totals_and_special_instructions_are_sanitized(): void
    {
        $cake = CakeProduct::create([
            'cake_flavor' => 'Test Chocolate Cake',
            'cake_size' => '8 inches',
            'base_price' => 1000,
        ]);

        $this->post('/order', [
            'customer_name' => 'Test Customer',
            'contact_phone' => '09123456789',
            'cake_product_id' => $cake->cake_product_id,
            'quantity' => 2,
            'custom_inscription' => '',
            'add_on_decorations' => 'Flowers',
            'add_on_price' => 100,
            'total_deposit' => 1100,
            'special_instructions' => '<script>alert(1)</script>Keep refrigerated',
            'pickup_datetime' => $this->availablePickupSlot(),
        ])->assertRedirect(route('bakery.order.create'));

        $booking = BakeryOrder::query()->firstOrFail();
        $this->assertSame(2, $booking->quantity);
        $this->assertDatabaseHas('order_payments', [
            'order_id' => $booking->order_id,
            'total_deposit' => 1100,
            'balance_due' => 1100,
        ]);
        $this->assertDatabaseHas('customizations', [
            'order_id' => $booking->order_id,
            'special_instructions' => 'alert(1)Keep refrigerated',
        ]);
    }

    public function test_manual_payment_verification_requires_an_admin(): void
    {
        $cake = CakeProduct::create([
            'cake_flavor' => 'Test Chocolate Cake',
            'cake_size' => '8 inches',
            'base_price' => 1000,
        ]);

        $this->post('/order', [
            'customer_name' => 'Test Customer',
            'contact_phone' => '09123456789',
            'cake_product_id' => $cake->cake_product_id,
            'add_on_price' => 0,
            'total_deposit' => 500,
            'payment_method' => 'GCash',
            'payment_reference' => 'GC12345-AB',
            'pickup_datetime' => $this->availablePickupSlot(),
        ]);

        $payment = OrderPayment::query()->firstOrFail();
        $this->assertSame('pending', $payment->payment_status);
        $this->assertNull($payment->payment_amount);
        $this->assertNull($payment->payment_date);
        $this->assertSame('GC12345-AB', $payment->payment_reference);

        $this->patch(route('payments.verify', $payment))
            ->assertRedirect(route('admin.login'));

        $this->actingAs($this->makeAdmin())
            ->patch(route('payments.verify', $payment))
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('success');

        $payment->refresh();
        $this->assertSame('verified', $payment->payment_status);
        $this->assertEquals(500, $payment->payment_amount);
        $this->assertNotNull($payment->payment_date);
    }

    public function test_admin_can_view_public_bookings(): void
    {
        $cake = CakeProduct::create([
            'cake_flavor' => 'Test Vanilla Cake',
            'cake_size' => '8 inches',
            'base_price' => 1000,
        ]);

        $this->post('/order', [
            'customer_name' => 'Test Customer',
            'contact_phone' => '09123456789',
            'cake_product_id' => $cake->cake_product_id,
            'add_on_price' => 0,
            'total_deposit' => 500,
            'pickup_datetime' => $this->availablePickupSlot(),
        ])->assertRedirect(route('bakery.order.create'));

        $this->actingAs($this->makeAdmin())
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('"cake":"Test Vanilla Cake"', false)
            ->assertSee('"customerName":"Test Customer"', false);
    }

    public function test_admin_can_update_order_statuses(): void
    {
        $admin = $this->makeAdmin();
        $cake = CakeProduct::create([
            'cake_flavor' => 'Test Vanilla Cake',
            'cake_size' => '8 inches',
            'base_price' => 1000,
        ]);

        $this->post('/order', [
            'customer_name' => 'Test Customer',
            'contact_phone' => '09123456789',
            'cake_product_id' => $cake->cake_product_id,
            'add_on_price' => 0,
            'total_deposit' => 500,
            'pickup_datetime' => $this->availablePickupSlot(),
        ]);
        $booking = BakeryOrder::query()->firstOrFail();

        $this->actingAs($admin)
            ->patch(route('bookings.status', $booking), ['order_status' => 'in_progress'])
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('bakery_orders', [
            'order_id' => $booking->order_id,
            'order_status' => 'in_progress',
        ]);

        $this->patch(route('bookings.status', $booking), ['order_status' => 'made_up'])
            ->assertSessionHasErrors(['order_status']);

        $this->patch(route('bookings.status', $booking), ['order_status' => 'completed'])
            ->assertRedirect(route('dashboard'));

        $this->patch(route('bookings.status', $booking), ['order_status' => 'pending'])
            ->assertSessionHasErrors(['booking']);
    }

    public function test_admin_can_manage_validated_cake_products(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->post(route('admin.cakes.store'), [
                'cake_flavor' => '<strong>Vanilla</strong> Cake',
                'cake_size' => '8 inches',
                'base_price' => '1500.50',
            ])
            ->assertRedirect(route('admin.cakes.index'));

        $cake = CakeProduct::query()->where('cake_flavor', 'Vanilla Cake')->firstOrFail();

        $this->assertEquals(1500.50, $cake->base_price);
        $this->get(route('cakes.show', $cake))
            ->assertOk()
            ->assertSee('data-page="cake"', false)
            ->assertSee('"flavor":"Vanilla Cake"', false)
            ->assertSee('"price":1500.5', false);

        $this->put(route('admin.cakes.update', $cake), [
            'cake_flavor' => 'Vanilla Celebration Cake',
            'cake_size' => '10 inches',
            'base_price' => '2000.00',
        ])->assertRedirect(route('admin.cakes.index'));

        $this->assertDatabaseHas('cake_products', [
            'cake_product_id' => $cake->cake_product_id,
            'cake_flavor' => 'Vanilla Celebration Cake',
            'base_price' => 2000,
        ]);

        $this->delete(route('admin.cakes.destroy', $cake))
            ->assertRedirect(route('admin.cakes.index'));

        $this->assertDatabaseMissing('cake_products', [
            'cake_product_id' => $cake->cake_product_id,
        ]);
    }

    public function test_admin_cannot_delete_a_cake_used_by_a_booking(): void
    {
        $cake = CakeProduct::create([
            'cake_flavor' => 'Booked Vanilla Cake',
            'cake_size' => '8 inches',
            'base_price' => 1000,
        ]);

        $this->post('/order', [
            'customer_name' => 'Test Customer',
            'contact_phone' => '09123456789',
            'cake_product_id' => $cake->cake_product_id,
            'total_deposit' => 500,
            'pickup_datetime' => $this->availablePickupSlot(),
        ]);

        $this->actingAs($this->makeAdmin())
            ->delete(route('admin.cakes.destroy', $cake))
            ->assertSessionHasErrors(['cake']);

        $this->assertDatabaseHas('cake_products', [
            'cake_product_id' => $cake->cake_product_id,
        ]);
    }

    public function test_pickup_slots_follow_store_hours_and_skip_sundays(): void
    {
        Carbon::setTestNow('2026-11-23 08:30:00');

        try {
            $slots = app(PickupSlotService::class)->availableSlots();

            $this->assertCount(216, $slots);
            $this->assertSame('2026-11-23T09:00', $slots[0]['value']);

            foreach ($slots as $slot) {
                $pickup = Carbon::createFromFormat('!Y-m-d\TH:i', $slot['value']);
                $this->assertFalse($pickup->isSunday());
                $this->assertGreaterThanOrEqual(9, $pickup->hour);
                $this->assertLessThan(17, $pickup->hour);
                $this->assertLessThanOrEqual(
                    Carbon::parse('2026-12-23')->toDateString(),
                    $pickup->toDateString()
                );
            }
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_booking_slots_are_unique_and_cancellation_releases_the_slot(): void
    {
        $admin = $this->makeAdmin();
        $cake = CakeProduct::create([
            'cake_flavor' => 'Test Vanilla Cake',
            'cake_size' => '8 inches',
            'base_price' => 1000,
        ]);
        $slot = $this->availablePickupSlot();

        $this->post('/order', [
            'customer_name' => 'Test Customer',
            'contact_phone' => '09123456789',
            'cake_product_id' => $cake->cake_product_id,
            'add_on_price' => 0,
            'total_deposit' => 500,
            'pickup_datetime' => $slot,
        ])->assertRedirect(route('bakery.order.create'));

        $this->assertNotContains($slot, array_column(app(PickupSlotService::class)->availableSlots(), 'value'));

        $booking = BakeryOrder::query()->firstOrFail();
        $this->actingAs($admin)
            ->patch(route('bookings.cancel', $booking))
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('bakery_orders', [
            'order_id' => $booking->order_id,
            'order_status' => 'cancelled',
        ]);
        $this->assertDatabaseMissing('pickup_slot_reservations', [
            'order_id' => $booking->order_id,
        ]);
        $this->assertContains($slot, array_column(app(PickupSlotService::class)->availableSlots(), 'value'));
    }

    public function test_only_admins_can_cancel_public_bookings(): void
    {
        $customer = User::factory()->create();
        $cake = CakeProduct::create([
            'cake_flavor' => 'Test Vanilla Cake',
            'cake_size' => '8 inches',
            'base_price' => 1000,
        ]);

        $this->post('/order', [
            'customer_name' => 'Test Customer',
            'contact_phone' => '09123456789',
            'cake_product_id' => $cake->cake_product_id,
            'add_on_price' => 0,
            'total_deposit' => 500,
            'pickup_datetime' => $this->availablePickupSlot(),
        ])->assertRedirect(route('bakery.order.create'));

        $booking = BakeryOrder::query()->firstOrFail();

        $this->actingAs($customer)
            ->patch(route('bookings.cancel', $booking))
            ->assertForbidden();

        $this->actingAs($this->makeAdmin())
            ->patch(route('bookings.cancel', $booking))
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('bakery_orders', [
            'order_id' => $booking->order_id,
            'order_status' => 'cancelled',
        ]);
    }

    private function makeAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->is_admin = true;
        $admin->save();

        return $admin;
    }

    private function availablePickupSlot(): string
    {
        return app(PickupSlotService::class)->availableSlots()[0]['value'];
    }
}

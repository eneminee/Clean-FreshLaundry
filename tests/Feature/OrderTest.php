<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_order_routes(): void
    {
        $user = User::factory()->create();
        $customer = Customer::create(['name' => 'Siti', 'phone' => '0811111111']);
        $service = Service::create([
            'name' => 'Cuci Reguler',
            'unit' => 'kg',
            'price' => 6000,
            'price_max' => 9000,
            'duration_hours' => 24,
        ]);

        $order = Order::create([
            'code' => 'LDR-TEST-0001',
            'customer_id' => $customer->id,
            'service_id' => $service->id,
            'user_id' => $user->id,
            'quantity' => 2,
            'unit_price' => 7000,
            'total' => 14000,
            'status' => 'diterima',
            'payment_status' => 'belum',
            'estimated_at' => now()->addHours(24),
            'paid_amount' => 0,
            'condition_note' => null,
        ]);

        $this->get('/orders')->assertRedirect('/login');
        $this->get('/orders/create')->assertRedirect('/login');
        $this->post('/orders', [])->assertRedirect('/login');
        $this->get("/orders/{$order->id}/print")->assertRedirect('/login');
    }

    public function test_models_have_expected_fillable_and_relationships(): void
    {
        $user = User::factory()->create();
        $customer = Customer::create(['name' => 'Andi', 'phone' => '08123450001']);
        $service = Service::create([
            'name' => 'Cuci Komplit',
            'unit' => 'kg',
            'price' => 7000,
            'price_max' => 10000,
            'duration_hours' => 48,
        ]);

        $order = Order::create([
            'code' => 'LDR-REL-01',
            'customer_id' => $customer->id,
            'service_id' => $service->id,
            'user_id' => $user->id,
            'quantity' => 3,
            'unit_price' => 8000,
            'total' => 24000,
            'status' => 'diterima',
            'payment_status' => 'dp',
            'estimated_at' => now()->addHours(48),
            'paid_amount' => 10000,
            'condition_note' => 'Noda kopi',
        ]);

        $this->assertTrue($order->customer->is($customer));
        $this->assertTrue($order->service->is($service));
        $this->assertTrue($order->user->is($user));
        $this->assertTrue($customer->orders->contains($order));
        $this->assertTrue($service->orders->contains($order));
        $this->assertTrue($user->orders->contains($order));
    }

    public function test_admin_can_create_order_with_server_calculations_and_find_or_create_customer(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 29, 10, 0, 0));

        try {
            $admin = User::factory()->create(['name' => 'Admin Kasir']);
            $otherUser = User::factory()->create();
            $service = Service::create([
                'name' => 'Cuci Setrika',
                'unit' => 'kg',
                'price' => 7000,
                'price_max' => 10000,
                'duration_hours' => 36,
            ]);

            $this->actingAs($admin)->get('/orders/create')->assertOk();

            $response = $this->actingAs($admin)->post('/orders', [
                'customer_name' => 'Rina Wijaya',
                'customer_phone' => '081299988877',
                'service_id' => $service->id,
                'quantity' => 4,
                'unit_price' => 8500,
                'condition_note' => 'Noda tinta di lengan',
                'paid_amount' => 15000,
                // Attempted client tampering must be ignored
                'total' => 1,
                'status' => 'selesai',
                'payment_status' => 'lunas',
                'user_id' => $otherUser->id,
            ]);

            $order = Order::firstOrFail();

            $response->assertRedirect("/orders/{$order->id}/print");
            $this->assertDatabaseHas('customers', [
                'name' => 'Rina Wijaya',
                'phone' => '081299988877',
            ]);
            $this->assertSame($admin->id, $order->user_id);
            $this->assertSame(4, $order->quantity);
            $this->assertSame(8500, $order->unit_price);
            $this->assertSame(34000, $order->total);
            $this->assertSame(15000, $order->paid_amount);
            $this->assertSame('dp', $order->payment_status);
            $this->assertSame('diterima', $order->status);
            $this->assertSame('Noda tinta di lengan', $order->condition_note);
            $this->assertNotEmpty($order->code);
            $this->assertSame('2026-12-30 22:00:00', $order->estimated_at->format('Y-m-d H:i:s'));

            // Repeat order with same phone should reuse existing customer and compute lunas / belum statuses
            $this->actingAs($admin)->post('/orders', [
                'customer_name' => 'Rina Lain',
                'customer_phone' => '081299988877',
                'service_id' => $service->id,
                'quantity' => 2,
                'unit_price' => 7000,
                'condition_note' => '',
                'paid_amount' => 14000,
            ])->assertRedirect();

            $this->actingAs($admin)->post('/orders', [
                'customer_name' => 'Rina',
                'customer_phone' => '081299988877',
                'service_id' => $service->id,
                'quantity' => 2,
                'unit_price' => 10000,
                'paid_amount' => 0,
            ])->assertRedirect();

            $this->assertDatabaseCount('customers', 1);
            $this->assertDatabaseCount('orders', 3);

            $orders = Order::orderBy('id')->get();
            $this->assertSame('lunas', $orders[1]->payment_status);
            $this->assertNull($orders[1]->condition_note);
            $this->assertSame('belum', $orders[2]->payment_status);
            $this->assertNotSame($orders[0]->code, $orders[1]->code);
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_order_validation_enforces_weight_price_range_and_payment_bounds(): void
    {
        $admin = User::factory()->create();
        $service = Service::create([
            'name' => 'Cuci Ekspres',
            'unit' => 'kg',
            'price' => 10000,
            'price_max' => 15000,
            'duration_hours' => 12,
        ]);

        // Berat harus bulat min 1
        $this->actingAs($admin)->post('/orders', [
            'customer_name' => 'Budi',
            'customer_phone' => '08111',
            'service_id' => $service->id,
            'quantity' => 0,
            'unit_price' => 10000,
            'paid_amount' => 0,
        ])->assertSessionHasErrors('quantity');

        $this->actingAs($admin)->post('/orders', [
            'customer_name' => 'Budi',
            'customer_phone' => '08111',
            'service_id' => $service->id,
            'quantity' => '1.5',
            'unit_price' => 10000,
            'paid_amount' => 0,
        ])->assertSessionHasErrors('quantity');

        // Harga per kg harus antara price dan price_max
        $this->actingAs($admin)->post('/orders', [
            'customer_name' => 'Budi',
            'customer_phone' => '08111',
            'service_id' => $service->id,
            'quantity' => 2,
            'unit_price' => 9999,
            'paid_amount' => 0,
        ])->assertSessionHasErrors('unit_price');

        $this->actingAs($admin)->post('/orders', [
            'customer_name' => 'Budi',
            'customer_phone' => '08111',
            'service_id' => $service->id,
            'quantity' => 2,
            'unit_price' => 15001,
            'paid_amount' => 0,
        ])->assertSessionHasErrors('unit_price');

        // Jumlah dibayar harus 0 s.d. total (2 * 12000 = 24000)
        $this->actingAs($admin)->post('/orders', [
            'customer_name' => 'Budi',
            'customer_phone' => '08111',
            'service_id' => $service->id,
            'quantity' => 2,
            'unit_price' => 12000,
            'paid_amount' => -1,
        ])->assertSessionHasErrors('paid_amount');

        $this->actingAs($admin)->post('/orders', [
            'customer_name' => 'Budi',
            'customer_phone' => '08111',
            'service_id' => $service->id,
            'quantity' => 2,
            'unit_price' => 12000,
            'paid_amount' => 24001,
        ])->assertSessionHasErrors('paid_amount');
    }

    public function test_orders_list_supports_search_by_code_name_or_phone(): void
    {
        $admin = User::factory()->create();
        $service = Service::create([
            'name' => 'Cuci Kering',
            'unit' => 'kg',
            'price' => 6000,
            'price_max' => 8000,
            'duration_hours' => 24,
        ]);

        $c1 = Customer::create(['name' => 'Dewi Lestari', 'phone' => '081200001111']);
        $c2 = Customer::create(['name' => 'Agus Pratama', 'phone' => '089988887777']);

        Order::create([
            'code' => 'LDR-20261229-AAAA',
            'customer_id' => $c1->id,
            'service_id' => $service->id,
            'user_id' => $admin->id,
            'quantity' => 3,
            'unit_price' => 6000,
            'total' => 18000,
            'status' => 'diterima',
            'payment_status' => 'belum',
            'estimated_at' => now()->addHours(24),
            'paid_amount' => 0,
        ]);

        Order::create([
            'code' => 'LDR-20261229-BBBB',
            'customer_id' => $c2->id,
            'service_id' => $service->id,
            'user_id' => $admin->id,
            'quantity' => 2,
            'unit_price' => 7000,
            'total' => 14000,
            'status' => 'diterima',
            'payment_status' => 'lunas',
            'estimated_at' => now()->addHours(24),
            'paid_amount' => 14000,
        ]);

        // Search by code
        $this->actingAs($admin)->get('/orders?q=AAAA')
            ->assertOk()
            ->assertSee('LDR-20261229-AAAA')
            ->assertDontSee('LDR-20261229-BBBB');

        // Search by name
        $this->actingAs($admin)->get('/orders?q=Agus')
            ->assertOk()
            ->assertSee('LDR-20261229-BBBB')
            ->assertDontSee('LDR-20261229-AAAA');

        // Search by phone
        $this->actingAs($admin)->get('/orders?q=081200001111')
            ->assertOk()
            ->assertSee('Dewi Lestari')
            ->assertDontSee('Agus Pratama');
    }

    public function test_print_page_displays_two_receipts_and_window_print(): void
    {
        $admin = User::factory()->create(['name' => 'Kasir Satu']);
        $customer = Customer::create(['name' => 'Tono', 'phone' => '081355566677']);
        $service = Service::create([
            'name' => 'Cuci Setrika',
            'unit' => 'kg',
            'price' => 7000,
            'price_max' => 9000,
            'duration_hours' => 24,
        ]);

        $order = Order::create([
            'code' => 'LDR-20261229-PRNT',
            'customer_id' => $customer->id,
            'service_id' => $service->id,
            'user_id' => $admin->id,
            'quantity' => 5,
            'unit_price' => 8000,
            'total' => 40000,
            'status' => 'diterima',
            'payment_status' => 'dp',
            'estimated_at' => now()->addHours(24),
            'paid_amount' => 20000,
            'condition_note' => 'Kancing kemeja kurang 1',
        ]);

        $response = $this->actingAs($admin)->get("/orders/{$order->id}/print");

        $response->assertOk();
        $response->assertSee('window.print()', false);
        $response->assertSee('NOTA PELANGGAN');
        $response->assertSee('LABEL CUCIAN (TEMPEL DI PAKAIAN)');
        $response->assertSee('LDR-20261229-PRNT');
        $response->assertSee('Tono');
        $response->assertSee('081355566677');
        $response->assertSee('Kancing kemeja kurang 1');
        $response->assertSee('Rp 40.000');
        $response->assertSee('Rp 20.000');
    }
}

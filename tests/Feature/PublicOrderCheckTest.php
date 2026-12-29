<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class PublicOrderCheckTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_cek_displays_order_status_without_customer_name_or_phone(): void
    {
        $admin = User::factory()->create(['name' => 'Admin Rahasia']);
        $customer = Customer::create([
            'name' => 'Pelanggan Rahasia',
            'phone' => '081299990000',
        ]);
        $service = Service::create([
            'name' => 'Cuci Setrika Wangi',
            'unit' => 'kg',
            'price' => 8000,
            'price_max' => 10000,
            'duration_hours' => 24,
        ]);

        $order = Order::create([
            'code' => 'LDR-261229-CEK8899A',
            'customer_id' => $customer->id,
            'service_id' => $service->id,
            'user_id' => $admin->id,
            'quantity' => 5,
            'unit_price' => 10000,
            'total' => 50000,
            'status' => 'diproses',
            'payment_status' => 'dp',
            'estimated_at' => Carbon::create(2026, 12, 30, 14, 30, 0),
            'paid_amount' => 20000,
            'condition_note' => 'Catatan internal',
        ]);

        // Form awal tanpa query
        $this->get('/cek')
            ->assertOk()
            ->assertSee('Cek Status Cucian')
            ->assertSee('Kode Nota');

        // Pencarian GET tanpa login (termasuk huruf kecil)
        $response = $this->get('/cek?code=ldr-261229-cek8899a');
        $response->assertOk();
        $response->assertSee('LDR-261229-CEK8899A');
        $response->assertSee('Cuci Setrika Wangi');
        $response->assertSee('Diproses');
        $response->assertSee('30/12/2026 14:30');
        $response->assertSee('DP');
        $response->assertSee('Rp 30.000');

        // Tidak boleh menampilkan nama pelanggan, nomor HP, ataupun nama admin
        $response->assertDontSee('Pelanggan Rahasia');
        $response->assertDontSee('081299990000');
        $response->assertDontSee('6281299990000');
        $response->assertDontSee('Admin Rahasia');

        // Pencarian kode tidak ditemukan
        $this->get('/cek?code=LDR-TIDAK-ADA')
            ->assertOk()
            ->assertSee('tidak ditemukan');
    }

    public function test_public_cek_route_is_rate_limited_by_throttle(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->get('/cek')->assertOk();
        }

        $this->get('/cek')->assertStatus(429);
    }
}

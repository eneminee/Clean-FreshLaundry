<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_dashboard_or_services(): void
    {
        $service = Service::create([
            'name' => 'Cuci Kering',
            'unit' => 'kg',
            'price' => 6000,
            'price_max' => 8000,
            'duration_hours' => 24,
        ]);

        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/services')->assertRedirect('/login');
        $this->get('/services/create')->assertRedirect('/login');
        $this->post('/services', [])->assertRedirect('/login');
        $this->get("/services/{$service->id}/edit")->assertRedirect('/login');
        $this->put("/services/{$service->id}", [])->assertRedirect('/login');
        $this->delete("/services/{$service->id}")->assertRedirect('/login');
    }

    public function test_service_show_route_is_not_registered(): void
    {
        $user = User::factory()->create();
        $service = Service::create([
            'name' => 'Cuci Kering',
            'unit' => 'kg',
            'price' => 6000,
            'price_max' => 8000,
            'duration_hours' => 24,
        ]);

        $this->assertFalse(Route::has('services.show'));
        $this->actingAs($user)->get("/services/{$service->id}")->assertStatus(405);
    }

    public function test_dashboard_uses_bootstrap_layout_with_navbar_and_logout_form(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('bootstrap@5.3.3', false);
        $response->assertSee('Dashboard');
        $response->assertSee('Pesanan');
        $response->assertSee('Layanan');
        $response->assertSee('/logout', false);
        $response->assertSee('Keluar');
    }

    public function test_service_model_has_expected_fillable_attributes(): void
    {
        $service = new Service();

        $this->assertSame(
            ['name', 'unit', 'price', 'price_max', 'duration_hours'],
            $service->getFillable()
        );
    }

    public function test_authenticated_user_can_list_create_and_update_services(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/services')
            ->assertOk()
            ->assertSee('Kelola Layanan')
            ->assertSee('Belum ada data layanan');

        $this->actingAs($user)->get('/services/create')->assertOk();

        $storeResponse = $this->actingAs($user)->post('/services', [
            'name' => 'Cuci Setrika',
            'unit' => 'kg',
            'price' => 7000,
            'price_max' => 10000,
            'duration_hours' => 48,
        ]);

        $storeResponse->assertRedirect('/services');
        $storeResponse->assertSessionHas('success');

        $service = Service::where('name', 'Cuci Setrika')->firstOrFail();

        $this->actingAs($user)
            ->get('/services')
            ->assertOk()
            ->assertSee('Cuci Setrika')
            ->assertSee('Rp 7.000')
            ->assertSee('Rp 10.000')
            ->assertSee('48 jam');

        $this->actingAs($user)->get("/services/{$service->id}/edit")->assertOk();

        $updateResponse = $this->actingAs($user)->put("/services/{$service->id}", [
            'name' => 'Cuci Jas',
            'unit' => 'pcs',
            'price' => 25000,
            'price_max' => 35000,
            'duration_hours' => 72,
        ]);

        $updateResponse->assertRedirect('/services');
        $updateResponse->assertSessionHas('success');

        $this->assertDatabaseHas('services', [
            'id' => $service->id,
            'name' => 'Cuci Jas',
            'unit' => 'pcs',
            'price' => 25000,
            'price_max' => 35000,
            'duration_hours' => 72,
        ]);
    }

    public function test_service_validation_rules_are_enforced_on_store_and_update(): void
    {
        $user = User::factory()->create();
        $service = Service::create([
            'name' => 'Setrika Saja',
            'unit' => 'kg',
            'price' => 5000,
            'price_max' => 7000,
            'duration_hours' => 12,
        ]);

        $invalidPayloads = [
            ['name' => '', 'unit' => 'kg', 'price' => 5000, 'price_max' => 7000, 'duration_hours' => 12, 'errorField' => 'name'],
            ['name' => 'Test', 'unit' => 'liter', 'price' => 5000, 'price_max' => 7000, 'duration_hours' => 12, 'errorField' => 'unit'],
            ['name' => 'Test', 'unit' => 'kg', 'price' => 0, 'price_max' => 7000, 'duration_hours' => 12, 'errorField' => 'price'],
            ['name' => 'Test', 'unit' => 'kg', 'price' => '1500.5', 'price_max' => 7000, 'duration_hours' => 12, 'errorField' => 'price'],
            ['name' => 'Test', 'unit' => 'kg', 'price' => 7000, 'price_max' => '', 'duration_hours' => 12, 'errorField' => 'price_max'],
            ['name' => 'Test', 'unit' => 'kg', 'price' => 7000, 'price_max' => 6000, 'duration_hours' => 12, 'errorField' => 'price_max'],
            ['name' => 'Test', 'unit' => 'pcs', 'price' => 5000, 'price_max' => 5000, 'duration_hours' => 0, 'errorField' => 'duration_hours'],
            ['name' => 'Test', 'unit' => 'pcs', 'price' => 5000, 'price_max' => 5000, 'duration_hours' => '2.5', 'errorField' => 'duration_hours'],
        ];

        foreach ($invalidPayloads as $payload) {
            $errorField = $payload['errorField'];
            unset($payload['errorField']);

            $this->actingAs($user)
                ->post('/services', $payload)
                ->assertSessionHasErrors($errorField);

            $this->actingAs($user)
                ->put("/services/{$service->id}", $payload)
                ->assertSessionHasErrors($errorField);
        }
    }

    public function test_unused_service_can_be_deleted(): void
    {
        $user = User::factory()->create();
        $service = Service::create([
            'name' => 'Cuci Selimut',
            'unit' => 'pcs',
            'price' => 15000,
            'price_max' => 25000,
            'duration_hours' => 48,
        ]);

        $response = $this->actingAs($user)->delete("/services/{$service->id}");

        $response->assertRedirect('/services');
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('services', ['id' => $service->id]);
    }

    public function test_service_used_by_an_order_cannot_be_deleted_and_shows_message(): void
    {
        $user = User::factory()->create();
        $service = Service::create([
            'name' => 'Cuci Kilat',
            'unit' => 'kg',
            'price' => 12000,
            'price_max' => 15000,
            'duration_hours' => 6,
        ]);

        $customerId = DB::table('customers')->insertGetId([
            'name' => 'Budi',
            'phone' => '081234567890',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('orders')->insert([
            'code' => 'ORD-001',
            'customer_id' => $customerId,
            'service_id' => $service->id,
            'user_id' => $user->id,
            'quantity' => 2.00,
            'unit_price' => 12000,
            'total' => 24000,
            'status' => 'diterima',
            'payment_status' => 'belum',
            'estimated_at' => now()->addHours(6),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->actingAs($user)
            ->followingRedirects()
            ->delete("/services/{$service->id}");

        $response->assertOk();
        $response->assertSee('Layanan tidak dapat dihapus karena sudah dipakai pesanan.');
        $this->assertDatabaseHas('services', ['id' => $service->id]);
    }
}

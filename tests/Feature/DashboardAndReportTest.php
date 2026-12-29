<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class DashboardAndReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_reports_or_export_csv(): void
    {
        $this->get('/reports')->assertRedirect('/login');
        $this->get('/reports/export')->assertRedirect('/login');
    }

    public function test_dashboard_displays_summary_cards_and_seven_day_chart(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 29, 12, 0, 0));

        try {
            $admin = User::factory()->create(['name' => 'Admin Utama']);
            $customer = Customer::create(['name' => 'Nadia', 'phone' => '081234567800']);
            $service = Service::create([
                'name' => 'Cuci Setrika',
                'unit' => 'kg',
                'price' => 7000,
                'price_max' => 10000,
                'duration_hours' => 24,
            ]);

            // Hari ini (29 Des): status diterima, dp (total 40.000, dibayar 15.000 -> sisa 25.000)
            $this->createOrderWithCreatedAt(
                'LDR-261229-TODAY1',
                $customer->id,
                $service->id,
                $admin->id,
                40000,
                15000,
                'diterima',
                'dp',
                Carbon::create(2026, 12, 29, 9, 0, 0)
            );

            // Hari ini (29 Des): status diproses, lunas (total 30.000)
            $this->createOrderWithCreatedAt(
                'LDR-261229-TODAY2',
                $customer->id,
                $service->id,
                $admin->id,
                30000,
                30000,
                'diproses',
                'lunas',
                Carbon::create(2026, 12, 29, 10, 30, 0)
            );

            // 2 hari lalu (27 Des): status selesai (siap diambil), belum bayar (total 20.000)
            $this->createOrderWithCreatedAt(
                'LDR-261227-READY1',
                $customer->id,
                $service->id,
                $admin->id,
                20000,
                0,
                'selesai',
                'belum',
                Carbon::create(2026, 12, 27, 14, 0, 0)
            );

            // 10 hari lalu (di luar jendela 7 hari): status diproses, belum bayar (total 50.000, dibayar 10.000 -> sisa 40.000)
            $this->createOrderWithCreatedAt(
                'LDR-261219-OLD001',
                $customer->id,
                $service->id,
                $admin->id,
                50000,
                10000,
                'diproses',
                'dp',
                Carbon::create(2026, 12, 19, 8, 0, 0)
            );

            $response = $this->actingAs($admin)->get('/dashboard');

            $response->assertOk();
            $response->assertSee('Clean &amp; Fresh Laundry', false);
            $response->assertSee('Laporan');
            $response->assertSee('Pesanan Hari Ini');
            $response->assertSee('Sedang Diproses');
            $response->assertSee('Siap Diambil');
            $response->assertSee('Total Tagihan Belum Lunas');
            $response->assertSee('chart.js', false);
            $response->assertSee('Grafik Nilai Pesanan 7 Hari Terakhir');

            // Total unpaid = 25.000 + 20.000 + 40.000 = 85.000 dari 3 pesanan
            $response->assertViewHas('todayOrdersCount', 2);
            $response->assertViewHas('processingOrdersCount', 2);
            $response->assertViewHas('readyOrdersCount', 1);
            $response->assertViewHas('unpaidOrdersCount', 3);
            $response->assertViewHas('unpaidAmountTotal', 85000);
            $response->assertViewHas('chartSevenDayTotal', 90000);
            $response->assertViewHas('chartLabels', [
                '23 Des', '24 Des', '25 Des', '26 Des', '27 Des', '28 Des', '29 Des',
            ]);
            $response->assertViewHas('chartValues', [0, 0, 0, 0, 20000, 0, 70000]);

            $response->assertSee('Rp 85.000');
            $response->assertSee('Dari 3 pesanan belum lunas');
            $response->assertSee('Total 7 Hari: Rp 90.000');
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_reports_page_filters_daily_and_monthly_by_created_at(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 29, 15, 0, 0));

        try {
            $admin = User::factory()->create();
            $customer = Customer::create(['name' => 'Raka', 'phone' => '081233344455']);
            $service = Service::create([
                'name' => 'Cuci Kering',
                'unit' => 'kg',
                'price' => 6000,
                'price_max' => 8000,
                'duration_hours' => 48,
            ]);

            // Masuk 29 Des, estimasi selesai 31 Des
            $this->createOrderWithCreatedAt(
                'LDR-261229-RPT001',
                $customer->id,
                $service->id,
                $admin->id,
                50000,
                20000,
                'diterima',
                'dp',
                Carbon::create(2026, 12, 29, 11, 0, 0)
            );

            // Masuk 28 Des
            $this->createOrderWithCreatedAt(
                'LDR-261228-RPT002',
                $customer->id,
                $service->id,
                $admin->id,
                30000,
                30000,
                'selesai',
                'lunas',
                Carbon::create(2026, 12, 28, 16, 0, 0)
            );

            // Masuk 15 Nov (bulan berbeda)
            $this->createOrderWithCreatedAt(
                'LDR-261115-RPT003',
                $customer->id,
                $service->id,
                $admin->id,
                40000,
                0,
                'diambil',
                'belum',
                Carbon::create(2026, 11, 15, 10, 0, 0)
            );

            // Filter harian 2026-12-29
            $daily = $this->actingAs($admin)->get('/reports?period=daily&date=2026-12-29');
            $daily->assertOk();
            $daily->assertSee('LDR-261229-RPT001');
            $daily->assertDontSee('LDR-261228-RPT002');
            $daily->assertDontSee('LDR-261115-RPT003');
            $daily->assertSee('window.print()', false);
            $daily->assertSee('Cetak / Simpan PDF');
            $daily->assertSee('Ekspor CSV');
            $daily->assertViewHas('summary', [
                'order_count' => 1,
                'total_amount' => 50000,
                'paid_amount' => 20000,
                'remaining_amount' => 30000,
            ]);

            // Filter bulanan 2026-12
            $monthly = $this->actingAs($admin)->get('/reports?period=monthly&month=2026-12');
            $monthly->assertOk();
            $monthly->assertSee('LDR-261229-RPT001');
            $monthly->assertSee('LDR-261228-RPT002');
            $monthly->assertDontSee('LDR-261115-RPT003');
            $monthly->assertViewHas('summary', [
                'order_count' => 2,
                'total_amount' => 80000,
                'paid_amount' => 50000,
                'remaining_amount' => 30000,
            ]);
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_reports_csv_export_returns_excel_friendly_utf8_csv_matching_filter(): void
    {
        $admin = User::factory()->create();
        $customer = Customer::create(['name' => 'Sinta Dewi', 'phone' => '081277788899']);
        $service = Service::create([
            'name' => 'Cuci Selimut',
            'unit' => 'pcs',
            'price' => 15000,
            'price_max' => 25000,
            'duration_hours' => 48,
        ]);

        $this->createOrderWithCreatedAt(
            'LDR-261229-CSV001',
            $customer->id,
            $service->id,
            $admin->id,
            45000,
            15000,
            'diproses',
            'dp',
            Carbon::create(2026, 12, 29, 13, 15, 0)
        );

        $this->createOrderWithCreatedAt(
            'LDR-261210-CSV002',
            $customer->id,
            $service->id,
            $admin->id,
            25000,
            25000,
            'selesai',
            'lunas',
            Carbon::create(2026, 12, 10, 9, 0, 0)
        );

        $response = $this->actingAs($admin)->get('/reports/export?period=daily&date=2026-12-29');

        $response->assertOk();
        $this->assertStringContainsString('text/csv', (string) $response->headers->get('Content-Type'));
        $this->assertStringContainsString(
            'laporan-pesanan-harian-2026-12-29.csv',
            (string) $response->headers->get('Content-Disposition')
        );

        $content = $response->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $content);

        $withoutBom = substr($content, 3);
        $lines = array_values(array_filter(preg_split("/\r\n|\n|\r/", $withoutBom)));
        $rows = array_map('str_getcsv', $lines);

        $this->assertCount(3, $rows); // Header + 1 row + TOTAL row
        $this->assertSame('Kode Nota', $rows[0][2]);
        $this->assertSame('LDR-261229-CSV001', $rows[1][2]);
        $this->assertSame('Sinta Dewi', $rows[1][3]);
        $this->assertSame('45000', $rows[1][10]);
        $this->assertSame('15000', $rows[1][11]);
        $this->assertSame('30000', $rows[1][12]);
        $this->assertSame('TOTAL', $rows[2][2]);
        $this->assertSame('45000', $rows[2][10]);
        $this->assertSame('15000', $rows[2][11]);
        $this->assertSame('30000', $rows[2][12]);
    }

    public function test_theme_brand_and_back_buttons_exist_on_forms_and_detail_pages(): void
    {
        $admin = User::factory()->create();
        $customer = Customer::create(['name' => 'Bagus', 'phone' => '081200099988']);
        $service = Service::create([
            'name' => 'Cuci Reguler',
            'unit' => 'kg',
            'price' => 6000,
            'price_max' => 8000,
            'duration_hours' => 24,
        ]);

        $order = $this->createOrderWithCreatedAt(
            'LDR-261229-UI0001',
            $customer->id,
            $service->id,
            $admin->id,
            18000,
            0,
            'diterima',
            'belum',
            now()
        );

        $this->get('/login')->assertOk()->assertSee('Clean &amp; Fresh Laundry', false);
        $this->get('/cek')->assertOk()->assertSee('Clean &amp; Fresh Laundry', false);

        $this->actingAs($admin)->get('/services/create')->assertOk()->assertSee('Kembali');
        $this->actingAs($admin)->get("/services/{$service->id}/edit")->assertOk()->assertSee('Kembali');
        $this->actingAs($admin)->get('/orders/create')->assertOk()->assertSee('Kembali');
        $this->actingAs($admin)->get("/orders/{$order->id}")->assertOk()->assertSee('Kembali');
        $this->actingAs($admin)->get("/orders/{$order->id}/print")
            ->assertOk()
            ->assertSee('Clean &amp; Fresh Laundry', false)
            ->assertSee('Kembali');
    }

    private function createOrderWithCreatedAt(
        string $code,
        int $customerId,
        int $serviceId,
        int $userId,
        int $total,
        int $paidAmount,
        string $status,
        string $paymentStatus,
        Carbon $createdAt
    ): Order {
        $order = new Order([
            'code' => $code,
            'customer_id' => $customerId,
            'service_id' => $serviceId,
            'user_id' => $userId,
            'quantity' => 3,
            'unit_price' => (int) ($total / 3),
            'total' => $total,
            'status' => $status,
            'payment_status' => $paymentStatus,
            'estimated_at' => $createdAt->copy()->addHours(24),
            'paid_amount' => $paidAmount,
        ]);

        $order->created_at = $createdAt;
        $order->updated_at = $createdAt;
        $order->save();

        return $order;
    }
}

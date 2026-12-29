<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan ringkasan statistik dan grafik nilai pesanan 7 hari terakhir.
     */
    public function __invoke(): View
    {
        $today = now();
        $todayStart = $today->copy()->startOfDay();
        $todayEnd = $today->copy()->endOfDay();

        $todayOrdersCount = Order::query()
            ->whereBetween('created_at', [$todayStart, $todayEnd])
            ->count();

        $processingOrdersCount = Order::query()
            ->where('status', 'diproses')
            ->count();

        $readyOrdersCount = Order::query()
            ->where('status', 'selesai')
            ->count();

        $unpaidSummary = Order::query()
            ->where('payment_status', '!=', 'lunas')
            ->selectRaw('COUNT(*) as order_count, COALESCE(SUM(total), 0) as total_sum, COALESCE(SUM(paid_amount), 0) as paid_sum')
            ->first();

        $unpaidOrdersCount = (int) ($unpaidSummary->order_count ?? 0);
        $unpaidAmountTotal = max(
            0,
            (int) ($unpaidSummary->total_sum ?? 0) - (int) ($unpaidSummary->paid_sum ?? 0)
        );

        $chartStart = $today->copy()->subDays(6)->startOfDay();
        $recentOrders = Order::query()
            ->whereBetween('created_at', [$chartStart, $todayEnd])
            ->get(['created_at', 'total']);

        $totalsByDate = [];
        foreach ($recentOrders as $order) {
            $dateKey = $order->created_at->format('Y-m-d');
            $totalsByDate[$dateKey] = ($totalsByDate[$dateKey] ?? 0) + (int) $order->total;
        }

        $monthNames = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        $chartLabels = [];
        $chartValues = [];

        for ($offset = 6; $offset >= 0; $offset--) {
            $day = $today->copy()->subDays($offset);
            $dateKey = $day->format('Y-m-d');
            $chartLabels[] = $day->format('d') . ' ' . $monthNames[(int) $day->format('n')];
            $chartValues[] = (int) ($totalsByDate[$dateKey] ?? 0);
        }

        $chartSevenDayTotal = array_sum($chartValues);

        return view('dashboard', compact(
            'todayOrdersCount',
            'processingOrdersCount',
            'readyOrdersCount',
            'unpaidOrdersCount',
            'unpaidAmountTotal',
            'chartLabels',
            'chartValues',
            'chartSevenDayTotal'
        ));
    }
}

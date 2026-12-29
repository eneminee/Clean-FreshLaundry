<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /**
     * Menampilkan halaman laporan pesanan harian/bulanan berdasarkan tanggal pesanan masuk.
     */
    public function index(Request $request): View
    {
        $report = $this->buildReportData($request);

        return view('reports.index', $report);
    }

    /**
     * Mengekspor data laporan ke format CSV agar dapat dibuka di Excel.
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $report = $this->buildReportData($request);
        $suffix = $report['period'] === 'monthly' ? $report['month'] : $report['date'];
        $filename = 'laporan-pesanan-' . ($report['period'] === 'monthly' ? 'bulanan' : 'harian') . '-' . $suffix . '.csv';

        return response()->streamDownload(function () use ($report): void {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM agar Excel membaca karakter dan format UTF-8 dengan benar
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'No',
                'Tanggal Masuk',
                'Kode Nota',
                'Pelanggan',
                'No HP',
                'Layanan',
                'Berat (kg)',
                'Harga/kg',
                'Status Pesanan',
                'Status Pembayaran',
                'Nilai Pesanan',
                'Sudah Dibayar',
                'Sisa Tagihan',
            ]);

            foreach ($report['orders'] as $index => $order) {
                fputcsv($handle, [
                    $index + 1,
                    $order->created_at->format('Y-m-d H:i'),
                    $this->safeCsvCell($order->code),
                    $this->safeCsvCell($order->customer->name),
                    $this->safeCsvCell($order->customer->phone),
                    $this->safeCsvCell($order->service->name),
                    $order->quantity,
                    $order->unit_price,
                    $order->statusLabel(),
                    $order->paymentStatusLabel(),
                    $order->total,
                    $order->paid_amount,
                    $order->remainingAmount(),
                ]);
            }

            fputcsv($handle, [
                '',
                '',
                'TOTAL',
                $report['summary']['order_count'] . ' pesanan',
                '',
                '',
                '',
                '',
                '',
                '',
                $report['summary']['total_amount'],
                $report['summary']['paid_amount'],
                $report['summary']['remaining_amount'],
            ]);

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Menyusun filter periode, daftar pesanan, dan ringkasan laporan.
     *
     * @return array<string, mixed>
     */
    private function buildReportData(Request $request): array
    {
        $now = CarbonImmutable::now();
        $period = $request->query('period') === 'monthly' ? 'monthly' : 'daily';

        $rawDate = (string) $request->query('date', $now->format('Y-m-d'));
        $parsedDate = CarbonImmutable::createFromFormat('Y-m-d', $rawDate);
        $date = ($parsedDate !== false && $parsedDate->format('Y-m-d') === $rawDate)
            ? $rawDate
            : $now->format('Y-m-d');

        $rawMonth = (string) $request->query('month', $now->format('Y-m'));
        $parsedMonth = CarbonImmutable::createFromFormat('Y-m', $rawMonth);
        $month = ($parsedMonth !== false && $parsedMonth->format('Y-m') === $rawMonth)
            ? $rawMonth
            : $now->format('Y-m');

        $monthNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        if ($period === 'monthly') {
            $anchor = CarbonImmutable::createFromFormat('Y-m', $month);
            $start = $anchor->startOfMonth();
            $end = $anchor->endOfMonth();
            $periodLabel = 'Bulanan — ' . $monthNames[(int) $anchor->format('n')] . ' ' . $anchor->format('Y');
        } else {
            $anchor = CarbonImmutable::createFromFormat('Y-m-d', $date);
            $start = $anchor->startOfDay();
            $end = $anchor->endOfDay();
            $periodLabel = 'Harian — ' . $anchor->format('d') . ' ' . $monthNames[(int) $anchor->format('n')] . ' ' . $anchor->format('Y');
        }

        $orders = Order::query()
            ->with(['customer', 'service', 'user'])
            ->whereBetween('created_at', [$start, $end])
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();

        $summary = [
            'order_count' => $orders->count(),
            'total_amount' => (int) $orders->sum('total'),
            'paid_amount' => (int) $orders->sum('paid_amount'),
            'remaining_amount' => (int) $orders->sum(fn (Order $order): int => $order->remainingAmount()),
        ];

        return compact('period', 'date', 'month', 'periodLabel', 'orders', 'summary');
    }

    /**
     * Mencegah formula injection saat berkas CSV dibuka di aplikasi spreadsheet.
     */
    private function safeCsvCell(string $value): string
    {
        if ($value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $value;
        }

        return $value;
    }
}

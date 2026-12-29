@extends('layouts.app')

@section('title', 'Laporan Pesanan - Clean & Fresh Laundry')

@push('styles')
<style>
    @media print {
        body.cf-body {
            background: #ffffff !important;
        }

        main.container {
            max-width: 100% !important;
            padding: 0 !important;
        }

        .cf-card,
        .cf-stat-card {
            box-shadow: none !important;
            border: 1px solid #cbd5e1 !important;
        }
    }
</style>
@endpush

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 d-print-none">
        <div>
            <h1 class="h3 cf-page-title mb-1">Laporan Pesanan</h1>
            <p class="text-muted cf-subtitle mb-0">
                Rekap transaksi berdasarkan tanggal pesanan masuk.
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2 cf-mobile-actions">
            <a
                href="{{ route('reports.export', ['period' => $period, 'date' => $date, 'month' => $month]) }}"
                class="btn btn-success"
            >
                Ekspor CSV
            </a>
            <button type="button" onclick="window.print()" class="btn btn-outline-primary">
                Cetak / Simpan PDF
            </button>
        </div>
    </div>

    {{-- Header khusus saat dicetak / simpan PDF --}}
    <div class="d-none d-print-block mb-3 border-bottom pb-2">
        <div class="fw-bold fs-4">Clean &amp; Fresh Laundry</div>
        <div class="small">Laporan Pesanan ({{ $periodLabel }}) &bull; Dicetak {{ now()->format('d/m/Y H:i') }}</div>
    </div>

    {{-- Filter Harian / Bulanan --}}
    <div class="card cf-card mb-4 d-print-none">
        <div class="card-body">
            <form method="GET" action="{{ route('reports.index') }}" class="row g-2 align-items-end" id="reportFilterForm">
                <div class="col-12 col-sm-4 col-md-3">
                    <label for="period" class="form-label small fw-semibold">Jenis Laporan</label>
                    <select id="period" name="period" class="form-select">
                        <option value="daily" @selected($period === 'daily')>Harian</option>
                        <option value="monthly" @selected($period === 'monthly')>Bulanan</option>
                    </select>
                </div>

                <div class="col-12 col-sm-5 col-md-3 {{ $period === 'daily' ? '' : 'd-none' }}" id="dailyInputGroup">
                    <label for="date" class="form-label small fw-semibold">Tanggal Masuk</label>
                    <input
                        type="date"
                        id="date"
                        name="date"
                        value="{{ $date }}"
                        class="form-control"
                    >
                </div>

                <div class="col-12 col-sm-5 col-md-3 {{ $period === 'monthly' ? '' : 'd-none' }}" id="monthlyInputGroup">
                    <label for="month" class="form-label small fw-semibold">Bulan Masuk</label>
                    <input
                        type="month"
                        id="month"
                        name="month"
                        value="{{ $month }}"
                        class="form-control"
                    >
                </div>

                <div class="col-12 col-sm-auto d-flex gap-2 cf-mobile-actions">
                    <button type="submit" class="btn btn-primary">Tampilkan</button>
                    <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Ringkasan Angka Laporan --}}
    <div class="mb-2 small text-muted fw-semibold d-print-none">
        Periode: {{ $periodLabel }}
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="cf-stat-card cf-stat-primary p-3 h-100">
                <div class="small text-muted mb-1">Jumlah Pesanan</div>
                <div class="fs-3 fw-bold cf-stat-value text-primary">{{ $summary['order_count'] }}</div>
                <div class="small text-muted">Transaksi masuk</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="cf-stat-card cf-stat-info p-3 h-100">
                <div class="small text-muted mb-1">Nilai Pesanan</div>
                <div class="fs-3 fw-bold cf-stat-value" style="color: #0369a1;">
                    Rp {{ number_format($summary['total_amount'], 0, ',', '.') }}
                </div>
                <div class="small text-muted">Total tagihan periode ini</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="cf-stat-card cf-stat-success p-3 h-100">
                <div class="small text-muted mb-1">Sudah Dibayar</div>
                <div class="fs-3 fw-bold cf-stat-value text-success">
                    Rp {{ number_format($summary['paid_amount'], 0, ',', '.') }}
                </div>
                <div class="small text-muted">Total pembayaran masuk</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="cf-stat-card cf-stat-warning p-3 h-100">
                <div class="small text-muted mb-1">Sisa Tagihan</div>
                <div class="fs-3 fw-bold cf-stat-value text-danger">
                    Rp {{ number_format($summary['remaining_amount'], 0, ',', '.') }}
                </div>
                <div class="small text-muted">Belum dilunasi pelanggan</div>
            </div>
        </div>
    </div>

    {{-- Tabel Detail Pesanan --}}
    <div class="card cf-card">
        <div class="card-header cf-card-header py-3 d-flex justify-content-between align-items-center">
            <h2 class="h5 mb-0">Rincian Pesanan</h2>
            <span class="small text-muted">{{ $periodLabel }}</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 cf-table">
                    <thead>
                        <tr>
                            <th scope="col" class="ps-3">No</th>
                            <th scope="col">Tanggal Masuk</th>
                            <th scope="col">Kode Nota</th>
                            <th scope="col">Pelanggan</th>
                            <th scope="col">Layanan</th>
                            <th scope="col">Status</th>
                            <th scope="col">Pembayaran</th>
                            <th scope="col" class="text-end">Nilai Pesanan</th>
                            <th scope="col" class="text-end">Sudah Dibayar</th>
                            <th scope="col" class="text-end pe-3">Sisa Tagihan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                            <tr>
                                <td class="ps-3">{{ $loop->iteration }}</td>
                                <td class="text-nowrap small">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                <td class="text-nowrap">
                                    <a href="{{ route('orders.show', $order) }}" class="fw-semibold text-decoration-none d-print-none">
                                        {{ $order->code }}
                                    </a>
                                    <span class="d-none d-print-inline fw-semibold">{{ $order->code }}</span>
                                </td>
                                <td>
                                    <div class="fw-medium">{{ $order->customer->name }}</div>
                                    <div class="small text-muted">{{ $order->customer->phone }}</div>
                                </td>
                                <td>{{ $order->service->name }} ({{ $order->quantity }} kg)</td>
                                <td>
                                    <span class="badge text-bg-info">{{ $order->statusLabel() }}</span>
                                </td>
                                <td>
                                    @php
                                        $paymentBadge = match ($order->payment_status) {
                                            'lunas' => 'text-bg-success',
                                            'dp' => 'text-bg-warning',
                                            default => 'text-bg-danger',
                                        };
                                    @endphp
                                    <span class="badge {{ $paymentBadge }}">{{ $order->paymentStatusLabel() }}</span>
                                </td>
                                <td class="text-end text-nowrap">
                                    Rp {{ number_format($order->total, 0, ',', '.') }}
                                </td>
                                <td class="text-end text-nowrap text-success">
                                    Rp {{ number_format($order->paid_amount, 0, ',', '.') }}
                                </td>
                                <td class="text-end text-nowrap pe-3 {{ $order->remainingAmount() > 0 ? 'text-danger fw-semibold' : 'text-muted' }}">
                                    Rp {{ number_format($order->remainingAmount(), 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted py-4">
                                    Tidak ada pesanan pada periode {{ $periodLabel }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if ($orders->isNotEmpty())
                        <tfoot>
                            <tr>
                                <td colspan="7" class="ps-3">Total ({{ $summary['order_count'] }} pesanan)</td>
                                <td class="text-end text-nowrap">
                                    Rp {{ number_format($summary['total_amount'], 0, ',', '.') }}
                                </td>
                                <td class="text-end text-nowrap">
                                    Rp {{ number_format($summary['paid_amount'], 0, ',', '.') }}
                                </td>
                                <td class="text-end text-nowrap pe-3">
                                    Rp {{ number_format($summary['remaining_amount'], 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const periodSelect = document.getElementById('period');
        const dailyGroup = document.getElementById('dailyInputGroup');
        const monthlyGroup = document.getElementById('monthlyInputGroup');

        if (!periodSelect || !dailyGroup || !monthlyGroup) {
            return;
        }

        const toggleInputs = () => {
            const isMonthly = periodSelect.value === 'monthly';
            dailyGroup.classList.toggle('d-none', isMonthly);
            monthlyGroup.classList.toggle('d-none', !isMonthly);
        };

        periodSelect.addEventListener('change', toggleInputs);
        toggleInputs();
    })();
</script>
@endpush

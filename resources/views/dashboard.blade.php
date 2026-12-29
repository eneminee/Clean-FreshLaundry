@extends('layouts.app')

@section('title', 'Dashboard - Clean & Fresh Laundry')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 cf-page-title mb-1">Dashboard Laundry</h1>
            <p class="text-muted cf-subtitle mb-0">
                Selamat datang{{ auth()->user() ? ', ' . auth()->user()->name : '' }} di Clean &amp; Fresh Laundry.
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2 cf-mobile-actions">
            <a href="{{ route('orders.create') }}" class="btn btn-primary">
                + Catat Pesanan
            </a>
            <a href="{{ route('reports.index') }}" class="btn btn-outline-primary">
                Lihat Laporan
            </a>
        </div>
    </div>

    {{-- 4 Kartu Ringkasan --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="cf-stat-card cf-stat-primary p-3 h-100">
                <div class="small text-muted mb-1">Pesanan Hari Ini</div>
                <div class="fs-3 fw-bold cf-stat-value text-primary">{{ $todayOrdersCount }}</div>
                <div class="small text-muted">Masuk tanggal {{ now()->format('d/m/Y') }}</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="cf-stat-card cf-stat-info p-3 h-100">
                <div class="small text-muted mb-1">Sedang Diproses</div>
                <div class="fs-3 fw-bold cf-stat-value" style="color: #0369a1;">{{ $processingOrdersCount }}</div>
                <div class="small text-muted">Status pengerjaan diproses</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="cf-stat-card cf-stat-success p-3 h-100">
                <div class="small text-muted mb-1">Siap Diambil</div>
                <div class="fs-3 fw-bold cf-stat-value text-success">{{ $readyOrdersCount }}</div>
                <div class="small text-muted">Cucian selesai menunggu diambil</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="cf-stat-card cf-stat-warning p-3 h-100">
                <div class="small text-muted mb-1">Total Tagihan Belum Lunas</div>
                <div class="fs-3 fw-bold cf-stat-value text-danger">
                    Rp {{ number_format($unpaidAmountTotal, 0, ',', '.') }}
                </div>
                <div class="small text-muted">Dari {{ $unpaidOrdersCount }} pesanan belum lunas</div>
            </div>
        </div>
    </div>

    {{-- Grafik Nilai Pesanan 7 Hari & Akses Cepat --}}
    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <div class="card cf-card h-100">
                <div class="card-header cf-card-header py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <h2 class="h5 mb-0">Grafik Nilai Pesanan 7 Hari Terakhir</h2>
                        <div class="small text-muted">Total omzet pesanan berdasarkan tanggal masuk</div>
                    </div>
                    <span class="badge text-bg-light border text-primary px-3 py-2">
                        Total 7 Hari: Rp {{ number_format($chartSevenDayTotal, 0, ',', '.') }}
                    </span>
                </div>
                <div class="card-body">
                    <div style="position: relative; height: 280px;">
                        <canvas id="ordersSevenDaysChart" aria-label="Grafik nilai pesanan 7 hari terakhir"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card cf-card h-100">
                <div class="card-header cf-card-header py-3">
                    <h2 class="h5 mb-0">Akses Cepat</h2>
                </div>
                <div class="card-body d-flex flex-column gap-2">
                    <p class="text-muted small mb-2">
                        Kelola operasional harian Clean &amp; Fresh Laundry melalui pintasan di bawah ini.
                    </p>
                    <a href="{{ route('orders.create') }}" class="btn btn-primary text-start">
                        + Catat Pesanan Baru
                    </a>
                    <a href="{{ route('orders.index') }}" class="btn btn-outline-primary text-start">
                        Daftar &amp; Cari Pesanan
                    </a>
                    <a href="{{ route('services.index') }}" class="btn btn-outline-primary text-start">
                        Kelola Daftar Layanan
                    </a>
                    <a href="{{ route('reports.index') }}" class="btn btn-outline-primary text-start">
                        Laporan Harian &amp; Bulanan
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    (function () {
        const canvas = document.getElementById('ordersSevenDaysChart');
        if (!canvas || typeof Chart === 'undefined') {
            return;
        }

        const labels = @json($chartLabels);
        const values = @json($chartValues);

        new Chart(canvas, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Nilai Pesanan (Rp)',
                    data: values,
                    backgroundColor: 'rgba(56, 189, 248, 0.75)',
                    borderColor: '#0284c7',
                    borderWidth: 1.5,
                    borderRadius: 6,
                    maxBarThickness: 42
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                return 'Rp ' + Number(context.raw || 0).toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function (value) {
                                return 'Rp ' + Number(value).toLocaleString('id-ID');
                            }
                        },
                        grid: {
                            color: 'rgba(186, 230, 253, 0.5)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    })();
</script>
@endpush

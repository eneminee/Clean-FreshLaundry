@extends('layouts.app')

@section('title', 'Cetak Nota ' . $order->code . ' - Clean & Fresh Laundry')

@push('styles')
<style>
    .cut-line {
        border-top: 2px dashed #7dd3fc;
        position: relative;
        margin: 1.5rem 0;
    }

    .cut-line-label {
        position: absolute;
        top: -0.75rem;
        left: 50%;
        transform: translateX(-50%);
        background: var(--cf-bg);
        padding: 0 0.75rem;
        font-size: 0.75rem;
        color: #0369a1;
        white-space: nowrap;
    }

    @media print {
        body.cf-body {
            background: #fff !important;
        }

        main.container {
            max-width: 100% !important;
            padding: 0 !important;
        }

        .receipt-card {
            box-shadow: none !important;
            border: 1px solid #000 !important;
            break-inside: avoid;
        }

        .cut-line {
            border-top-color: #000 !important;
        }

        .cut-line-label {
            background: #fff !important;
            color: #000 !important;
        }
    }
</style>
@endpush

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 d-print-none">
        <div>
            <h1 class="h3 cf-page-title mb-1">Cetak Nota Pesanan</h1>
            <p class="text-muted cf-subtitle mb-0">Tersedia 2 nota: nota pelanggan dan label tempel cucian.</p>
        </div>
        <div class="d-flex flex-wrap gap-2 cf-mobile-actions">
            <button type="button" onclick="window.print()" class="btn btn-primary">
                Cetak 2 Nota
            </button>
            <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-primary">
                Detail Pesanan
            </a>
            <a href="{{ route('orders.create') }}" class="btn btn-outline-primary">
                + Catat Pesanan Baru
            </a>
            <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
                Kembali
            </a>
        </div>
    </div>

    <div class="mx-auto" style="max-width: 720px;">
        {{-- Nota 1: Untuk Pelanggan --}}
        <div class="card cf-card receipt-card">
            <div class="card-header cf-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <div class="fw-bold fs-5">Clean &amp; Fresh Laundry</div>
                    <div class="small text-muted">NOTA PELANGGAN</div>
                </div>
                <div class="text-sm-end">
                    <div class="fw-bold">{{ $order->code }}</div>
                    <div class="small text-muted">{{ $order->created_at->format('d/m/Y H:i') }}</div>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-2 mb-3 small">
                    <div class="col-12 col-sm-6">
                        <div class="text-muted">Pelanggan</div>
                        <div class="fw-semibold">{{ $order->customer->name }}</div>
                        <div>{{ $order->customer->phone }}</div>
                    </div>
                    <div class="col-12 col-sm-6 text-sm-end">
                        <div class="text-muted">Kasir / Admin</div>
                        <div class="fw-semibold">{{ $order->user->name }}</div>
                        <div>Status: {{ $order->statusLabel() }}</div>
                    </div>
                </div>

                <div class="table-responsive mb-3">
                    <table class="table table-sm table-bordered mb-0 cf-table">
                        <thead>
                            <tr>
                                <th>Layanan</th>
                                <th class="text-center">Berat</th>
                                <th class="text-end">Harga/kg</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>{{ $order->service->name }}</td>
                                <td class="text-center text-nowrap">{{ $order->quantity }} kg</td>
                                <td class="text-end text-nowrap">Rp {{ number_format($order->unit_price, 0, ',', '.') }}</td>
                                <td class="text-end fw-semibold text-nowrap">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="row g-2 small">
                    <div class="col-12 col-sm-6">
                        <div><strong>Estimasi Selesai:</strong> {{ $order->estimated_at->format('d/m/Y H:i') }}</div>
                        <div><strong>Catatan Kondisi:</strong> {{ $order->condition_note ?: '-' }}</div>
                    </div>
                    <div class="col-12 col-sm-6 text-sm-end">
                        <div>Total Tagihan: <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></div>
                        <div>Jumlah Dibayar: <strong>Rp {{ number_format($order->paid_amount, 0, ',', '.') }}</strong></div>
                        <div>Sisa Bayar: <strong>Rp {{ number_format($order->remainingAmount(), 0, ',', '.') }}</strong></div>
                        <div>Status Pembayaran: <span class="fw-bold">{{ $order->paymentStatusLabel() }}</span></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="cut-line">
            <span class="cut-line-label">Potong di sini — Label Tempel Cucian</span>
        </div>

        {{-- Nota 2: Untuk Ditempel di Cucian --}}
        <div class="card cf-card receipt-card">
            <div class="card-header cf-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <div class="fw-bold">LABEL CUCIAN (TEMPEL DI PAKAIAN)</div>
                    <div class="small text-muted">Clean &amp; Fresh Laundry</div>
                </div>
                <div class="fs-5 fw-bold">{{ $order->code }}</div>
            </div>
            <div class="card-body">
                <div class="row g-2 small">
                    <div class="col-12 col-sm-6">
                        <div><strong>Pelanggan:</strong> {{ $order->customer->name }}</div>
                        <div><strong>No. HP:</strong> {{ $order->customer->phone }}</div>
                        <div><strong>Layanan:</strong> {{ $order->service->name }}</div>
                    </div>
                    <div class="col-12 col-sm-6 text-sm-end">
                        <div><strong>Berat:</strong> {{ $order->quantity }} kg</div>
                        <div><strong>Estimasi Selesai:</strong> {{ $order->estimated_at->format('d/m/Y H:i') }}</div>
                        <div><strong>Pembayaran:</strong> {{ $order->paymentStatusLabel() }}</div>
                    </div>
                    <div class="col-12 pt-2 border-top mt-2">
                        <strong>Catatan Kondisi Pakaian:</strong> {{ $order->condition_note ?: 'Tidak ada catatan khusus.' }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

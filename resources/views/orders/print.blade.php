@extends('layouts.app')

@section('title', 'Cetak Nota ' . $order->code . ' - Sistem Laundry')

@push('styles')
<style>
    .cut-line {
        border-top: 2px dashed #6c757d;
        position: relative;
        margin: 1.5rem 0;
    }

    .cut-line-label {
        position: absolute;
        top: -0.75rem;
        left: 50%;
        transform: translateX(-50%);
        background: #f8f9fa;
        padding: 0 0.75rem;
        font-size: 0.75rem;
        color: #6c757d;
    }

    @media print {
        body {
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

        .cut-line-label {
            background: #fff !important;
        }
    }
</style>
@endpush

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 d-print-none">
        <div>
            <h1 class="h3 mb-1">Cetak Nota Pesanan</h1>
            <p class="text-muted mb-0">Tersedia 2 nota: nota pelanggan dan label tempel cucian.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button type="button" onclick="window.print()" class="btn btn-primary">
                Cetak 2 Nota
            </button>
            <a href="{{ route('orders.create') }}" class="btn btn-outline-primary">
                + Catat Pesanan Baru
            </a>
            <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
                Daftar Pesanan
            </a>
        </div>
    </div>

    <div class="mx-auto" style="max-width: 720px;">
        {{-- Nota 1: Untuk Pelanggan --}}
        <div class="card receipt-card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <div>
                    <div class="fw-bold fs-5">Sistem Laundry</div>
                    <div class="small text-muted">NOTA PELANGGAN</div>
                </div>
                <div class="text-end">
                    <div class="fw-bold">{{ $order->code }}</div>
                    <div class="small text-muted">{{ $order->created_at->format('d/m/Y H:i') }}</div>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-2 mb-3 small">
                    <div class="col-6">
                        <div class="text-muted">Pelanggan</div>
                        <div class="fw-semibold">{{ $order->customer->name }}</div>
                        <div>{{ $order->customer->phone }}</div>
                    </div>
                    <div class="col-6 text-end">
                        <div class="text-muted">Kasir / Admin</div>
                        <div class="fw-semibold">{{ $order->user->name }}</div>
                        <div>Status: {{ $order->statusLabel() }}</div>
                    </div>
                </div>

                <table class="table table-sm table-bordered mb-3">
                    <thead class="table-light">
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
                            <td class="text-center">{{ $order->quantity }} kg</td>
                            <td class="text-end">Rp {{ number_format($order->unit_price, 0, ',', '.') }}</td>
                            <td class="text-end fw-semibold">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>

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
        <div class="card receipt-card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <div>
                    <div class="fw-bold">LABEL CUCIAN (TEMPEL DI PAKAIAN)</div>
                    <div class="small text-muted">Sistem Laundry</div>
                </div>
                <div class="fs-5 fw-bold">{{ $order->code }}</div>
            </div>
            <div class="card-body">
                <div class="row g-2 small">
                    <div class="col-6">
                        <div><strong>Pelanggan:</strong> {{ $order->customer->name }}</div>
                        <div><strong>No. HP:</strong> {{ $order->customer->phone }}</div>
                        <div><strong>Layanan:</strong> {{ $order->service->name }}</div>
                    </div>
                    <div class="col-6 text-end">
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

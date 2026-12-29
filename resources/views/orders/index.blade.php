@extends('layouts.app')

@section('title', 'Daftar Pesanan - Clean & Fresh Laundry')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 cf-page-title mb-1">Daftar Pesanan</h1>
            <p class="text-muted cf-subtitle mb-0">Riwayat dan pencarian pencatatan pesanan Clean &amp; Fresh Laundry.</p>
        </div>
        <div class="cf-mobile-actions">
            <a href="{{ route('orders.create') }}" class="btn btn-primary">
                + Catat Pesanan
            </a>
        </div>
    </div>

    <div class="card cf-card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('orders.index') }}" class="row g-2 align-items-center">
                <div class="col-12 col-md-8 col-lg-6">
                    <input
                        type="search"
                        name="q"
                        value="{{ $search }}"
                        class="form-control"
                        placeholder="Cari kode pesanan, nama, atau nomor HP..."
                        aria-label="Cari pesanan"
                    >
                </div>
                <div class="col-auto d-flex gap-2 cf-mobile-actions">
                    <button type="submit" class="btn btn-outline-primary">Cari</button>
                    @if ($search !== '')
                        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="card cf-card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 cf-table">
                    <thead>
                        <tr>
                            <th scope="col" class="ps-3">Kode</th>
                            <th scope="col">Pelanggan</th>
                            <th scope="col">Layanan</th>
                            <th scope="col">Berat</th>
                            <th scope="col">Total &amp; Bayar</th>
                            <th scope="col">Pembayaran</th>
                            <th scope="col">Status</th>
                            <th scope="col">Estimasi Selesai</th>
                            <th scope="col" class="text-end pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                            <tr>
                                <td class="ps-3 text-nowrap">
                                    <a href="{{ route('orders.show', $order) }}" class="fw-semibold text-decoration-none">
                                        {{ $order->code }}
                                    </a>
                                </td>
                                <td>
                                    <div class="fw-medium">{{ $order->customer->name }}</div>
                                    <div class="small text-muted">{{ $order->customer->phone }}</div>
                                </td>
                                <td>
                                    <div>{{ $order->service->name }}</div>
                                    @if ($order->condition_note)
                                        <div class="small text-muted">Catatan: {{ $order->condition_note }}</div>
                                    @endif
                                </td>
                                <td class="text-nowrap">{{ $order->quantity }} kg</td>
                                <td class="text-nowrap">
                                    <div class="fw-medium">Rp {{ number_format($order->total, 0, ',', '.') }}</div>
                                    <div class="small text-muted">
                                        Dibayar: Rp {{ number_format($order->paid_amount, 0, ',', '.') }}
                                    </div>
                                </td>
                                <td class="text-nowrap">
                                    @php
                                        $paymentBadge = match ($order->payment_status) {
                                            'lunas' => 'text-bg-success',
                                            'dp' => 'text-bg-warning',
                                            default => 'text-bg-danger',
                                        };
                                    @endphp
                                    <span class="badge {{ $paymentBadge }}">
                                        {{ $order->paymentStatusLabel() }}
                                    </span>
                                </td>
                                <td class="text-nowrap">
                                    <span class="badge text-bg-info">{{ $order->statusLabel() }}</span>
                                </td>
                                <td class="small text-nowrap">
                                    {{ $order->estimated_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="text-end pe-3 text-nowrap">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-primary">
                                            Detail
                                        </a>
                                        <a href="{{ route('orders.print', $order) }}" class="btn btn-sm btn-outline-primary">
                                            Cetak Nota
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    @if ($search !== '')
                                        Tidak ditemukan pesanan untuk kata kunci "{{ $search }}".
                                    @else
                                        Belum ada pesanan tercatat.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

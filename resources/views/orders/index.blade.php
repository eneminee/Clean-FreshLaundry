@extends('layouts.app')

@section('title', 'Daftar Pesanan - Sistem Laundry')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 mb-1">Daftar Pesanan</h1>
            <p class="text-muted mb-0">Riwayat dan pencarian pencatatan pesanan laundry.</p>
        </div>
        <a href="{{ route('orders.create') }}" class="btn btn-primary">
            + Catat Pesanan
        </a>
    </div>

    <div class="card shadow-sm border-0 mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('orders.index') }}" class="row g-2 align-items-center">
                <div class="col-12 col-md-8 col-lg-6">
                    <input
                        type="search"
                        name="q"
                        value="{{ $search }}"
                        class="form-control"
                        placeholder="Cari berdasarkan kode pesanan, nama pelanggan, atau nomor HP..."
                        aria-label="Cari pesanan"
                    >
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-outline-primary">Cari</button>
                </div>
                @if ($search !== '')
                    <div class="col-auto">
                        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">Reset</a>
                    </div>
                @endif
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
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
                                <td class="ps-3">
                                    <span class="fw-semibold">{{ $order->code }}</span>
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
                                <td>{{ $order->quantity }} kg</td>
                                <td>
                                    <div class="fw-medium">Rp {{ number_format($order->total, 0, ',', '.') }}</div>
                                    <div class="small text-muted">
                                        Dibayar: Rp {{ number_format($order->paid_amount, 0, ',', '.') }}
                                    </div>
                                </td>
                                <td>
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
                                <td>
                                    <span class="badge text-bg-info">{{ $order->statusLabel() }}</span>
                                </td>
                                <td class="small">
                                    {{ $order->estimated_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="text-end pe-3">
                                    <a href="{{ route('orders.print', $order) }}" class="btn btn-sm btn-outline-primary">
                                        Cetak Nota
                                    </a>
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

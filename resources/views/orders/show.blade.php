@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $order->code . ' - Clean & Fresh Laundry')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 cf-page-title mb-1">Detail Pesanan {{ $order->code }}</h1>
            <p class="text-muted cf-subtitle mb-0">Kelola progres pengerjaan, pembayaran, dan konfirmasi pelanggan.</p>
        </div>
        <div class="d-flex flex-wrap gap-2 cf-mobile-actions">
            <a
                href="{{ $order->whatsappUrl() }}"
                target="_blank"
                rel="noopener noreferrer"
                class="btn btn-success"
            >
                Kirim WhatsApp
            </a>
            <a href="{{ route('orders.print', $order) }}" class="btn btn-outline-primary">
                Cetak Nota
            </a>
            <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
                Kembali
            </a>
        </div>
    </div>

    <div class="row g-4">
        {{-- Informasi Pesanan & Pelanggan --}}
        <div class="col-12 col-lg-7">
            <div class="card cf-card mb-4">
                <div class="card-header cf-card-header py-3">
                    <h2 class="h5 mb-0">Informasi Pesanan</h2>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12 col-sm-6">
                            <div class="small text-muted">Kode Nota</div>
                            <div class="fw-semibold">{{ $order->code }}</div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="small text-muted">Tanggal Masuk</div>
                            <div>{{ $order->created_at->format('d/m/Y H:i') }}</div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="small text-muted">Pelanggan</div>
                            <div class="fw-semibold">{{ $order->customer->name }}</div>
                            <div class="small text-muted">{{ $order->customer->phone }}</div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="small text-muted">Admin Pencatat</div>
                            <div>{{ $order->user->name }}</div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="small text-muted">Layanan</div>
                            <div class="fw-medium">{{ $order->service->name }}</div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="small text-muted">Berat &amp; Harga Satuan</div>
                            <div>{{ $order->quantity }} kg &times; Rp {{ number_format($order->unit_price, 0, ',', '.') }}</div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="small text-muted">Estimasi Selesai</div>
                            <div class="fw-medium">{{ $order->estimated_at->format('d/m/Y H:i') }}</div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="small text-muted">Catatan Kondisi Pakaian</div>
                            <div>{{ $order->condition_note ?: '-' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Status Berurutan --}}
            <div class="card cf-card">
                <div class="card-header cf-card-header py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h5 mb-0">Status Pengerjaan</h2>
                    <span class="badge text-bg-info">{{ $order->statusLabel() }}</span>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                        @php
                            $currentIndex = array_search($order->status, \App\Models\Order::STATUS_SEQUENCE, true);
                            $labels = [
                                'diterima' => 'Diterima',
                                'diproses' => 'Diproses',
                                'selesai' => 'Selesai',
                                'diambil' => 'Diambil',
                            ];
                        @endphp
                        @foreach (\App\Models\Order::STATUS_SEQUENCE as $index => $step)
                            @php
                                $badgeClass = match (true) {
                                    $index < $currentIndex => 'text-bg-success',
                                    $index === $currentIndex => 'text-bg-primary',
                                    default => 'text-bg-light border text-muted',
                                };
                            @endphp
                            <span class="badge {{ $badgeClass }} px-3 py-2">
                                {{ $index + 1 }}. {{ $labels[$step] }}
                            </span>
                            @if (! $loop->last)
                                <span class="text-muted">&rarr;</span>
                            @endif
                        @endforeach
                    </div>

                    @php
                        $nextStatus = $order->nextStatus();
                        $nextButtonLabels = [
                            'diproses' => 'Ubah ke Diproses',
                            'selesai' => 'Ubah ke Selesai',
                            'diambil' => 'Ubah ke Diambil',
                        ];
                        $blockedByPayment = $nextStatus === 'diambil' && $order->payment_status !== 'lunas';
                    @endphp

                    @if ($nextStatus !== null)
                        <form method="POST" action="{{ route('orders.update-status', $order) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="{{ $nextStatus }}">

                            @if ($blockedByPayment)
                                <div class="alert alert-warning py-2 small mb-3">
                                    Status <strong>Diambil</strong> hanya dapat dipilih setelah pembayaran berstatus <strong>Lunas</strong>.
                                </div>
                            @endif

                            <button
                                type="submit"
                                class="btn btn-primary"
                                @disabled($blockedByPayment)
                            >
                                {{ $nextButtonLabels[$nextStatus] }}
                            </button>

                            @error('status')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </form>
                    @else
                        <div class="alert alert-success py-2 mb-0">
                            Pesanan telah selesai diproses dan sudah diambil pelanggan.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Pembayaran --}}
        <div class="col-12 col-lg-5">
            <div class="card cf-card">
                <div class="card-header cf-card-header py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h5 mb-0">Ringkasan Pembayaran</h2>
                    @php
                        $paymentBadge = match ($order->payment_status) {
                            'lunas' => 'text-bg-success',
                            'dp' => 'text-bg-warning',
                            default => 'text-bg-danger',
                        };
                    @endphp
                    <span class="badge {{ $paymentBadge }}">{{ $order->paymentStatusLabel() }}</span>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush mb-3">
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span class="text-muted">Total Tagihan</span>
                            <span class="fw-semibold">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                        </li>
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span class="text-muted">Total Dibayar</span>
                            <span class="fw-semibold text-success">Rp {{ number_format($order->paid_amount, 0, ',', '.') }}</span>
                        </li>
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span class="text-muted">Sisa Tagihan</span>
                            <span class="fw-bold text-danger">Rp {{ number_format($order->remainingAmount(), 0, ',', '.') }}</span>
                        </li>
                    </ul>

                    @if ($order->remainingAmount() > 0)
                        <form method="POST" action="{{ route('orders.add-payment', $order) }}">
                            @csrf
                            <div class="mb-3">
                                <label for="amount" class="form-label">Tambah Pembayaran (Rp)</label>
                                <div class="input-group">
                                    <input
                                        type="number"
                                        id="amount"
                                        name="amount"
                                        value="{{ old('amount') }}"
                                        class="form-control @error('amount') is-invalid @enderror"
                                        min="1"
                                        max="{{ $order->remainingAmount() }}"
                                        step="1"
                                        placeholder="Maksimal {{ number_format($order->remainingAmount(), 0, ',', '.') }}"
                                        required
                                    >
                                    <button
                                        type="button"
                                        class="btn btn-outline-secondary"
                                        onclick="document.getElementById('amount').value = '{{ $order->remainingAmount() }}';"
                                    >
                                        Lunasi
                                    </button>
                                    @error('amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-text">
                                    Sisa tagihan maksimal Rp {{ number_format($order->remainingAmount(), 0, ',', '.') }}.
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                Simpan Pembayaran
                            </button>
                        </form>
                    @else
                        <div class="alert alert-success py-2 mb-0">
                            Pembayaran sudah lunas.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

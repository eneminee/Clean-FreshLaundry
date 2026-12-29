<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cek Status Pesanan - Clean &amp; Fresh Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @include('partials.theme-styles')
</head>
<body class="cf-body min-vh-100 d-flex align-items-center py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">
                <div class="card cf-card overflow-hidden">
                    <div class="card-header cf-header-hero py-3 border-0">
                        <div class="small fw-semibold text-uppercase opacity-75">Clean &amp; Fresh Laundry</div>
                        <h1 class="h4 cf-page-title mb-0">Cek Status Cucian</h1>
                        <div class="small opacity-75">Masukkan kode nota untuk melihat progres pesanan Anda.</div>
                    </div>
                    <div class="card-body p-3 p-sm-4">
                        <form method="GET" action="{{ route('cek') }}" class="mb-4">
                            <label for="code" class="form-label fw-semibold small">Kode Nota</label>
                            <div class="input-group">
                                <input
                                    type="text"
                                    id="code"
                                    name="code"
                                    value="{{ $code }}"
                                    class="form-control"
                                    placeholder="Contoh: LDR-261229-ABCD1234"
                                    required
                                >
                                <button type="submit" class="btn btn-primary">Cek Status</button>
                            </div>
                        </form>

                        @if ($emptyInput)
                            <div class="alert alert-warning mb-0">
                                Masukkan kode nota terlebih dahulu.
                            </div>
                        @elseif ($notFound)
                            <div class="alert alert-danger mb-0">
                                Pesanan dengan kode nota <strong>{{ $code }}</strong> tidak ditemukan.
                            </div>
                        @elseif ($order)
                            @php
                                $statusBadge = match ($order->status) {
                                    'diambil' => 'text-bg-secondary',
                                    'selesai' => 'text-bg-success',
                                    'diproses' => 'text-bg-primary',
                                    default => 'text-bg-info',
                                };
                                $paymentBadge = match ($order->payment_status) {
                                    'lunas' => 'text-bg-success',
                                    'dp' => 'text-bg-warning',
                                    default => 'text-bg-danger',
                                };
                            @endphp

                            <div class="border rounded p-3 bg-white">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-1 border-bottom pb-2 mb-3">
                                    <span class="text-muted small">Kode Nota</span>
                                    <span class="fw-bold text-primary">{{ $order->code }}</span>
                                </div>

                                <div class="row g-3 small">
                                    <div class="col-12 col-sm-6">
                                        <div class="text-muted">Layanan</div>
                                        <div class="fw-semibold fs-6">{{ $order->service->name }}</div>
                                    </div>
                                    <div class="col-12 col-sm-6">
                                        <div class="text-muted">Status Pesanan</div>
                                        <div>
                                            <span class="badge {{ $statusBadge }}">{{ $order->statusLabel() }}</span>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6">
                                        <div class="text-muted">Estimasi Selesai</div>
                                        <div class="fw-medium">{{ $order->estimated_at->format('d/m/Y H:i') }}</div>
                                    </div>
                                    <div class="col-12 col-sm-6">
                                        <div class="text-muted">Status Pembayaran</div>
                                        <div>
                                            <span class="badge {{ $paymentBadge }}">{{ $order->paymentStatusLabel() }}</span>
                                        </div>
                                    </div>
                                    <div class="col-12 pt-2 border-top d-flex justify-content-between align-items-center">
                                        <span class="text-muted">Sisa Tagihan</span>
                                        <span class="fw-bold fs-6 text-danger">
                                            Rp {{ number_format($order->remainingAmount(), 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

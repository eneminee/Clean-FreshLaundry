@extends('layouts.app')

@section('title', 'Catat Pesanan - Clean & Fresh Laundry')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="card cf-card">
                <div class="card-header cf-card-header py-3 d-flex justify-content-between align-items-center gap-2">
                    <h1 class="h4 cf-page-title mb-0">Catat Pesanan Baru</h1>
                    <a href="{{ route('orders.index') }}" class="btn btn-sm btn-outline-primary">Kembali</a>
                </div>
                <div class="card-body p-3 p-sm-4">
                    @if ($services->isEmpty())
                        <div class="alert alert-warning mb-0">
                            Belum ada layanan tersedia. Silakan
                            <a href="{{ route('services.create') }}" class="alert-link">tambahkan layanan terlebih dahulu</a>
                            sebelum mencatat pesanan.
                        </div>
                    @else
                        <form method="POST" action="{{ route('orders.store') }}" id="orderForm">
                            @csrf

                            <div class="row g-3 mb-3">
                                <div class="col-12 col-md-6">
                                    <label for="customer_phone" class="form-label">Nomor HP Pelanggan</label>
                                    <input
                                        type="text"
                                        id="customer_phone"
                                        name="customer_phone"
                                        value="{{ old('customer_phone') }}"
                                        list="customerPhoneList"
                                        class="form-control @error('customer_phone') is-invalid @enderror"
                                        placeholder="Contoh: 081234567890"
                                        required
                                    >
                                    <datalist id="customerPhoneList">
                                        @foreach ($customers as $customer)
                                            <option value="{{ $customer->phone }}">{{ $customer->name }}</option>
                                        @endforeach
                                    </datalist>
                                    <div class="form-text">Jika nomor HP sudah terdaftar, pelanggan akan otomatis digunakan.</div>
                                    @error('customer_phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 col-md-6">
                                    <label for="customer_name" class="form-label">Nama Pelanggan</label>
                                    <input
                                        type="text"
                                        id="customer_name"
                                        name="customer_name"
                                        value="{{ old('customer_name') }}"
                                        class="form-control @error('customer_name') is-invalid @enderror"
                                        placeholder="Contoh: Budi Santoso"
                                        required
                                    >
                                    @error('customer_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="service_id" class="form-label">Layanan</label>
                                <select id="service_id" name="service_id" class="form-select @error('service_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih Layanan --</option>
                                    @foreach ($services as $service)
                                        @php
                                            $maxPrice = $service->effectiveMaxPrice();
                                        @endphp
                                        <option
                                            value="{{ $service->id }}"
                                            data-price="{{ $service->price }}"
                                            data-price-max="{{ $maxPrice }}"
                                            data-duration="{{ $service->duration_hours }}"
                                            @selected((string) old('service_id') === (string) $service->id)
                                        >
                                            {{ $service->name }} — Rp {{ number_format($service->price, 0, ',', '.') }} s.d. Rp {{ number_format($maxPrice, 0, ',', '.') }} / {{ $service->unit }} ({{ $service->duration_hours }} jam)
                                        </option>
                                    @endforeach
                                </select>
                                @error('service_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-12 col-md-6">
                                    <label for="quantity" class="form-label">Berat (kg)</label>
                                    <input
                                        type="number"
                                        id="quantity"
                                        name="quantity"
                                        value="{{ old('quantity', 1) }}"
                                        class="form-control @error('quantity') is-invalid @enderror"
                                        min="1"
                                        step="1"
                                        required
                                    >
                                    <div class="form-text">Masukkan berat dalam kilogram bulat (minimal 1 kg).</div>
                                    @error('quantity')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 col-md-6">
                                    <label for="unit_price" class="form-label">Harga per kg (Rp)</label>
                                    <input
                                        type="number"
                                        id="unit_price"
                                        name="unit_price"
                                        value="{{ old('unit_price') }}"
                                        class="form-control @error('unit_price') is-invalid @enderror"
                                        min="1"
                                        step="1"
                                        placeholder="Pilih layanan terlebih dahulu"
                                        required
                                    >
                                    <div class="form-text" id="priceRangeHint">Rentang harga mengikuti layanan yang dipilih.</div>
                                    @error('unit_price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="condition_note" class="form-label">Catatan Kondisi Pakaian (Opsional)</label>
                                <textarea
                                    id="condition_note"
                                    name="condition_note"
                                    rows="2"
                                    class="form-control @error('condition_note') is-invalid @enderror"
                                    placeholder="Contoh: Ada noda tinta di kerah kanan, kancing lengan kiri lepas"
                                >{{ old('condition_note') }}</textarea>
                                @error('condition_note')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-12 col-md-6">
                                    <label for="paid_amount" class="form-label">Jumlah Dibayar (Rp)</label>
                                    <input
                                        type="number"
                                        id="paid_amount"
                                        name="paid_amount"
                                        value="{{ old('paid_amount', 0) }}"
                                        class="form-control @error('paid_amount') is-invalid @enderror"
                                        min="0"
                                        step="1"
                                        required
                                    >
                                    <div class="form-text">Isi 0 (Belum Bayar), kurang dari total (DP), atau sama dengan total (Lunas).</div>
                                    @error('paid_amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 col-md-6">
                                    <div class="p-3 bg-light border rounded h-100 d-flex flex-column justify-content-center">
                                        <div class="small text-muted">Ringkasan Hitungan</div>
                                        <div class="fw-semibold fs-5" id="totalPreview">Total: Rp 0</div>
                                        <div class="small" id="paymentStatusPreview">Status Pembayaran: Belum Bayar</div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex flex-wrap gap-2 cf-mobile-actions">
                                <button type="submit" class="btn btn-primary">Simpan Pesanan</button>
                                <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">Batal</a>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const customerMap = @json($customers->pluck('name', 'phone'));
        const phoneInput = document.getElementById('customer_phone');
        const nameInput = document.getElementById('customer_name');
        const serviceSelect = document.getElementById('service_id');
        const quantityInput = document.getElementById('quantity');
        const unitPriceInput = document.getElementById('unit_price');
        const paidAmountInput = document.getElementById('paid_amount');
        const priceRangeHint = document.getElementById('priceRangeHint');
        const totalPreview = document.getElementById('totalPreview');
        const paymentStatusPreview = document.getElementById('paymentStatusPreview');

        if (!serviceSelect) return;

        const formatRupiah = (amount) => 'Rp ' + Number(amount || 0).toLocaleString('id-ID');

        const updateSummary = () => {
            const qty = Math.max(0, parseInt(quantityInput.value || '0', 10));
            const price = Math.max(0, parseInt(unitPriceInput.value || '0', 10));
            const total = qty * price;
            const paid = Math.max(0, parseInt(paidAmountInput.value || '0', 10));

            paidAmountInput.max = total > 0 ? String(total) : '';
            totalPreview.textContent = 'Total: ' + formatRupiah(total);

            let statusText = 'Belum Bayar';
            if (total > 0 && paid >= total) {
                statusText = paid === total ? 'Lunas' : 'Melebihi total';
            } else if (paid > 0) {
                statusText = 'DP (Sisa ' + formatRupiah(total - paid) + ')';
            }
            paymentStatusPreview.textContent = 'Status Pembayaran: ' + statusText;
        };

        const syncServiceBounds = (fillDefaultPrice) => {
            const option = serviceSelect.options[serviceSelect.selectedIndex];
            if (!option || !option.value) {
                priceRangeHint.textContent = 'Rentang harga mengikuti layanan yang dipilih.';
                unitPriceInput.min = '1';
                unitPriceInput.removeAttribute('max');
                updateSummary();
                return;
            }

            const minPrice = parseInt(option.dataset.price || '1', 10);
            const maxPrice = parseInt(option.dataset.priceMax || option.dataset.price || '1', 10);
            const duration = option.dataset.duration || '-';

            unitPriceInput.min = String(minPrice);
            unitPriceInput.max = String(maxPrice);
            if (fillDefaultPrice || !unitPriceInput.value) {
                unitPriceInput.value = String(minPrice);
            }

            priceRangeHint.textContent = `Rentang harga: ${formatRupiah(minPrice)} s.d. ${formatRupiah(maxPrice)} (estimasi ${duration} jam).`;
            updateSummary();
        };

        phoneInput.addEventListener('change', () => {
            const phone = phoneInput.value.trim();
            if (customerMap[phone] && !nameInput.value.trim()) {
                nameInput.value = customerMap[phone];
            }
        });

        serviceSelect.addEventListener('change', () => syncServiceBounds(true));
        quantityInput.addEventListener('input', updateSummary);
        unitPriceInput.addEventListener('input', updateSummary);
        paidAmountInput.addEventListener('input', updateSummary);

        syncServiceBounds(false);
    })();
</script>
@endpush

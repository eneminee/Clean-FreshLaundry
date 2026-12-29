<div class="mb-3">
    <label for="name" class="form-label">Nama Layanan</label>
    <input
        type="text"
        id="name"
        name="name"
        value="{{ old('name', $service->name ?? '') }}"
        class="form-control @error('name') is-invalid @enderror"
        placeholder="Contoh: Cuci Setrika Reguler"
        required
    >
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="unit" class="form-label">Satuan</label>
    <select id="unit" name="unit" class="form-select @error('unit') is-invalid @enderror" required>
        <option value="">-- Pilih Satuan --</option>
        <option value="kg" @selected(old('unit', $service->unit ?? '') === 'kg')>kg (Kilogram)</option>
        <option value="pcs" @selected(old('unit', $service->unit ?? '') === 'pcs')>pcs (Satuan/Potong)</option>
    </select>
    @error('unit')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row g-3 mb-3">
    <div class="col-12 col-sm-6">
        <label for="price" class="form-label">Harga Minimum (Rp)</label>
        <input
            type="number"
            id="price"
            name="price"
            value="{{ old('price', $service->price ?? '') }}"
            class="form-control @error('price') is-invalid @enderror"
            min="1"
            step="1"
            placeholder="Contoh: 7000"
            required
        >
        @error('price')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-sm-6">
        <label for="price_max" class="form-label">Harga Maksimum (Rp)</label>
        <input
            type="number"
            id="price_max"
            name="price_max"
            value="{{ old('price_max', $service->price_max ?? ($service->price ?? '')) }}"
            class="form-control @error('price_max') is-invalid @enderror"
            min="1"
            step="1"
            placeholder="Contoh: 10000"
            required
        >
        @error('price_max')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-4">
    <label for="duration_hours" class="form-label">Durasi Pengerjaan (Jam)</label>
    <input
        type="number"
        id="duration_hours"
        name="duration_hours"
        value="{{ old('duration_hours', $service->duration_hours ?? '') }}"
        class="form-control @error('duration_hours') is-invalid @enderror"
        min="1"
        step="1"
        placeholder="Contoh: 24"
        required
    >
    @error('duration_hours')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex flex-wrap gap-2 cf-mobile-actions">
    <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
    <a href="{{ route('services.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>

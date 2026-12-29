@extends('layouts.app')

@section('title', 'Daftar Layanan - Clean & Fresh Laundry')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 cf-page-title mb-1">Kelola Layanan</h1>
            <p class="text-muted cf-subtitle mb-0">Daftar paket dan tarif layanan Clean &amp; Fresh Laundry.</p>
        </div>
        <div class="cf-mobile-actions">
            <a href="{{ route('services.create') }}" class="btn btn-primary">
                + Tambah Layanan
            </a>
        </div>
    </div>

    <div class="card cf-card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 cf-table">
                    <thead>
                        <tr>
                            <th scope="col" class="ps-3" style="width: 60px;">No</th>
                            <th scope="col">Nama Layanan</th>
                            <th scope="col">Satuan</th>
                            <th scope="col">Harga Minimum</th>
                            <th scope="col">Harga Maksimum</th>
                            <th scope="col">Durasi</th>
                            <th scope="col" class="text-end pe-3" style="width: 180px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($services as $service)
                            <tr>
                                <td class="ps-3">{{ $loop->iteration }}</td>
                                <td>
                                    <span class="fw-medium">{{ $service->name }}</span>
                                    @if ($service->orders_count > 0)
                                        <span class="badge text-bg-secondary ms-1">Dipakai pesanan</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge text-bg-info">{{ $service->unit }}</span>
                                </td>
                                <td class="text-nowrap">Rp {{ number_format($service->price, 0, ',', '.') }}</td>
                                <td class="text-nowrap">Rp {{ number_format($service->effectiveMaxPrice(), 0, ',', '.') }}</td>
                                <td class="text-nowrap">{{ $service->duration_hours }} jam</td>
                                <td class="text-end pe-3 text-nowrap">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('services.edit', $service) }}" class="btn btn-sm btn-warning">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('services.destroy', $service) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus layanan ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Belum ada data layanan. Silakan tambahkan layanan baru.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

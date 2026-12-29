@extends('layouts.app')

@section('title', 'Dashboard - Sistem Laundry')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="h3 mb-0">Dashboard Laundry</h1>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h2 class="h5 card-title">Selamat Datang{{ auth()->user() ? ', ' . auth()->user()->name : '' }}</h2>
            <p class="card-text text-muted mb-3">
                Gunakan menu navigasi di atas atau tombol di bawah ini untuk mencatat pesanan dan mengelola layanan laundry.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('orders.create') }}" class="btn btn-primary">
                    + Catat Pesanan
                </a>
                <a href="{{ route('orders.index') }}" class="btn btn-outline-primary">
                    Daftar Pesanan
                </a>
                <a href="{{ route('services.index') }}" class="btn btn-outline-secondary">
                    Kelola Layanan
                </a>
            </div>
        </div>
    </div>
@endsection
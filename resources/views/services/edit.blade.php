@extends('layouts.app')

@section('title', 'Edit Layanan - Clean & Fresh Laundry')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <div class="card cf-card">
                <div class="card-header cf-card-header py-3 d-flex justify-content-between align-items-center gap-2">
                    <h1 class="h4 cf-page-title mb-0">Edit Layanan</h1>
                    <a href="{{ route('services.index') }}" class="btn btn-sm btn-outline-primary">Kembali</a>
                </div>
                <div class="card-body p-3 p-sm-4">
                    <form method="POST" action="{{ route('services.update', $service) }}">
                        @csrf
                        @method('PUT')
                        @include('services._form', ['service' => $service, 'submitLabel' => 'Perbarui'])
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

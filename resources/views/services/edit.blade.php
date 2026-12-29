@extends('layouts.app')

@section('title', 'Edit Layanan - Sistem Laundry')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h1 class="h4 mb-0">Edit Layanan</h1>
                </div>
                <div class="card-body p-4">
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

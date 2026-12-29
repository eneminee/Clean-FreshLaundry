@extends('layouts.app')

@section('title', 'Tambah Layanan - Sistem Laundry')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h1 class="h4 mb-0">Tambah Layanan</h1>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('services.store') }}">
                        @csrf
                        @include('services._form', ['submitLabel' => 'Simpan'])
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

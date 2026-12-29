<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - Clean &amp; Fresh Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @include('partials.theme-styles')
</head>
<body class="cf-body min-vh-100 d-flex align-items-center py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-9 col-md-6 col-lg-4">
                <div class="card cf-card overflow-hidden">
                    <div class="card-header cf-header-hero text-center py-4 border-0">
                        <div class="fw-bold fs-5">Clean &amp; Fresh Laundry</div>
                        <div class="small opacity-75">Sistem Manajemen Laundry</div>
                    </div>
                    <div class="card-body p-4">
                        <h4 class="h5 mb-3 text-center fw-semibold" style="color: var(--cf-navy);">Login Admin</h4>

                        @error('email')
                            <div class="alert alert-danger py-2 small">{{ $message }}</div>
                        @enderror

                        <form method="POST" action="/login">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label small fw-semibold">Email</label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    class="form-control"
                                    placeholder="Email"
                                    required
                                >
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label small fw-semibold">Password</label>
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control"
                                    placeholder="Password"
                                    required
                                >
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Masuk</button>
                        </form>

                        <div class="text-center mt-3 pt-3 border-top">
                            <a href="{{ route('cek') }}" class="small text-decoration-none">
                                Cek Status Pesanan Pelanggan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

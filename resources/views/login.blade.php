<!doctype html>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<form method="POST" action="/login" class="container mt-5" style="max-width:400px">
    @csrf
    <h4>Login Admin</h4>
    @error('email') <div class="alert alert-danger">{{ $message }}</div> @enderror
    <input type="email" name="email" value="{{ old('email') }}" class="form-control mb-2" placeholder="Email" required>
    <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
    <button class="btn btn-primary w-100">Masuk</button>
</form>
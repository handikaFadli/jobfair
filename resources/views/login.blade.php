{{-- resources/views/auth/admin-login.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Login</title>
  {{-- pakai CSS dari layout admin kamu jika ingin konsisten, atau minimal Bootstrap --}}
  <link href="{{ asset('asset_admin/dist/css/style.min.css') }}" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { min-height: 100vh; display:flex; align-items:center; justify-content:center; background:#f7f9fb; }
    .card { max-width: 420px; width:100%; border-radius: 16px; }
  </style>
</head>
<body>
  <div class="card shadow-sm">
    <div class="card-body p-4">
      <h5 class="mb-1">Login Admin</h5>
      <p class="text-muted mb-4">Masuk ke dashboard administrasi.</p>

      @if ($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">
            @foreach ($errors->all() as $e)
              <li>{{ $e }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('login.submit') }}">
        @csrf
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus>
          @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-2">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
          @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="d-grid">
          <button class="btn btn-primary" type="submit">Masuk</button>
        </div>
      </form>
    </div>
  </div>

  <script src="{{ asset('asset_admin/assets/libs/jquery/dist/jquery.min.js') }}"></script>
  <script src="{{ asset('asset_admin/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>

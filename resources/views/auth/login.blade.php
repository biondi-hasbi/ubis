<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Masuk | UBIS</title>
  <!-- Bootstrap 5 CDN (opsional, bisa pakai Tailwind kalau proyekmu sudah siap) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body{min-height:100vh;background:linear-gradient(180deg,#f6fff6,#eef7ff);}
    .login-card{max-width:420px;margin:auto;border:0;border-radius:16px;box-shadow:0 10px 30px rgba(0,0,0,.06);}
    .brand{font-weight:700;letter-spacing:.3px}
    .btn-primary{border-radius:10px}
    .form-control{border-radius:10px}
  </style>
</head>
<body class="d-flex align-items-center">
  <main class="container">
    <div class="login-card bg-white p-4 p-md-5">
      <div class="text-center mb-4">
        <div class="mb-2" aria-hidden="true">🌱</div>
        <div class="brand">UBIS — Uji BUSS</div>
        <small class="text-muted">Masuk ke akun Anda</small>
      </div>

      @if (session('status'))
        <div class="alert alert-success" role="alert">{{ session('status') }}</div>
      @endif

      <form method="POST" action="{{ route('login.perform') }}" novalidate>
        @csrf

        <div class="mb-3">
          <label for="identifier" class="form-label">Email atau Username</label>
          <input
            id="identifier"
            name="identifier"
            type="text"
            class="form-control @error('identifier') is-invalid @enderror"
            placeholder="mis. budi@contoh.go.id atau budipvt"
            value="{{ old('identifier') }}"
            required
            autocomplete="username"
            autofocus
          >
          @error('identifier')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Kata Sandi</label>
          <div class="input-group">
            <input
              id="password"
              name="password"
              type="password"
              class="form-control @error('password') is-invalid @enderror"
              placeholder="••••••••"
              required
              autocomplete="current-password"
              minlength="6" maxlength="128"
            >
            <button class="btn btn-outline-secondary" type="button" id="togglePass" aria-label="Tampilkan kata sandi">👁️</button>
            @error('password')
              <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" value="1" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
            <label class="form-check-label" for="remember">Ingat saya</label>
          </div>
          {{-- Tempatkan tautan "Lupa sandi" jika ada fitur reset --}}
          {{-- <a href="{{ route('password.request') }}" class="small">Lupa sandi?</a> --}}
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2">Masuk</button>
      </form>

      <div class="text-center mt-4">
        <small class="text-muted">Keamanan aktif: CSRF, Rate limit, Session regen</small>
      </div>
    </div>
  </main>

  <script>
    document.getElementById('togglePass').addEventListener('click', function(){
      const i = document.getElementById('password');
      i.type = i.type === 'password' ? 'text' : 'password';
      this.setAttribute('aria-label', i.type === 'password' ? 'Tampilkan kata sandi' : 'Sembunyikan kata sandi');
    });
  </script>
</body>
</html>

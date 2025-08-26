<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'UBIS')</title>

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">

    @yield('styles')
    <style>
      /* Shell tinggi penuh & responsif */
      .app-shell { min-height: 100vh; }
      main.app-main { flex: 1 1 auto; }
      /* Spasi konten default */
      main.app-main > .app-content { padding: 1.25rem; }
      @media (min-width: 768px) {
        main.app-main > .app-content { padding: 1.5rem 2rem; }
      }

      /* Saat sidebar collapsed (toggle dari headbar) */
      body.sidebar-collapsed main.app-main > .app-content { padding-left: 1.25rem; }
    </style>
</head>
<body>
  {{-- Top Headbar (plant theme) --}}
  @include('layouts.headbar')

  <div class="app-shell d-flex">
    {{-- Sidebar (plant theme) --}}
    @include('layouts.sidebar')

    {{-- Main content --}}
    <main class="app-main">
      <div class="app-content">
        @yield('content')
      </div>
    </main>
  </div>

  <!-- Bootstrap Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  @yield('scripts')
</body>
</html>

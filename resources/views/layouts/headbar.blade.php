<!-- resources/views/layouts/headbar.blade.php -->
<style>
  :root {
    --plant-accent: #22a06b;
    --plant-accent-2: #157a52;
    --plant-bg: #eef8f2;
  }
  .plant-topbar {
    position: sticky; top: 0; z-index: 1030;
    background: linear-gradient(180deg, rgba(34,160,107,.12), rgba(34,160,107,.06));
    backdrop-filter: blur(6px);
    border-bottom: 1px solid rgba(0,0,0,.06);
  }
  .plant-topbar .navbar-brand {
    display: flex; align-items: center; gap: .6rem;
    font-weight: 800; color: var(--plant-accent-2);
  }
  .plant-topbar .brand-badge {
    width: 34px; height: 34px; border-radius: 10px;
    display: grid; place-items: center; color: #fff;
    background: linear-gradient(135deg, #2bc48a, #1b945f);
    box-shadow: 0 6px 14px rgba(27,148,95,.2);
    font-weight: 800;
  }
  .plant-title-inline {
    font-weight: 700; color: #1f4938;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    max-width: 42vw;
  }
  .plant-search {
    display: flex; gap: .5rem; align-items: center;
    background: #fff; border: 1px solid rgba(0,0,0,.08);
    border-radius: 12px; padding: .35rem .5rem .35rem .5rem;
  }
  .plant-search select, .plant-search input {
    border: 0; outline: none; box-shadow: none; background: transparent;
  }
  .plant-search input { width: 250px; }
  .plant-search .btn { border-radius: 10px; }
  .plant-iconbtn {
    display: grid; place-items: center;
    width: 38px; height: 38px; border-radius: 10px;
    border: 1px solid rgba(0,0,0,.08);
    background: #fff;
  }
  .plant-iconbtn:hover { background: var(--plant-bg); }
  .navbar .btn-success {
    background: var(--plant-accent); border-color: var(--plant-accent);
  }
  .navbar .btn-success:hover {
    background: var(--plant-accent-2); border-color: var(--plant-accent-2);
  }

  /* Sidebar collapse helper (tanpa ubah file sidebar) */
  body.sidebar-collapsed .sidebar-plant { width: 76px; padding: 1rem .6rem; }
  body.sidebar-collapsed .sidebar-plant .plant-title,
  body.sidebar-collapsed .sidebar-plant .plant-sub,
  body.sidebar-collapsed .sidebar-plant .nav-link span:not(.icon),
  body.sidebar-collapsed .sidebar-plant .plant-footer { display: none !important; }
  @media (max-width: 991.98px) {
    .plant-search input { width: 140px; }
    .plant-title-inline { max-width: 40vw; }
  }
</style>

<nav class="navbar navbar-expand-lg plant-topbar">
  <div class="container-fluid">
    <!-- Left cluster -->
    <div class="d-flex align-items-center gap-2">
      <button id="sidebarToggle" class="plant-iconbtn" type="button" title="Toggle Sidebar">
        <i class="bi bi-layout-sidebar-inset"></i>
      </button>

      <a class="navbar-brand d-none d-md-flex" href="{{ url('/') }}">
        <div class="brand-badge">U</div>
        UBIS
      </a>

      <span class="plant-title-inline d-none d-lg-inline">
        @yield('title')
      </span>
    </div>

    <!-- Center (search) -->
    <div class="mx-auto d-none d-lg-block">
      <form id="globalSearchForm" class="plant-search" method="GET" action="{{ route('master.varietas.index') }}">
        <select id="searchTarget" class="form-select form-select-sm" style="width:auto;">
          <option value="{{ route('master.varietas.index') }}" {{ request()->routeIs('master.varietas.*') ? 'selected' : '' }}>Varietas</option>
          <option value="{{ route('master.komoditas.index') }}" {{ request()->routeIs('master.komoditas.*') ? 'selected' : '' }}>PPU</option>
          <option value="{{ route('master.karakteristik.index') }}" {{ request()->routeIs('master.karakteristik.*') ? 'selected' : '' }}>Karakteristik</option>
          <option value="{{ route('master.ekspresi.index') }}" {{ request()->routeIs('master.ekspresi.*') ? 'selected' : '' }}>Ekspresi</option>
          <option value="{{ url('/perbandingan-varietas') }}" {{ request()->is('perbandingan-varietas*') ? 'selected' : '' }}>Perbandingan</option>
        </select>
        <input type="text" class="form-control form-control-sm" name="q" value="{{ request('q') }}"
               placeholder="Cari...">
        <button class="btn btn-success btn-sm" type="submit">
          <i class="bi bi-search"></i>
        </button>
      </form>
    </div>

    <!-- Right cluster -->
    <div class="d-flex align-items-center gap-2">
      <a href="{{ url('/input-transaksi') }}" class="btn btn-success btn-sm d-none d-md-inline">
        <i class="bi bi-plus-lg me-1"></i> Input Data
      </a>

      <div class="dropdown">
        <button class="plant-iconbtn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
          <i class="bi bi-person-circle"></i>
        </button>
        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
          <li class="dropdown-header">
            {{ auth()->user()->name ?? 'Pengguna' }}
          </li>
          <li><a class="dropdown-item" href="{{ url('/') }}"><i class="bi bi-house me-2"></i>Beranda</a></li>
          {{-- <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Pengaturan</a></li> --}}
          <li><hr class="dropdown-divider"></li>
          {{-- Tambahkan route logout jika ada --}}
          {{-- <li>
            <form method="POST" action="{{ route('logout') }}">@csrf
              <button class="dropdown-item"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
            </form>
          </li> --}}
        </ul>
      </div>
    </div>
  </div>
</nav>

<script>
  // Toggle sidebar (tambahkan class ke <body>)
  document.getElementById('sidebarToggle')?.addEventListener('click', function () {
    document.body.classList.toggle('sidebar-collapsed');
  });

  // Ubah target form search berdasarkan dropdown
  const searchSelect = document.getElementById('searchTarget');
  const searchForm   = document.getElementById('globalSearchForm');
  searchSelect?.addEventListener('change', function () {
    if (searchForm) searchForm.action = this.value;
  });
</script>

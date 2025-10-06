<!-- resources/views/layouts/sidebar.blade.php -->
<style>
  /* === Plant Theme Sidebar === */
  .sidebar-plant {
    width: 260px;
    min-height: 100vh;
    position: sticky;
    top: 0;
    padding: 1.25rem;
    border-right: 1px solid rgba(0,0,0,.05);
    --plant-bg-1: #eaf7f0;
    --plant-bg-2: #dff3e8;
    --plant-accent: #22a06b;   /* hijau utama */
    --plant-accent-2: #157a52; /* hijau gelap */
    --plant-hover: rgba(34,160,107,.12);
    background:
      radial-gradient(1200px 600px at -10% -10%, var(--plant-bg-1), transparent 60%),
      radial-gradient(1200px 600px at 110% 110%, var(--plant-bg-2), transparent 60%),
      url("data:image/svg+xml,%3Csvg width='160' height='160' viewBox='0 0 160 160' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%230a3d2a' fill-opacity='0.04'%3E%3Cpath d='M80 20c10 14 14 26 8 36s-22 14-36 8C42 58 34 46 40 36s22-14 40-16z'/%3E%3Cpath d='M120 100c8 10 10 18 6 26s-16 10-26 6-16-12-12-20 16-10 32-12z'/%3E%3C/g%3E%3C/svg%3E");
    background-color: var(--plant-bg-1);
    background-size: auto, auto, 220px 220px;
  }
  .plant-brand { display:flex; align-items:center; gap:.6rem; text-decoration:none; }
  .plant-logo {
    width:36px; height:36px; border-radius:12px;
    background:linear-gradient(135deg,#2bc48a,#1b945f);
    box-shadow:0 6px 14px rgba(27,148,95,.25);
    display:grid; place-items:center; color:#fff; font-weight:800;
  }
  .plant-title { font-size:1.35rem; font-weight:800; color:var(--plant-accent-2); letter-spacing:.3px; }
  .plant-sub { font-size:.77rem; color:#3e6d55; font-weight:600; margin-top:-2px; }

  .plant-nav .nav-link{
    border-radius:12px; color:#1d3a2e; display:flex; align-items:center; gap:.6rem;
    padding:.6rem .8rem; transition:all .18s ease; font-weight:600;
  }
  .plant-nav .nav-link .icon{
    width:26px; height:26px; border-radius:9px; display:grid; place-items:center;
    background:rgba(34,160,107,.10);
  }
  .plant-nav .nav-link:hover{ background:var(--plant-hover); transform:translateX(2px); }
  .plant-nav .nav-link.active,
  .plant-nav .nav-link[aria-current="page"]{
    background:linear-gradient(135deg,rgba(34,160,107,.18),rgba(21,122,82,.14));
    color:var(--plant-accent-2);
    box-shadow:inset 0 0 0 1px rgba(34,160,107,.25);
  }
  .plant-divider{ border:0; height:1px; margin:1rem 0; background:linear-gradient(90deg,transparent,rgba(0,0,0,.08),transparent); }
  .plant-footer{ font-size:.8rem; color:#3e6d55; display:flex; align-items:center; gap:.4rem; background:rgba(34,160,107,.08); padding:.6rem .75rem; border-radius:10px; }

  @media (max-width: 991.98px){ .sidebar-plant{ width:100%; min-height:auto; position:static; } }
</style>

<aside class="sidebar-plant">
  <!-- Brand -->
  <a href="{{ url('/') }}" class="plant-brand mb-3">
    <div class="plant-logo">U</div>
    <div>
      <div class="plant-title">UBIS</div>
      <div class="plant-sub">Uji BUSS Information System</div>
    </div>
  </a>

  <hr class="plant-divider">

  <!-- Navigation -->
  <ul class="nav flex-column plant-nav mb-auto">
    <li class="nav-item mb-1">
      <a href="{{ route('perbandingan.index') }}"
         class="nav-link {{ request()->routeIs('perbandingan.*') ? 'active' : '' }}"
         aria-current="{{ request()->routeIs('perbandingan.*') ? 'page' : '' }}">
        <span class="icon"><i class="bi bi-bar-chart"></i></span>
        <span>Perbandingan Varietas</span>
      </a>
    </li>

    <li class="nav-item mb-1">
      <a href="{{ url('/input-transaksi') }}"
         class="nav-link {{ request()->routeIs('input_transaksi.*') || request()->is('input-transaksi*') ? 'active' : '' }}"
         aria-current="{{ request()->routeIs('input_transaksi.*') || request()->is('input-transaksi*') ? 'page' : '' }}">
        <span class="icon"><i class="bi bi-pencil-square"></i></span>
        <span>Input Karakteristik Data</span>
      </a>
    </li>

    <hr class="plant-divider">

    <li class="nav-item mb-1">
      <a class="nav-link {{ request()->routeIs('master.varietas.*') ? 'active' : '' }}"
         href="{{ route('master.varietas.index') }}"
         aria-current="{{ request()->routeIs('master.varietas.*') ? 'page' : '' }}">
        <span class="icon">🌿</span>
        <span>Master Varietas</span>
      </a>
    </li>

    <li class="nav-item mb-1">
      <a class="nav-link {{ request()->routeIs('master.komoditas.*') ? 'active' : '' }}"
         href="{{ route('master.komoditas.index') }}"
         aria-current="{{ request()->routeIs('master.komoditas.*') ? 'page' : '' }}">
        <span class="icon">🌾</span>
        <span>Master PPU</span>
      </a>
    </li>

    <li class="nav-item mb-1">
      <a class="nav-link {{ request()->routeIs('master.karakteristik.*') ? 'active' : '' }}"
         href="{{ route('master.karakteristik.index') }}"
         aria-current="{{ request()->routeIs('master.karakteristik.*') ? 'page' : '' }}">
        <span class="icon">🧬</span>
        <span>Master Karakteristik</span>
      </a>
    </li>

    <li class="nav-item mb-1">
      <a class="nav-link {{ request()->routeIs('master.ekspresi.*') ? 'active' : '' }}"
         href="{{ route('master.ekspresi.index') }}"
         aria-current="{{ request()->routeIs('master.ekspresi.*') ? 'page' : '' }}">
        <span class="icon">🧾</span>
        <span>Master Ekspresi</span>
      </a>
    </li>

    {{-- === Data Pembayaran PVT (sesuai route: pvt.index) === --}}
    <li class="nav-item mb-1">
      <a class="nav-link {{ request()->routeIs('pvt.*') ? 'active' : '' }}"
         href="{{ route('pvt.index') }}"
         aria-current="{{ request()->routeIs('pvt.*') ? 'page' : '' }}">
        <span class="icon"><i class="bi bi-receipt"></i></span>
        <span>Data Pembayaran PVT</span>
      </a>
    </li>
    {{-- === /Data Pembayaran PVT === --}}
  </ul>

  <hr class="plant-divider">

  <!-- Footer / User -->
  <div class="plant-footer">
    <span>🍃</span>
    <span>Semoga harimu subur & produktif 🌱</span>
  </div>
</aside>

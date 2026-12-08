<!-- Overlay untuk Mobile / Screen Kecil -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<aside class="sidebar-wrapper" id="sidebar" aria-label="Sidebar Navigasi">
  <!-- Brand Logo & Header Sidebar -->
  <div class="sidebar-brand-wrapper">
    <a href="{{ url('/dashboard/dashboardowner') }}" class="sidebar-brand">
      <img src="{{ asset('logoshandzalea/shandzaleafarm.png') }}" alt="Logo Shandzalea Farm" class="brand-logo">
      <span class="brand-name">shandikaedu</span>
    </a>
  </div>

  <!-- Navigation Menu -->
  <div class="sidebar-content">

    <!-- Group: Menu Utama -->
    <div class="sidebar-menu-section">
      <div class="sidebar-menu-title">Menu</div>
      <ul class="sidebar-menu-list">
        <li class="sidebar-menu-item">
          <a href="{{ url('/dashboard/dashboardowner') }}"
            class="sidebar-menu-link {{ request()->is('dashboard/dashboardowner') ? 'active' : '' }}"
            id="menu-overview"
            title="Dashboard">
            <i class="fa-solid fa-border-all"></i>
            <span>Dashboard</span>
          </a>
        </li>
      </ul>
    </div>

    <!-- Group: Manajemen Farm -->
    <div class="sidebar-menu-section">
      <div class="sidebar-menu-title">Manajemen Farm</div>
      <ul class="sidebar-menu-list">

        <!-- Dropdown: Slider Image -->
        <li class="sidebar-menu-item has-dropdown {{ request()->is('dashboard/sliders*') || request()->is('dashboard/dashboardadmins/slider*') ? 'open' : '' }}">
          <button type="button" class="sidebar-menu-link dropdown-toggle-btn" aria-expanded="false">
            <span class="link-title">
              <i class="fa-solid fa-images"></i>
              <span>Slider Image</span>
            </span>
            <i class="fa-solid fa-chevron-down arrow-icon"></i>
          </button>
          <ul class="sidebar-submenu">
            <li>
              <a href="{{ route('dashboard.sliders.index') }}"
                class="sidebar-submenu-link {{ request()->routeIs('dashboard.sliders.index') ? 'active' : '' }}">
                <span>Kelola Slider Image</span>
              </a>
            </li>
            <li>
              <a href="{{ route('dashboard.sliders.create') }}"
                class="sidebar-submenu-link {{ request()->routeIs('dashboard.sliders.create') ? 'active' : '' }}">
                <span>Tambah Slider Image</span>
              </a>
            </li>
          </ul>
        </li>

        <!-- Dropdown: Tentang Kami -->
        <li class="sidebar-menu-item has-dropdown {{ request()->is('dashboard/tentang-kami*') ? 'open' : '' }}">
          <button type="button" class="sidebar-menu-link dropdown-toggle-btn" aria-expanded="false">
            <span class="link-title">
              <i class="fa-solid fa-circle-info"></i>
              <span>Tentang Kami</span>
            </span>
            <i class="fa-solid fa-chevron-down arrow-icon"></i>
          </button>
          <ul class="sidebar-submenu">
            <li>
              <a href="{{ url('/dashboard/tentang-kami') }}"
                class="sidebar-submenu-link {{ request()->is('dashboard/tentang-kami') ? 'active' : '' }}">
                <span>Kelola Tentang Kami</span>
              </a>
            </li>
            <li>
              <a href="{{ route('dashboard.sliders.create') }}"
                class="sidebar-submenu-link {{ request()->routeIs('dashboard.sliders.create') ? 'active' : '' }}">
                <span>Tambah tentang kami</span>
              </a>
          </ul>
        </li>

        <!-- Dropdown: Program Pelatihan Aktif -->
        <li class="sidebar-menu-item has-dropdown {{ request()->is('dashboard/program-aktif*') ? 'open' : '' }}">
          <button type="button" class="sidebar-menu-link dropdown-toggle-btn" aria-expanded="false">
            <span class="link-title">
              <i class="fa-solid fa-chalkboard-user"></i>
              <span>Program Pelatihan Aktif</span>
            </span>
            <i class="fa-solid fa-chevron-down arrow-icon"></i>
          </button>
          <ul class="sidebar-submenu">
            <li>
              <a href="{{ route('admin.daftar-program-aktif.index') }}"
                class="sidebar-submenu-link {{ request()->routeIs('admin.daftar-program-aktif.*') ? 'active' : '' }}">
                <span>Daftar Program Aktif</span>
              </a>
            </li>
            <li>
              <a href="{{ route('admin.programaktif.create') }}"
                class="sidebar-submenu-link {{ request()->is('dashboard/dashboardadmins/programaktif/tambah') ? 'active' : '' }}">
                <span>Tambah Program Aktif</span>
              </a>
            </li>
            <li>
            <li>
              <a href="{{ route('admin.listprogramaktif.create') }}"
                class="sidebar-submenu-link {{ request()->routeIs('admin.listprogramaktif.create') ? 'active' : '' }}">
                <span>Tambah List Program pelatihan</span>
              </a>
            </li>
        </li>
      </ul>
      </li>

      <!-- Dropdown: Pelatihan -->
      <li class="sidebar-menu-item has-dropdown {{ request()->is('dashboard/pelatihan*') ? 'open' : '' }}">
        <button type="button" class="sidebar-menu-link dropdown-toggle-btn" aria-expanded="false">
          <span class="link-title">
            <i class="fa-solid fa-graduation-cap"></i>
            <span>Pelatihan</span>
          </span>
          <i class="fa-solid fa-chevron-down arrow-icon"></i>
        </button>
        <ul class="sidebar-submenu">
          <li>
            <a href="{{ url('/dashboard/pelatihan') }}"
              class="sidebar-submenu-link {{ request()->is('dashboard/pelatihan') ? 'active' : '' }}">
              <span>Daftar Pelatihan</span>
            </a>
          </li>
          <li>
            <a href="{{ url('/dashboard/pelatihan/create') }}"
              class="sidebar-submenu-link {{ request()->is('dashboard/pelatihan/create') ? 'active' : '' }}">
              <span>Tambah Pelatihan</span>
            </a>
          </li>
        </ul>
      </li>

      </ul>
    </div>

  </div>
</aside>
<nav class="custom-navbar">
    <!-- Section Kiri & Tengah: Toggle + Search Bar -->
    <div class="navbar-left-center">
        <!-- Tombol Buka Sidebar (Samping Kiri Search Bar) -->
        <button type="button" class="btn-toggle-sidebar" id="sidebarToggle" title="Buka Sidebar">
            <i class="fa-solid fa-bars"></i>
        </button>

        <!-- Search Bar Tengah Responsive -->
        <div class="navbar-center">
            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass search-icon"></i>
                <input type="text" class="search-input" placeholder="Search..." id="navbarSearch">
            </div>
        </div>
    </div>

    <!-- Section Kanan: Notifikasi & Profil -->
    <div class="navbar-right">
        <!-- Dropdown Notifikasi -->
        <div class="dropdown-wrapper">
            <button type="button" class="btn-notification" id="notifDropdownToggle">
                <i class="fa-regular fa-bell"></i>
                <span class="notification-badge"></span>
            </button>

            <div class="dropdown-menu-custom dropdown-menu-notification" id="notifDropdownMenu">
                <div class="notif-header">Notifikasi</div>
                <div class="notif-empty">Tidak ada notifikasi baru</div>
            </div>
        </div>

        <!-- Dropdown Profil -->
        <div class="dropdown-wrapper">
            <button type="button" class="btn-profile-trigger" id="profileDropdownToggle">
                <img src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name ?? 'Administrator') }}" alt="Avatar" class="profile-avatar">
                <span class="profile-name">{{ auth()->user()->name ?? 'Nama User' }}</span>
            </button>

            <div class="dropdown-menu-custom" id="profileDropdownMenu">
                <div class="dropdown-header-title">WELCOME !</div>
                <a href="#" class="dropdown-item-custom">My Account</a>
                <a href="{{ url('dashboard/dashboardonwer/dashboardsetting/ownersetting') }}" class="dropdown-item-custom">Settings</a>
                <a href="#" class="dropdown-item-custom">Lock Screens</a>
                <div class="dropdown-divider-custom"></div>
                <form method="POST" action="" style="margin: 0;">
                    @csrf
                    <button type="submit" class="dropdown-item-custom logout-btn">Logout</button>
                </form>
            </div>
        </div>
    </div>
</nav>
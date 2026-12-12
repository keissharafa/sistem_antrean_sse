    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="brand-mark">
                <i data-lucide="ticket" size="15" stroke-width="2.5"></i>
            </div>
            <span class="brand-name">AntrianQ</span>
        </div>

        <span class="nav-group-label">Menu</span>

        <a class="nav-item {{ request()->routeIs('admin') ? 'active' : '' }}" href="{{ route('admin') }}">
            <i data-lucide="layout-dashboard" size="15" stroke-width="2"></i>
            Dashboard
        </a>

        <a class="nav-item {{ request()->routeIs('admin.riwayat') ? 'active' : '' }}" href="{{ route('admin.riwayat') }}">
            <i data-lucide="users" size="15" stroke-width="2"></i>
            Riwayat Antrian
        </a>

        <a class="nav-item {{ request()->routeIs('admin.statistik') ? 'active' : '' }}" href="{{ route('admin.statistik') }}">
            <i data-lucide="bar-chart-2" size="15" stroke-width="2"></i>
            Statistik
        </a>

        <div class="sidebar-footer">
            <div class="status-dot"></div>
            <span class="status-text">Sistem aktif</span>
        </div>
    </aside>

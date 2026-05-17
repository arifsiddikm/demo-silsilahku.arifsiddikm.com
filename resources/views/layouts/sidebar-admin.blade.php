<aside class="sidebar" id="sidebar-admin">
    <div class="sidebar-logo">
        <img src="{{ asset('images/logo.svg') }}" alt="SilsilahKu">
        <div class="sidebar-logo-text">
            <span>SilsilahKu</span>
            <small>Admin Panel</small>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="sidebar-section-label">Dashboard</div>
        <a href="{{ route('admin.dashboard') }}"
           class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-chart-pie"></i> Dashboard
        </a>

        <div class="sidebar-section-label" style="margin-top:8px;">Manajemen</div>
        <a href="{{ route('admin.users.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <i class="fas fa-users"></i> Data Pengguna
        </a>
        <a href="{{ route('admin.accounts.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.accounts.*') ? 'active' : '' }}">
            <i class="fas fa-user-shield"></i> Akun Admin
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="sidebar-user-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div class="sidebar-user-info">
                <div class="sidebar-user-name">{{ auth()->user()->name }}</div>
                <div class="sidebar-user-role">Administrator</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}" id="logout-form-admin">
            @csrf
            <button type="button" class="sidebar-logout-btn"
                onclick="confirmLogout('logout-form-admin')">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </form>
    </div>
</aside>

<script>
function confirmLogout(formId) {
    Swal.fire({
        title: 'Konfirmasi Logout',
        text: 'Keluar dari admin panel?',
        icon: 'question', showCancelButton: true,
        confirmButtonText: 'Ya, Logout', cancelButtonText: 'Batal',
        confirmButtonColor: '#ef4444',
    }).then(r => { if (r.isConfirmed) document.getElementById(formId).submit(); });
}
</script>

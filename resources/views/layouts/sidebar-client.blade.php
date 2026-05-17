<aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <img src="{{ asset('images/logo.svg') }}" alt="SilsilahKu">
        <div class="sidebar-logo-text">
            <span>SilsilahKu</span>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="sidebar-section-label">Menu Utama</div>

        <a href="{{ route('client.dashboard') }}"
           class="sidebar-link {{ request()->routeIs('client.dashboard') ? 'active' : '' }}">
            <i class="fas fa-home"></i> Dashboard
        </a>

        <button type="button" class="sidebar-link" onclick="triggerNewSilsilah()">
            <i class="fas fa-plus-circle"></i> Silsilah Baru
        </button>

        <div class="sidebar-section-label" style="margin-top:8px;">Akun Saya</div>

        <a href="{{ route('client.profile') }}"
           class="sidebar-link {{ request()->routeIs('client.profile') ? 'active' : '' }}">
            <i class="fas fa-user-edit"></i> Edit Profil
        </a>

        <a href="{{ route('landing') }}" class="sidebar-link" target="_blank">
            <i class="fas fa-globe"></i> Beranda
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="sidebar-user-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div class="sidebar-user-info">
                <div class="sidebar-user-name">{{ auth()->user()->name }}</div>
                <div class="sidebar-user-role">Member</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}" id="logout-form-client">
            @csrf
            <button type="button" class="sidebar-logout-btn"
                onclick="confirmLogout('logout-form-client')">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </form>
    </div>
</aside>

<script>
function confirmLogout(formId) {
    Swal.fire({
        title: 'Konfirmasi Logout',
        text: 'Apakah Anda yakin ingin keluar?',
        icon: 'question', showCancelButton: true,
        confirmButtonText: 'Ya, Logout', cancelButtonText: 'Batal',
        confirmButtonColor: '#ef4444',
    }).then(r => { if (r.isConfirmed) document.getElementById(formId).submit(); });
}

function triggerNewSilsilah() {
    // Jika di dashboard, buka modal. Jika di halaman lain, redirect ke dashboard lalu buka.
    if (typeof openModal === 'function') {
        openModal('modal-new-silsilah');
    } else {
        window.location.href = '{{ route("client.dashboard") }}?new=1';
    }
}
</script>

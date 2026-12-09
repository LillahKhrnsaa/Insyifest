<header class="portal-topbar">
    <nav class="portal-topbar-inner" aria-label="Navigasi coach">
        <a href="{{ route('coach.dashboard') }}" class="portal-brand" aria-label="Aqua Motion, dashboard coach">
            <span class="portal-brand-mark"><img src="{{ asset('images/logocsc.png') }}" alt=""></span>
            <span class="portal-brand-copy"><strong>Cikampek Swimming Club</strong><small>Aqua Motion · Coach</small></span>
        </a>
        @auth
            <div class="portal-topbar-actions">
                <div class="portal-user-chip">
                    <span class="portal-user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                    <span><strong>{{ Auth::user()->name }}</strong><small><i></i> Pelatih aktif</small></span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="portal-logout" aria-label="Keluar dari akun" title="Keluar">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M10 17l5-5-5-5m5 5H3m9-9h5a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3h-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                </form>
            </div>
        @endauth
    </nav>
</header>

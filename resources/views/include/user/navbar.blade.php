<nav class="navbar navbar-main navbar-expand-lg px-2 px-md-3 mx-3 mx-md-4 shadow-none border-radius-xl" id="navbarBlur" data-scroll="false">
    <div class="container-fluid py-1 px-2 d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2 gap-md-3 flex-wrap">
            <div class="d-flex align-items-center gap-2">
                <i class="bx bx-buildings fs-5 text-primary d-md-none"></i>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-0 px-0">
                        <li class="breadcrumb-item text-sm d-none d-sm-inline">
                            <a class="text-muted text-decoration-none" href="{{ url('user/dashboard') }}">Portal Pegawai</a>
                        </li>
                        <li class="breadcrumb-item text-sm text-dark fw-bold active" aria-current="page">Aplikasi-HRD-MKT</li>
                    </ol>
                </nav>
            </div>
            <span class="u-pill-well d-none d-md-inline-flex align-items-center gap-2">
                <i class="bx bx-time-five text-primary"></i>
                <span id="userLiveClock">{{ \Carbon\Carbon::now('Asia/Jakarta')->translatedFormat('D, d M Y • H:i') }} WIB</span>
            </span>
        </div>

        <ul class="navbar-nav flex-row align-items-center gap-2">
            <li class="nav-item d-none d-sm-flex align-items-center me-2">
                <span class="small fw-semibold text-dark">{{ Auth::user()->nama_pegawai ?? 'Pegawai' }}</span>
            </li>
            <li class="nav-item">
                <a class="btn btn-sm btn-outline-secondary mb-0 cursor-pointer" href="{{ route('logout') }}"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="bx bx-power-off me-1"></i> <span class="d-none d-sm-inline">Logout</span>
                </a>
            </li>
        </ul>
    </div>
</nav>

<script>
    (function () {
        const el = document.getElementById('userLiveClock');
        if (!el) return;
        function tick() {
            const now = new Date();
            const d = now.toLocaleDateString('id-ID', { weekday: 'short', day: '2-digit', month: 'short', year: 'numeric', timeZone: 'Asia/Jakarta' });
            const t = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false, timeZone: 'Asia/Jakarta' });
            el.textContent = `${d} • ${t} WIB`;
        }
        tick();
        setInterval(tick, 1000);
    })();
</script>

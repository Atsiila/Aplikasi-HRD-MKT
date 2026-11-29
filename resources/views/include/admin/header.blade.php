<nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
    id="layout-navbar">
    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
        <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
            <i class="bx bx-menu bx-sm"></i>
        </a>
    </div>

    <div class="navbar-nav-right d-flex align-items-center w-100" id="navbar-collapse">
        <!-- Left: Page Breadcrumb & Live Date/Clock Pill -->
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <span class="fw-bold text-dark d-none d-sm-inline" style="letter-spacing: -0.01em;">
                Panel Admin HRD
            </span>
            <span class="skeuo-pill-well d-inline-flex align-items-center gap-2">
                <i class="bx bx-time-five text-primary"></i>
                <span id="adminLiveClock">
                    {{ \Carbon\Carbon::now('Asia/Jakarta')->translatedFormat('D, d M Y • H:i') }} WIB
                </span>
            </span>
        </div>

        <ul class="navbar-nav flex-row align-items-center ms-auto">
            <!-- User -->
            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                <a class="nav-link dropdown-toggle hide-arrow d-flex align-items-center gap-2" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <span class="d-none d-md-inline fw-semibold text-dark small">{{ Auth::user()->nama_pegawai ?? 'Admin' }}</span>
                    <div class="avatar avatar-online">
                        <img src="{{ asset('admin/assets/img/avatars/1.png') }}" alt="Admin Avatar"
                            class="w-px-40 h-auto rounded-circle" />
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item" href="{{ route('logout') }}"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="bx bx-power-off me-2"></i> {{ __('Logout') }}
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                </ul>
            </li>
            <!--/ User -->
        </ul>
    </div>
</nav>

<script>
    (function () {
        const clockEl = document.getElementById('adminLiveClock');
        if (!clockEl) return;
        function updateClock() {
            const now = new Date();
            const dateStr = now.toLocaleDateString('id-ID', {
                weekday: 'short',
                day: '2-digit',
                month: 'short',
                year: 'numeric',
                timeZone: 'Asia/Jakarta'
            });
            const timeStr = now.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false,
                timeZone: 'Asia/Jakarta'
            });
            clockEl.textContent = `${dateStr} • ${timeStr} WIB`;
        }
        updateClock();
        setInterval(updateClock, 1000);
    })();
</script>

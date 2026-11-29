<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default"
    data-assets-path="assets/" data-template="vertical-menu-template-free">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>Aplikasi-HRD-MKT</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon"
        href="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTIoMmTAmRH0abn7f5jb2sQvX8SOLsN2cCZ2A&s"
        class="rounded-circle" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
        rel="stylesheet" />

    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="{{ asset('admin/assets/vendor/fonts/boxicons.css') }}" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('admin/assets/vendor/css/core.css') }}"
        class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{ asset('admin/assets/vendor/css/theme-default.css') }}"
        class="template-customizer-theme-css" />
    <link rel="stylesheet" href="{{ asset('admin/assets/css/demo.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/assets/css/skeuomorphism-theme.css') }}" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="{{ asset('admin/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />

    <link rel="stylesheet" href="{{ asset('admin/assets/vendor/libs/apex-charts/apex-charts.css') }}" />

    <!-- Page CSS -->

    <!-- Helpers -->
    <script src="{{ asset('admin/assets/vendor/js/helpers.js') }}"></script>

    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="{{ asset('admin/assets/js/config.js') }}"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
    <!-- Toast Untuk Success -->
    @if (session('success'))
        <div class="bs-toast toast toast-placement-ex m-2 bg-success top-0 end-0 fade show toast-custom" role="alert"
            aria-live="assertive" aria-atomic="true" id="toastSuccess">
            <div class="toast-header">
                <i class="bi bi-check-circle me-2"></i>
                <div class="me-auto fw-semibold">Success</div>
                <small>Just Now</small>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body">
                {{ session('success') }}
            </div>
        </div>
    @endif
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- BAGIAN SIDEBAR -->

            @include('include.admin.sidebar')

            <!-- / BAGIAN SIDEBAR -->

            <!-- Layout container -->
            <div class="layout-page">
                <!-- INI BAGIAN HEADER -->

                @include('include.admin.header')

                <!-- / INI BAGIAN HEADER -->

                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <!-- Content -->

                    <div class="container-xxl flex-grow-1 container-p-y">
                        <!-- Welcome Banner Card -->
                        <div class="card mb-4">
                            <div class="row align-items-center g-0">
                                <div class="col-md-8">
                                    <div class="card-body">
                                        <div class="d-inline-flex align-items-center gap-2 skeuo-pill-well mb-3">
                                            <i class="bx bx-calendar text-primary"></i>
                                            <span>{{ \Carbon\Carbon::now('Asia/Jakarta')->translatedFormat('l, d F Y') }}</span>
                                        </div>
                                        <h4 class="fw-bold mb-2" style="color: #14181f; letter-spacing: -0.02em;">
                                            Selamat Datang Kembali, {{ Auth::user()->nama_pegawai ?? 'Admin' }}
                                        </h4>
                                        <p class="text-muted mb-4" style="max-width: 560px; line-height: 1.55;">
                                            Pantau kehadiran pegawai, pengajuan cuti, izin sakit, dan ringkasan operasional HRD secara langsung dari satu panel.
                                        </p>
                                        <div class="d-flex flex-wrap gap-2">
                                            <a href="{{ route('pegawai.index') }}" class="btn btn-primary cursor-pointer">
                                                <i class="bx bx-user me-1"></i> Data Pegawai
                                            </a>
                                            <a href="{{ route('absensi.index') }}" class="btn btn-outline-secondary cursor-pointer">
                                                <i class="bx bx-time-five me-1"></i> Rekap Absensi
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 text-center d-none d-md-block">
                                    <div class="card-body pb-0">
                                        <img src="{{ asset('admin/assets/img/illustrations/man-with-laptop-light.png') }}"
                                            height="155" alt="Ilustrasi Admin HRD"
                                            data-app-dark-img="illustrations/man-with-laptop-dark.png"
                                            data-app-light-img="illustrations/man-with-laptop-light.png" />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 4-Column KPI / Stat Cards -->
                        <div class="row g-4 mb-4">
                            <div class="col-sm-6 col-xl-3">
                                <div class="card h-100">
                                    <div class="card-body d-flex flex-column justify-content-between">
                                        <div class="d-flex align-items-center justify-content-between mb-3">
                                            <span class="kpi-icon-well text-primary">
                                                <i class="bx bx-group"></i>
                                            </span>
                                            <span class="badge bg-label-primary">Aktif</span>
                                        </div>
                                        <div>
                                            <div class="text-muted small fw-semibold mb-1">Total Pegawai</div>
                                            <div class="kpi-value mb-2">{{ $totalPegawai }}</div>
                                        </div>
                                        <a href="{{ route('pegawai.index') }}" class="small fw-semibold text-primary text-decoration-none">
                                            Lihat Detail <i class="bx bx-right-arrow-alt align-middle"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-6 col-xl-3">
                                <div class="card h-100">
                                    <div class="card-body d-flex flex-column justify-content-between">
                                        <div class="d-flex align-items-center justify-content-between mb-3">
                                            <span class="kpi-icon-well text-success">
                                                <i class="bx bx-user-check"></i>
                                            </span>
                                            <span class="badge bg-label-success">Hari Ini</span>
                                        </div>
                                        <div>
                                            <div class="text-muted small fw-semibold mb-1">Hadir Hari Ini</div>
                                            <div class="kpi-value mb-2">{{ $hadirHariIni }}</div>
                                        </div>
                                        <a href="{{ route('absensi.index') }}" class="small fw-semibold text-success text-decoration-none">
                                            Lihat Absensi <i class="bx bx-right-arrow-alt align-middle"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-6 col-xl-3">
                                <div class="card h-100">
                                    <div class="card-body d-flex flex-column justify-content-between">
                                        <div class="d-flex align-items-center justify-content-between mb-3">
                                            <span class="kpi-icon-well text-warning">
                                                <i class="bx bx-calendar-exclamation"></i>
                                            </span>
                                            <span class="badge bg-label-warning">Menunggu</span>
                                        </div>
                                        <div>
                                            <div class="text-muted small fw-semibold mb-1">Pengajuan Cuti Pending</div>
                                            <div class="kpi-value mb-2">{{ $cutiPending }}</div>
                                        </div>
                                        <a href="{{ route('cuti.menu') }}" class="small fw-semibold text-warning text-decoration-none">
                                            Tinjau Cuti <i class="bx bx-right-arrow-alt align-middle"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-6 col-xl-3">
                                <div class="card h-100">
                                    <div class="card-body d-flex flex-column justify-content-between">
                                        <div class="d-flex align-items-center justify-content-between mb-3">
                                            <span class="kpi-icon-well text-danger">
                                                <i class="bx bx-plus-medical"></i>
                                            </span>
                                            <span class="badge bg-label-danger">Hari Ini</span>
                                        </div>
                                        <div>
                                            <div class="text-muted small fw-semibold mb-1">Izin / Sakit</div>
                                            <div class="kpi-value mb-2">{{ $izinSakitHariIni }}</div>
                                        </div>
                                        <a href="{{ route('izin.sakit') }}" class="small fw-semibold text-danger text-decoration-none">
                                            Lihat Surat Sakit <i class="bx bx-right-arrow-alt align-middle"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Chart Cards -->
                        @php
                            $totalStatusAbsensi = $absensiHadir + $absensiPulang + $absensiSakit;
                            $pctHadir = $totalStatusAbsensi > 0 ? round(($absensiHadir / $totalStatusAbsensi) * 100, 1) : 0;
                            $pctPulang = $totalStatusAbsensi > 0 ? round(($absensiPulang / $totalStatusAbsensi) * 100, 1) : 0;
                            $pctSakit = $totalStatusAbsensi > 0 ? round(($absensiSakit / $totalStatusAbsensi) * 100, 1) : 0;

                            $yearlyValues = array_values($absensiPerTahun->toArray());
                            $yearlyCount = count($yearlyValues);
                            $growthText = null;
                            $growthPositive = true;
                            if ($yearlyCount >= 2 && $yearlyValues[$yearlyCount - 2] > 0) {
                                $prev = $yearlyValues[$yearlyCount - 2];
                                $curr = $yearlyValues[$yearlyCount - 1];
                                $diffPct = round((($curr - $prev) / $prev) * 100, 1);
                                $growthPositive = $diffPct >= 0;
                                $growthText = ($diffPct >= 0 ? '+' : '') . $diffPct . '% YoY';
                            }
                        @endphp
                        <div class="row g-4">
                            <div class="col-lg-6">
                                <div class="card h-100">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="mb-0 fw-bold">Statistik Status Absensi</h5>
                                            <small class="text-muted">Proporsi keseluruhan catatan hadir, pulang, dan sakit</small>
                                        </div>
                                        <span class="badge bg-label-info">Keseluruhan</span>
                                    </div>
                                    <div class="card-body d-flex flex-column justify-content-between gap-3">
                                        <div class="skeuo-chart-well position-relative d-flex align-items-center justify-content-center" style="height: 230px;">
                                            <canvas id="myChart1"></canvas>
                                            <div class="position-absolute text-center" style="pointer-events: none;">
                                                <div class="text-muted small fw-semibold" style="font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.04em;">Total</div>
                                                <div class="fw-bold" style="font-size: 1.65rem; color: #14181f; line-height: 1.1; font-variant-numeric: tabular-nums;">
                                                    {{ $totalStatusAbsensi }}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-2">
                                            <div class="col-4">
                                                <div class="chart-legend-pill text-center">
                                                    <div class="d-flex align-items-center justify-content-center gap-1 small text-muted fw-semibold">
                                                        <span class="rounded-circle d-inline-block" style="width: 8px; height: 8px; background: #10b981;"></span>
                                                        Hadir
                                                    </div>
                                                    <div class="fw-bold text-dark" style="font-variant-numeric: tabular-nums;">
                                                        {{ $absensiHadir }} <small class="text-muted fw-normal">({{ $pctHadir }}%)</small>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="chart-legend-pill text-center">
                                                    <div class="d-flex align-items-center justify-content-center gap-1 small text-muted fw-semibold">
                                                        <span class="rounded-circle d-inline-block" style="width: 8px; height: 8px; background: #f59e0b;"></span>
                                                        Pulang
                                                    </div>
                                                    <div class="fw-bold text-dark" style="font-variant-numeric: tabular-nums;">
                                                        {{ $absensiPulang }} <small class="text-muted fw-normal">({{ $pctPulang }}%)</small>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="chart-legend-pill text-center">
                                                    <div class="d-flex align-items-center justify-content-center gap-1 small text-muted fw-semibold">
                                                        <span class="rounded-circle d-inline-block" style="width: 8px; height: 8px; background: #ef4444;"></span>
                                                        Sakit
                                                    </div>
                                                    <div class="fw-bold text-dark" style="font-variant-numeric: tabular-nums;">
                                                        {{ $absensiSakit }} <small class="text-muted fw-normal">({{ $pctSakit }}%)</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="card h-100">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="mb-0 fw-bold">Tren Absensi per Tahun</h5>
                                            <small class="text-muted">Perbandingan total catatan kehadiran tahunan</small>
                                        </div>
                                        @if ($growthText)
                                            <span class="badge {{ $growthPositive ? 'bg-label-success' : 'bg-label-danger' }}">
                                                {{ $growthText }}
                                            </span>
                                        @else
                                            <span class="badge bg-label-primary">Tahunan</span>
                                        @endif
                                    </div>
                                    <div class="card-body d-flex flex-column justify-content-between">
                                        <div class="skeuo-chart-well" style="height: 300px;">
                                            <canvas id="myChart2"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    

                    <!-- / Content -->

                    <!-- Footer -->
                    @include('include.admin.footer')
                    <!-- / Footer -->

                    <div class="content-backdrop fade"></div>
                </div>
                <!-- Content wrapper -->
            </div>
            <!-- / Layout page -->
        </div>

        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->

    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
    <script src="{{ asset('admin/assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('admin/assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('admin/assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('admin/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>

    <script src="{{ asset('admin/assets/vendor/js/menu.js') }}"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="{{ asset('admin/assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>

    <!-- Main JS -->
    <script src="{{ asset('admin/assets/js/main.js') }}"></script>

    <!-- Page JS -->
    <script src="{{ asset('admin/assets/js/dashboards-analytics.js') }}"></script>

    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>

    {{-- UNTU TOAST 1.5 DETIK --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toastSuccess = document.getElementById('toastSuccess');
            const toastError = document.getElementById('toastError');

            if (toastSuccess) {
                setTimeout(function() {
                    toastSuccess.classList.add('toast-hide');
                }, 2000);
            }

            if (toastError) {
                setTimeout(function() {
                    toastError.classList.add('toast-hide');
                }, 2000);
            }
        });
    </script>


    {{-- JS CHART --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const customTooltip = {
            backgroundColor: 'rgba(15, 23, 42, 0.92)',
            titleColor: '#f8fafc',
            bodyColor: '#e2e8f0',
            borderColor: 'rgba(255, 255, 255, 0.14)',
            borderWidth: 1,
            cornerRadius: 10,
            padding: 12,
            displayColors: true,
            boxPadding: 5,
            titleFont: { family: "'Plus Jakarta Sans', sans-serif", size: 13, weight: '700' },
            bodyFont: { family: "'Plus Jakarta Sans', sans-serif", size: 12, weight: '500' }
        };

        const ctx1 = document.getElementById('myChart1').getContext('2d');
        new Chart(ctx1, {
            type: 'doughnut',
            data: {
                labels: ['Hadir', 'Pulang', 'Sakit'],
                datasets: [{
                    label: 'Jumlah Absensi',
                    data: [{{ $absensiHadir }}, {{ $absensiPulang }}, {{ $absensiSakit }}],
                    backgroundColor: ['#10b981', '#f59e0b', '#ef4444'],
                    borderColor: '#f4f6fa',
                    borderWidth: 3,
                    borderRadius: 6,
                    spacing: 3,
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: {
                    legend: { display: false },
                    tooltip: customTooltip
                }
            }
        });

        const ctx2 = document.getElementById('myChart2').getContext('2d');
        const areaGradient = ctx2.createLinearGradient(0, 0, 0, 260);
        areaGradient.addColorStop(0, 'rgba(37, 99, 235, 0.32)');
        areaGradient.addColorStop(1, 'rgba(37, 99, 235, 0.0)');

        new Chart(ctx2, {
            type: 'line',
            data: {
                labels: {!! json_encode(array_keys($absensiPerTahun->toArray())) !!},
                datasets: [{
                    label: 'Total Absensi',
                    data: {!! json_encode(array_values($absensiPerTahun->toArray())) !!},
                    borderColor: '#2563eb',
                    backgroundColor: areaGradient,
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    pointBackgroundColor: '#2563eb',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 3,
                    pointHoverBackgroundColor: '#1d4ed8',
                    pointHoverBorderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: customTooltip
                },
                scales: {
                    x: {
                        grid: { display: false, drawBorder: false },
                        ticks: { color: '#475569', font: { weight: '600' } }
                    },
                    y: {
                        beginAtZero: true,
                        border: { display: false },
                        grid: { color: 'rgba(15, 23, 42, 0.06)' },
                        ticks: { precision: 0, color: '#64748b' }
                    }
                }
            }
        });
    </script>
</body>

</html>

@extends('layouts.user.template')

@section('content')
    @php
        $user = Auth::user();
        $avatarUrl = $user->profile_photo
            ? asset('uploads/' . $user->profile_photo)
            : asset('user/assets/img/team-1.jpg');

        $todayStr = \Carbon\Carbon::today('Asia/Jakarta')->toDateString();
        $todayAbsen = \App\Models\Absensi::where('id_user', $user->id)
            ->whereDate('tanggal_absen', $todayStr)
            ->first();

        if (!$todayAbsen) {
            $statusHariIni = 'Belum Absen';
            $statusBadgeClass = 'bg-warning text-dark';
        } elseif ($todayAbsen->status === 'sakit') {
            $statusHariIni = 'Izin Sakit';
            $statusBadgeClass = 'bg-danger';
        } elseif ($todayAbsen->jam_keluar) {
            $statusHariIni = 'Selesai (Pulang)';
            $statusBadgeClass = 'bg-info';
        } else {
            $statusHariIni = 'Sudah Masuk';
            $statusBadgeClass = 'bg-success';
        }

        $hadirBulanIni = \App\Models\Absensi::where('id_user', $user->id)
            ->whereYear('tanggal_absen', \Carbon\Carbon::now('Asia/Jakarta')->year)
            ->whereMonth('tanggal_absen', \Carbon\Carbon::now('Asia/Jakarta')->month)
            ->where('status', '!=', 'sakit')
            ->count();

        $totalCuti = \App\Models\Cutis::where('id_user', $user->id)->count();
        $cutiPending = \App\Models\Cutis::where('id_user', $user->id)
            ->where('status_cuti', 'Menunggu')
            ->count();

        $monthAbsensiMap = \App\Models\Absensi::where('id_user', $user->id)
            ->get(['tanggal_absen', 'jam_masuk', 'jam_keluar', 'status', 'note'])
            ->keyBy('tanggal_absen')
            ->map(function ($a) {
                return [
                    'status' => $a->status,
                    'jam_masuk' => $a->jam_masuk ? \Carbon\Carbon::parse($a->jam_masuk)->format('H:i') : null,
                    'jam_keluar' => $a->jam_keluar ? \Carbon\Carbon::parse($a->jam_keluar)->format('H:i') : null,
                    'note' => $a->note,
                ];
            });
    @endphp

    <style>
        .u-calendar-table {
            table-layout: fixed;
            width: 100%;
        }
        .u-calendar-table th {
            background: #eef1f6 !important;
            color: #475569 !important;
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            border: 1px solid #e2e8f0 !important;
            padding: 0.55rem 0.15rem;
        }
        @media (max-width: 575.98px) {
            .u-calendar-table td {
                height: 42px !important;
                font-size: 0.8125rem;
                padding: 0.25rem 0.1rem !important;
            }
            .u-calendar-today {
                width: 28px !important;
                height: 28px !important;
                font-size: 0.8125rem;
            }
        }
        .u-calendar-table td {
            background: #ffffff;
            border: 1px solid #e2e8f0 !important;
            height: 54px;
            vertical-align: middle;
            font-weight: 600;
            color: #334155;
            cursor: pointer;
            transition: background-color 0.15s ease, transform 0.12s ease;
        }
        .u-calendar-table td.u-calendar-day:hover {
            background: #eef4ff;
        }
        .u-calendar-table td.is-selected {
            box-shadow: inset 0 0 0 2px #3b82f6;
            background: #eff6ff;
        }
        .u-calendar-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            display: block;
            margin: 3px auto 0;
        }
        .u-calendar-today {
            background: linear-gradient(180deg, #3b82f6 0%, #1d4ed8 100%) !important;
            color: #ffffff !important;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.3);
        }
    </style>

    <div class="container-fluid py-4">
        <!-- 3 KPI Mini-Cards -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-4">
                <div class="card tilt-card h-100">
                    <div class="card-body d-flex align-items-center justify-content-between p-3">
                        <div>
                            <div class="text-muted small fw-semibold mb-1">Absensi Hari Ini</div>
                            <span class="badge {{ $statusBadgeClass }}">{{ $statusHariIni }}</span>
                        </div>
                        <span class="u-kpi-well text-primary d-none d-sm-inline-flex">
                            <i class="bx bx-user-check"></i>
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="card tilt-card h-100">
                    <div class="card-body d-flex align-items-center justify-content-between p-3">
                        <div>
                            <div class="text-muted small fw-semibold mb-1">Hadir Bulan Ini</div>
                            <h4 class="mb-0 fw-bold text-dark"><span class="u-countup" data-target="{{ $hadirBulanIni }}">{{ $hadirBulanIni }}</span> Hari</h4>
                        </div>
                        <span class="u-kpi-well text-success d-none d-sm-inline-flex">
                            <i class="bx bx-calendar-check"></i>
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card tilt-card h-100">
                    <div class="card-body d-flex align-items-center justify-content-between p-3">
                        <div>
                            <div class="text-muted small fw-semibold mb-1">Pengajuan Cuti</div>
                            <h4 class="mb-0 fw-bold text-dark">
                                <span class="u-countup" data-target="{{ $totalCuti }}">{{ $totalCuti }}</span>
                                @if ($cutiPending > 0)
                                    <small class="text-warning fw-semibold" style="font-size: 0.78rem;">({{ $cutiPending }} Menunggu)</small>
                                @endif
                            </h4>
                        </div>
                        <span class="u-kpi-well text-warning">
                            <i class="bx bx-calendar-minus"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Card Selamat Datang (Light Neumorphic) -->
            <div class="col-lg-5">
                <div class="card tilt-card h-100">
                    <div class="card-body d-flex flex-column justify-content-between gap-4">
                        <div>
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <img src="{{ $avatarUrl }}" alt="Foto Profil"
                                    class="rounded-circle border shadow-sm"
                                    style="width: 64px; height: 64px; object-fit: cover;">
                                <div>
                                    <h5 class="mb-1 fw-bold text-dark">Selamat Datang, {{ $user->nama_pegawai }}</h5>
                                    <span class="badge {{ $user->status_pegawai == 1 ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $user->status_pegawai == 1 ? 'Pegawai Aktif' : 'Tidak Aktif' }}
                                    </span>
                                </div>
                            </div>

                            <div class="p-3 rounded-3 border bg-light d-flex flex-column gap-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted small"><i class="bx bx-briefcase me-1"></i> Jabatan</span>
                                    <span class="fw-semibold text-dark small">{{ $user->jabatan->nama_jabatan ?? 'Tidak ada jabatan' }}</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted small"><i class="bx bx-calendar me-1"></i> Tanggal Masuk</span>
                                    <span class="fw-semibold text-dark small">
                                        {{ $user->tanggal_masuk ? \Carbon\Carbon::parse($user->tanggal_masuk)->translatedFormat('d F Y') : '-' }}
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted small"><i class="bx bx-map-pin me-1"></i> Penempatan</span>
                                    <span class="fw-semibold text-dark small">{{ $user->officeSetting->nama_kantor ?? 'Kantor Utama' }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <a href="{{ route('welcome.index') }}" class="btn btn-primary py-2 cursor-pointer">
                                <i class="bx bx-face me-1"></i> Absen Wajah Sekarang
                            </a>
                            <a href="{{ route('user.profile.index') }}" class="btn btn-outline-secondary btn-sm py-2 cursor-pointer">
                                <i class="bx bx-user me-1"></i> Lihat &amp; Edit Profil
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kalender (Light Neumorphic) -->
            <div class="col-lg-7">
                <div class="card h-100">
                    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div>
                            <h5 id="calendarTitle" class="mb-0 fw-bold text-dark">Kalender</h5>
                            <small class="text-muted">Jadwal harian bulan berjalan</small>
                        </div>
                        <div class="d-flex gap-2">
                            <button id="prevMonth" type="button" class="btn btn-outline-secondary btn-sm cursor-pointer">
                                <i class="bx bx-chevron-left"></i> Prev
                            </button>
                            <button id="nextMonth" type="button" class="btn btn-outline-secondary btn-sm cursor-pointer">
                                Next <i class="bx bx-chevron-right"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="calendarSkeleton" class="d-flex flex-column gap-2">
                            <div class="skeuo-skeleton" style="height: 36px;"></div>
                            <div class="skeuo-skeleton" style="height: 220px;"></div>
                        </div>
                        <div id="calendar" class="table-responsive d-none"></div>
                        <div id="calendarDetailBox" class="mt-3 p-3 rounded-3 border bg-light small text-muted">
                            <i class="bx bx-info-circle text-primary me-1"></i> Klik tanggal pada kalender untuk melihat detail kehadiran Anda.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Count-up animation for KPI stats
            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (!reduceMotion) {
                document.querySelectorAll('.u-countup').forEach((el) => {
                    const target = parseInt(el.getAttribute('data-target') || '0', 10);
                    if (target <= 0) return;
                    let current = 0;
                    const step = Math.max(1, Math.ceil(target / 18));
                    const timer = setInterval(() => {
                        current += step;
                        if (current >= target) {
                            el.textContent = target;
                            clearInterval(timer);
                        } else {
                            el.textContent = current;
                        }
                    }, 24);
                });
            }

            const attendanceMap = @json($monthAbsensiMap);
            const monthNames = [
                'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
            ];
            const dayNames = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];

            const today = new Date();
            let currentYear = today.getFullYear();
            let currentMonth = today.getMonth();

            function formatKey(y, m, d) {
                return `${y}-${String(m + 1).padStart(2, '0')}-${String(d).padStart(2, '0')}`;
            }

            function renderCalendar(year, month) {
                document.getElementById('calendarTitle').textContent = `${monthNames[month]} ${year}`;
                const firstDay = new Date(year, month, 1).getDay();
                const daysInMonth = new Date(year, month + 1, 0).getDate();

                let html = '<table class="table u-calendar-table text-center mb-0"><thead><tr>';
                dayNames.forEach(d => { html += `<th>${d}</th>`; });
                html += '</tr></thead><tbody><tr>';

                for (let i = 0; i < firstDay; i++) {
                    html += '<td class="bg-light" style="cursor:default;"></td>';
                }

                for (let day = 1; day <= daysInMonth; day++) {
                    const cellIndex = (firstDay + day - 1) % 7;
                    if (day > 1 && cellIndex === 0) {
                        html += '</tr><tr>';
                    }

                    const dateKey = formatKey(year, month, day);
                    const rec = attendanceMap[dateKey];
                    const dotHtml = rec
                        ? `<span class="u-calendar-dot" style="background: ${rec.status === 'sakit' ? '#ef4444' : '#10b981'};"></span>`
                        : '';

                    const isToday = day === today.getDate() && month === today.getMonth() && year === today.getFullYear();
                    if (isToday) {
                        html += `<td class="u-calendar-day" data-date="${dateKey}" data-label="${day} ${monthNames[month]} ${year}"><span class="u-calendar-today">${day}</span>${dotHtml}</td>`;
                    } else {
                        html += `<td class="u-calendar-day" data-date="${dateKey}" data-label="${day} ${monthNames[month]} ${year}">${day}${dotHtml}</td>`;
                    }
                }

                const trailing = (7 - ((firstDay + daysInMonth) % 7)) % 7;
                for (let i = 0; i < trailing; i++) {
                    html += '<td class="bg-light" style="cursor:default;"></td>';
                }

                html += '</tr></tbody></table>';
                const calEl = document.getElementById('calendar');
                calEl.innerHTML = html;

                calEl.querySelectorAll('.u-calendar-day').forEach((cell) => {
                    cell.addEventListener('click', () => {
                        calEl.querySelectorAll('.u-calendar-day').forEach(c => c.classList.remove('is-selected'));
                        cell.classList.add('is-selected');
                        const key = cell.getAttribute('data-date');
                        const label = cell.getAttribute('data-label');
                        const rec = attendanceMap[key];
                        const detailBox = document.getElementById('calendarDetailBox');

                        let detailHtml = '';
                        if (!rec) {
                            detailHtml = `<strong class="text-dark">${label}:</strong> Tidak ada catatan absensi pada tanggal ini.`;
                        } else if (rec.status === 'sakit') {
                            detailHtml = `<strong class="text-dark">${label}:</strong> <span class="badge bg-danger">Izin Sakit</span> ${rec.note ? '(' + rec.note + ')' : ''}`;
                        } else {
                            detailHtml = `<strong class="text-dark">${label}:</strong> <span class="badge bg-success">Hadir</span> Masuk <strong>${rec.jam_masuk || '-'}</strong> &bull; Pulang <strong>${rec.jam_keluar || 'Belum Pulang'}</strong> ${rec.note ? '&bull; ' + rec.note : ''}`;
                        }
                        detailBox.innerHTML = detailHtml;

                        if (window.innerWidth < 768) {
                            document.getElementById('calMobileBody').innerHTML = detailHtml;
                            bootstrap.Modal.getOrCreateInstance(document.getElementById('calendarMobileModal')).show();
                        }
                    });
                });
            }

            document.getElementById('prevMonth').addEventListener('click', () => {
                currentMonth--;
                if (currentMonth < 0) { currentMonth = 11; currentYear--; }
                renderCalendar(currentYear, currentMonth);
            });

            document.getElementById('nextMonth').addEventListener('click', () => {
                currentMonth++;
                if (currentMonth > 11) { currentMonth = 0; currentYear++; }
                renderCalendar(currentYear, currentMonth);
            });

            // Smooth reveal from skeleton shimmer
            setTimeout(() => {
                document.getElementById('calendarSkeleton')?.classList.add('d-none');
                document.getElementById('calendar')?.classList.remove('d-none');
                renderCalendar(currentYear, currentMonth);
            }, 180);
        });
    </script>

    <!-- Mobile Touch-Friendly Calendar Detail Modal -->
    <div class="modal fade" id="calendarMobileModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-header py-2">
                    <h6 class="modal-title fw-bold mb-0">Detail Kehadiran</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div id="calMobileBody" class="modal-body small"></div>
            </div>
        </div>
    </div>
@endsection

@extends('layouts.admin.template')

@section('content')
    <style>
        .admin-face-viewport {
            position: relative;
            width: 100%;
            aspect-ratio: 4 / 3;
            background: #0f172a;
            border-radius: 0.75rem;
            overflow: hidden;
        }
        .admin-face-viewport video,
        .admin-face-viewport canvas {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: scaleX(-1);
        }
        .admin-face-pill {
            position: absolute;
            left: 50%;
            bottom: 12px;
            transform: translateX(-50%);
            z-index: 5;
            padding: 0.4rem 0.9rem;
            border-radius: 999px;
            font-size: 0.8125rem;
            font-weight: 600;
            color: #fff;
            background: rgba(15, 23, 42, 0.85);
            white-space: nowrap;
            max-width: 92%;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .admin-face-pill.is-matched { background: rgba(16, 185, 129, 0.92); }
        .admin-face-pill.is-mismatch { background: rgba(239, 68, 68, 0.92); }
    </style>

    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Menu Absensi /</span> Absensi &amp; Lokasi Kantor</h4>

        @if (session('success'))
            <div class="bs-toast toast toast-placement-ex m-2 bg-success top-0 end-0 fade show toast-custom" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-header">
                    <i class="bi bi-check-circle me-2"></i>
                    <div class="me-auto fw-semibold">Success</div>
                    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                <div class="toast-body">{{ session('success') }}</div>
            </div>
        @endif

        @if (session('error'))
            <div class="bs-toast toast toast-placement-ex m-2 bg-danger top-0 end-0 fade show toast-custom" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-header">
                    <i class="bx bx-error me-2"></i>
                    <div class="me-auto fw-semibold">Error</div>
                    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                <div class="toast-body">{{ session('error') }}</div>
            </div>
        @endif

        <!-- Ringkasan Kehadiran Hari Ini -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-muted d-block">Absensi Masuk Hari Ini</small>
                            <h4 class="mb-0 fw-bold">{{ $todayCount }} Pegawai</h4>
                        </div>
                        <span class="badge bg-label-success p-2"><i class="bx bx-user-check fs-4"></i></span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-muted d-block">Telat Hari Ini</small>
                            <h4 class="mb-0 fw-bold text-warning">{{ $todayLateCount }} Pegawai</h4>
                        </div>
                        <span class="badge bg-label-warning p-2"><i class="bx bx-time-five fs-4"></i></span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-muted d-block">Total Potongan Telat Hari Ini</small>
                            <h4 class="mb-0 fw-bold text-danger">Rp {{ number_format($todayPotonganTotal, 0, ',', '.') }}</h4>
                        </div>
                        <span class="badge bg-label-danger p-2"><i class="bx bx-money fs-4"></i></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pengaturan Jam Masuk & Potongan Gaji Telat Otomatis -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h5 class="mb-0">Aturan Jam Masuk &amp; Potongan Telat Otomatis</h5>
                    <small class="text-muted">Pegawai yang absen melewati batas jam masuk + toleransi akan otomatis dicatat telat dan dipotong gajinya.</small>
                </div>
                <a href="{{ route('lokasi-kantor.index') }}" class="btn btn-sm btn-outline-primary">
                    <i class="bx bx-map-pin me-1"></i> Kelola Lokasi Kantor
                </a>
            </div>
            <div class="card-body">
                <form action="{{ route('absensi.rule.update') }}" method="POST" class="row g-3 align-items-end">
                    @csrf
                    <div class="col-md-2">
                        <label for="jam_masuk_maksimal" class="form-label">Batas Jam Masuk</label>
                        <input type="time" class="form-control" id="jam_masuk_maksimal" name="jam_masuk_maksimal"
                            value="{{ old('jam_masuk_maksimal', isset($attendanceRule) ? substr($attendanceRule->jam_masuk_maksimal, 0, 5) : '08:00') }}" required>
                    </div>
                    <div class="col-md-2">
                        <label for="toleransi_menit" class="form-label">Toleransi (Menit)</label>
                        <input type="number" min="0" max="240" class="form-control" id="toleransi_menit" name="toleransi_menit"
                            value="{{ old('toleransi_menit', $attendanceRule->toleransi_menit ?? 0) }}" required>
                    </div>
                    <div class="col-md-2">
                        <label for="jam_pulang_minimal" class="form-label">Jam Pulang Standar</label>
                        <input type="time" class="form-control" id="jam_pulang_minimal" name="jam_pulang_minimal"
                            value="{{ old('jam_pulang_minimal', isset($attendanceRule) ? substr($attendanceRule->jam_pulang_minimal, 0, 5) : '17:00') }}" required>
                    </div>
                    <div class="col-md-3">
                        <label for="potongan_telat" class="form-label">Potongan Telat (Rp)</label>
                        <input type="number" min="0" step="1000" class="form-control" id="potongan_telat" name="potongan_telat"
                            value="{{ old('potongan_telat', $attendanceRule->potongan_telat ?? 50000) }}" required>
                    </div>
                    <div class="col-md-2">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" id="potong_gaji_otomatis" name="potong_gaji_otomatis" value="1"
                                {{ old('potong_gaji_otomatis', $attendanceRule->potong_gaji_otomatis ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="potong_gaji_otomatis">Potong Otomatis</label>
                        </div>
                    </div>
                    <div class="col-md-1 d-grid">
                        <button type="submit" class="btn btn-primary cursor-pointer">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Daftar Absensi -->
        <section class="attendance-list">
            <div class="card">
                <h5 class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <span>Data Absensi Pegawai</span>
                    <button type="button" class="btn rounded-pill btn-info cursor-pointer" onclick="openAdminFaceModal('checkin')">
                        <i class="bx bx-face me-1"></i> Scan Wajah &amp; Absen Masuk
                    </button>
                </h5>

                <div class="table-responsive text-nowrap">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Foto</th>
                                <th>Nama Pegawai</th>
                                <th>Tanggal</th>
                                <th>Jam Masuk</th>
                                <th>Jam Keluar</th>
                                <th>Metode</th>
                                <th>Jarak Kantor</th>
                                <th>Status / Telat</th>
                                <th>Potongan Gaji</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($absensi as $data)
                                <tr>
                                    <td>{{ $loop->index + 1 }}</td>
                                    <td>
                                        @if ($data->photo)
                                            <img src="{{ asset('uploads/' . $data->photo) }}" alt="Foto Absen"
                                                style="width: 40px; height: 40px; object-fit: cover; border-radius: 6px;">
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>{{ $data->user->nama_pegawai }}</td>
                                    <td>{{ \Carbon\Carbon::parse($data->tanggal_absen)->translatedFormat('d F Y') }}</td>
                                    <td>{{ $data->jam_masuk ? \Carbon\Carbon::parse($data->jam_masuk)->format('H.i') : '-' }}</td>
                                    <td>{{ $data->jam_keluar ? \Carbon\Carbon::parse($data->jam_keluar)->format('H.i') : 'Belum Absen Pulang' }}</td>
                                    <td>
                                        @if ($data->metode_absen === 'face_recognition')
                                            <span class="badge bg-label-success">Wajah</span>
                                        @else
                                            <span class="badge bg-label-secondary">Manual</span>
                                        @endif
                                    </td>
                                    <td>{{ !is_null($data->distance_meters) ? round($data->distance_meters) . ' m' : '-' }}</td>
                                    <td>
                                        @if ($data->status === 'sakit')
                                            <span class="badge bg-label-danger">Sakit</span>
                                        @elseif (($data->effective_menit_telat ?? $data->menit_telat) > 0)
                                            <span class="badge bg-label-warning">Telat {{ $data->effective_menit_telat ?? $data->menit_telat }} mnt</span>
                                        @else
                                            <span class="badge bg-label-success">Tepat Waktu</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($data->potongan_gaji > 0)
                                            <span class="text-danger fw-semibold">-Rp {{ number_format($data->potongan_gaji, 0, ',', '.') }}</span>
                                        @else
                                            <span class="text-muted">Rp 0</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if (is_null($data->jam_keluar) && $data->status !== 'sakit')
                                            <button type="button" class="btn btn-warning btn-sm cursor-pointer"
                                                onclick="openAdminFaceModal('checkout', {{ $data->id }}, {{ $data->id_user }}, @js($data->user->nama_pegawai))">
                                                <i class="bx bx-face me-1"></i> Scan Absen Pulang
                                            </button>
                                        @else
                                            <button class="btn btn-secondary btn-sm" disabled>Selesai</button>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>

    <!-- Modal Scan Wajah & Lokasi (Admin) -->
    <div class="modal fade" id="adminFaceModal" tabindex="-1" aria-labelledby="adminFaceModalLabel" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="adminFaceModalLabel">Scan Wajah Pegawai</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup" onclick="stopAdminCamera()"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-7">
                            <div class="admin-face-viewport">
                                <video id="adminFaceVideo" autoplay muted playsinline></video>
                                <canvas id="adminFaceOverlay"></canvas>
                                <div id="adminFacePill" class="admin-face-pill">Menyiapkan kamera...</div>
                            </div>
                            <canvas id="adminCaptureCanvas" class="d-none"></canvas>
                        </div>
                        <div class="col-md-5 d-flex flex-column justify-content-between gap-2">
                            <div>
                                <div class="mb-3">
                                    <label for="adminSelectPegawai" class="form-label">Pegawai</label>
                                    <select id="adminSelectPegawai" class="form-select">
                                        <option value="">-- Otomatis dari wajah / Pilih --</option>
                                        @foreach ($pegawai as $item)
                                            <option value="{{ $item->id }}">{{ $item->nama_pegawai }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="p-2 rounded border bg-light mb-2">
                                    <small class="d-block fw-semibold text-dark">Status Lokasi:</small>
                                    <small id="adminLocationText" class="text-muted">Mendeteksi lokasi...</small>
                                </div>
                                <div class="p-2 rounded border bg-light">
                                    <small class="d-block fw-semibold text-dark">Status Wajah:</small>
                                    <small id="adminMatchText" class="text-muted">Menunggu deteksi wajah...</small>
                                </div>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="button" id="btnAdminSubmitAbsen" class="btn btn-primary cursor-pointer" disabled>
                                    Simpan Absen Masuk
                                </button>
                                <button type="button" id="btnAdminRegisterFace" class="btn btn-outline-secondary btn-sm cursor-pointer" disabled>
                                    Daftarkan / Perbarui Wajah Pegawai Ini
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/@vladmandic/face-api/dist/face-api.js"></script>
    <script>
        const OFFICE_SETTING = @json($officeSetting);
        const ENROLLED_PEGAWAI = @json($enrolledPegawai);
        const MODEL_URL = 'https://cdn.jsdelivr.net/npm/@vladmandic/face-api/model/';
        const MATCH_THRESHOLD = 0.55;

        let adminStream = null;
        let adminInterval = null;
        let modelsLoaded = false;
        let currentMode = 'checkin'; // 'checkin' | 'checkout'
        let targetAbsenId = null;
        let latestDescriptor = null;
        let isFaceMatched = false;
        let isLocationValid = false;
        let currentLat = null;
        let currentLng = null;

        document.getElementById('btnUseCurrentLocation')?.addEventListener('click', async () => {
            const latEl = document.getElementById('office_latitude');
            const lngEl = document.getElementById('office_longitude');

            if (navigator.geolocation && window.isSecureContext) {
                try {
                    const pos = await new Promise((resolve, reject) => {
                        navigator.geolocation.getCurrentPosition(resolve, () => {
                            navigator.geolocation.getCurrentPosition(resolve, reject, { enableHighAccuracy: false, timeout: 8000 });
                        }, { enableHighAccuracy: true, timeout: 8000 });
                    });
                    latEl.value = pos.coords.latitude.toFixed(7);
                    lngEl.value = pos.coords.longitude.toFixed(7);
                    Swal.fire('Berhasil', 'Koordinat lokasi saat ini berhasil diambil. Klik Simpan untuk menerapkan.', 'success');
                    return;
                } catch (e) {}
            }

            try {
                const res = await fetch('https://ipwho.is/');
                const data = await res.json();
                if (data && data.success && data.latitude && data.longitude) {
                    latEl.value = Number(data.latitude).toFixed(7);
                    lngEl.value = Number(data.longitude).toFixed(7);
                    Swal.fire('Lokasi Perkiraan Diisi', 'Browser memblokir GPS di HTTP (.test), koordinat perkiraan dari IP diisi. Untuk GPS akurat gunakan https:// atau localhost.', 'info');
                    return;
                }
            } catch (e) {}

            Swal.fire('Gagal', !window.isSecureContext
                ? 'Browser memblokir GPS di HTTP (.test). Gunakan https:// atau localhost.'
                : 'Izin lokasi ditolak atau GPS tidak aktif.', 'error');
        });

        function haversineMeters(lat1, lon1, lat2, lon2) {
            const R = 6371000;
            const toRad = (deg) => (deg * Math.PI) / 180;
            const dLat = toRad(lat2 - lat1);
            const dLon = toRad(lon2 - lon1);
            const a = Math.sin(dLat / 2) ** 2 + Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) * Math.sin(dLon / 2) ** 2;
            return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        }

        function updateAdminButtons() {
            const select = document.getElementById('adminSelectPegawai');
            const hasUser = Boolean(select.value);
            const hasFace = latestDescriptor !== null;
            document.getElementById('btnAdminRegisterFace').disabled = !(hasUser && hasFace);
            document.getElementById('btnAdminSubmitAbsen').disabled = !(hasUser && hasFace && isFaceMatched && isLocationValid);
        }

        function checkAdminLocation() {
            const locText = document.getElementById('adminLocationText');
            if (!OFFICE_SETTING) {
                isLocationValid = false;
                locText.className = 'text-danger fw-semibold';
                locText.textContent = 'Lokasi kantor belum diatur.';
                updateAdminButtons();
                return;
            }
            if (!navigator.geolocation) {
                isLocationValid = false;
                locText.className = 'text-danger fw-semibold';
                locText.textContent = 'Geolocation tidak didukung.';
                updateAdminButtons();
                return;
            }
            locText.className = 'text-muted';
            locText.textContent = 'Mendeteksi GPS...';
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    currentLat = pos.coords.latitude;
                    currentLng = pos.coords.longitude;
                    const dist = Math.round(haversineMeters(
                        parseFloat(OFFICE_SETTING.latitude),
                        parseFloat(OFFICE_SETTING.longitude),
                        currentLat,
                        currentLng
                    ));
                    const maxRadius = parseInt(OFFICE_SETTING.radius_meters, 10);
                    if (dist <= maxRadius) {
                        isLocationValid = true;
                        locText.className = 'text-success fw-semibold';
                        locText.textContent = `Valid: ${dist} m (maks ${maxRadius} m)`;
                    } else {
                        isLocationValid = false;
                        locText.className = 'text-danger fw-semibold';
                        locText.textContent = `Di luar kantor: ${dist} m (maks ${maxRadius} m)`;
                    }
                    updateAdminButtons();
                },
                () => {
                    isLocationValid = false;
                    locText.className = 'text-danger fw-semibold';
                    locText.textContent = 'Izin lokasi ditolak / GPS mati.';
                    updateAdminButtons();
                },
                { enableHighAccuracy: true, timeout: 10000 }
            );
        }

        async function openAdminFaceModal(mode, absenId = null, userId = null, userName = '') {
            currentMode = mode;
            targetAbsenId = absenId;
            latestDescriptor = null;
            isFaceMatched = false;

            const select = document.getElementById('adminSelectPegawai');
            const submitBtn = document.getElementById('btnAdminSubmitAbsen');
            const registerBtn = document.getElementById('btnAdminRegisterFace');

            if (mode === 'checkout') {
                document.getElementById('adminFaceModalLabel').textContent = `Scan Wajah Absen Pulang - ${userName}`;
                select.value = userId;
                select.disabled = true;
                submitBtn.textContent = 'Simpan Absen Pulang';
                registerBtn.classList.add('d-none');
            } else {
                document.getElementById('adminFaceModalLabel').textContent = 'Scan Wajah & Lokasi - Absen Masuk';
                select.value = '';
                select.disabled = false;
                submitBtn.textContent = 'Simpan Absen Masuk';
                registerBtn.classList.remove('d-none');
            }

            const modalEl = document.getElementById('adminFaceModal');
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.show();

            checkAdminLocation();
            await startAdminCamera();
        }

        async function startAdminCamera() {
            const pill = document.getElementById('adminFacePill');
            const matchText = document.getElementById('adminMatchText');
            const video = document.getElementById('adminFaceVideo');
            const select = document.getElementById('adminSelectPegawai');

            try {
                if (!modelsLoaded) {
                    pill.textContent = 'Memuat model AI...';
                    await Promise.all([
                        faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_URL),
                        faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL),
                        faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL),
                    ]);
                    modelsLoaded = true;
                }

                pill.textContent = 'Mengaktifkan kamera...';
                adminStream = await navigator.mediaDevices.getUserMedia({
                    video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 480 } },
                    audio: false,
                });
                video.srcObject = adminStream;

                adminInterval = setInterval(async () => {
                    if (video.paused || video.ended) return;

                    const detection = await faceapi
                        .detectSingleFace(video, new faceapi.TinyFaceDetectorOptions({ inputSize: 224, scoreThreshold: 0.5 }))
                        .withFaceLandmarks()
                        .withFaceDescriptor();

                    if (!detection) {
                        latestDescriptor = null;
                        isFaceMatched = false;
                        pill.className = 'admin-face-pill';
                        pill.textContent = 'Mencari wajah...';
                        matchText.className = 'text-muted';
                        matchText.textContent = 'Wajah belum terdeteksi';
                        updateAdminButtons();
                        return;
                    }

                    latestDescriptor = detection.descriptor;

                    // Find best match among enrolled pegawai (or specific selected pegawai in checkout mode)
                    let bestMatch = null;
                    let bestDistance = Infinity;

                    for (const p of ENROLLED_PEGAWAI) {
                        if (currentMode === 'checkout' && String(p.id) !== String(select.value)) {
                            continue;
                        }
                        if (!Array.isArray(p.face_descriptor) || p.face_descriptor.length !== 128) continue;
                        const dist = faceapi.euclideanDistance(new Float32Array(p.face_descriptor), latestDescriptor);
                        if (dist < bestDistance) {
                            bestDistance = dist;
                            bestMatch = p;
                        }
                    }

                    if (bestMatch && bestDistance <= MATCH_THRESHOLD) {
                        isFaceMatched = true;
                        if (currentMode === 'checkin') {
                            select.value = bestMatch.id;
                        }
                        const pct = Math.max(0, Math.round((1 - bestDistance) * 100));
                        pill.className = 'admin-face-pill is-matched';
                        pill.textContent = `${bestMatch.nama_pegawai} (${pct}%)`;
                        matchText.className = 'text-success fw-semibold';
                        matchText.textContent = `Cocok: ${bestMatch.nama_pegawai} (${pct}%)`;
                    } else {
                        isFaceMatched = false;
                        pill.className = 'admin-face-pill is-mismatch';
                        pill.textContent = 'Wajah tidak dikenali';
                        matchText.className = 'text-danger fw-semibold';
                        matchText.textContent = 'Wajah tidak cocok / belum terdaftar';
                    }
                    updateAdminButtons();
                }, 400);
            } catch (err) {
                pill.className = 'admin-face-pill is-mismatch';
                pill.textContent = 'Kamera tidak tersedia / ditolak';
            }
        }

        function stopAdminCamera() {
            if (adminInterval) {
                clearInterval(adminInterval);
                adminInterval = null;
            }
            if (adminStream) {
                adminStream.getTracks().forEach((t) => t.stop());
                adminStream = null;
            }
        }

        function captureAdminSnapshot() {
            const video = document.getElementById('adminFaceVideo');
            const canvas = document.getElementById('adminCaptureCanvas');
            canvas.width = video.videoWidth || 640;
            canvas.height = video.videoHeight || 480;
            canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
            return canvas.toDataURL('image/jpeg', 0.85);
        }

        document.getElementById('adminSelectPegawai')?.addEventListener('change', updateAdminButtons);

        document.getElementById('btnAdminRegisterFace')?.addEventListener('click', async () => {
            const idUser = document.getElementById('adminSelectPegawai').value;
            if (!idUser || !latestDescriptor) return;

            const res = await fetch('{{ route('absensi.face.register') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify({
                    id_user: idUser,
                    face_descriptor: JSON.stringify(Array.from(latestDescriptor)),
                    photo_base64: captureAdminSnapshot(),
                }),
            });
            const data = await res.json();
            if (res.ok && data.success) {
                stopAdminCamera();
                await Swal.fire('Berhasil', data.message, 'success');
                window.location.reload();
            } else {
                Swal.fire('Gagal', data.message || 'Gagal mendaftarkan wajah.', 'error');
            }
        });

        document.getElementById('btnAdminSubmitAbsen')?.addEventListener('click', async () => {
            const idUser = document.getElementById('adminSelectPegawai').value;
            if (!idUser || !latestDescriptor || !isLocationValid) return;

            const isCheckout = currentMode === 'checkout';
            const url = isCheckout
                ? '{{ route('absensi.update', ':id') }}'.replace(':id', targetAbsenId)
                : '{{ route('absensi.store') }}';

            const res = await fetch(url, {
                method: isCheckout ? 'PUT' : 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify({
                    id_user: idUser,
                    face_descriptor: JSON.stringify(Array.from(latestDescriptor)),
                    photo_base64: captureAdminSnapshot(),
                    latitude: currentLat,
                    longitude: currentLng,
                }),
            });
            const data = await res.json();
            if (res.ok && data.success) {
                stopAdminCamera();
                await Swal.fire('Berhasil', data.message, 'success');
                window.location.reload();
            } else {
                Swal.fire('Gagal', data.message || 'Gagal menyimpan absensi.', 'error');
            }
        });
    </script>
@endsection
